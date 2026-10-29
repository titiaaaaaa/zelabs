<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Store;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Stock;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ShopifyService
{
    /**
     * Retourne la version API configurée.
     */
    private function apiVersion(): string
    {
        return config('services.shopify.api_version', '2025-01');
    }

    /**
     * Retourne le token Shopify : celui du store, ou le global par défaut.
     */
    private function resolveToken(?string $storeToken): ?string
    {
        return $storeToken ?: config('zelabs.shopify.access_token');
    }

    /**
     * Récupère les produits depuis Shopify pour une boutique.
     *
     * @param  Store  $store  La boutique avec ses credentials Shopify
     * @param  int    $limit  Nombre de produits à récupérer (max 250)
     * @return array{synced: int, updated: int, skipped: int, errors: array<string>}
     */
    public function syncProducts(Store $store, int $limit = 250): array
    {
        $token = $this->resolveToken($store->shopify_access_token ?? null);

        if (!$store->shopify_shop_url || !$token) {
            return ['synced' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => ["Boutique non connectée : Veuillez configurer l'URL Shopify et le token d'accès pour la boutique '{$store->name}' depuis la page Boutiques."]];
        }

        $synced  = 0;
        $updated = 0;
        $skipped = 0;
        $errors  = [];

        try {
            $response = Http::withHeaders([
                'X-Shopify-Access-Token' => $token,
                'Content-Type'           => 'application/json',
            ])->timeout(30)->get(
                "https://{$store->shopify_shop_url}/admin/api/" . $this->apiVersion() . "/products.json",
                ['limit' => $limit, 'status' => 'active']
            );

            if ($response->failed()) {
                $status = $response->status();
                if ($status === 401) {
                    $errorMessage = "Jeton d'accès invalide (Erreur 401). Vérifiez que vous avez copié le 'Jeton d'accès de l'API Admin' qui commence par shpat_ (et non la clé d'API).";
                } elseif ($status === 403) {
                    $errorMessage = "Permissions insuffisantes (Erreur 403). L'application n'a pas les droits 'read_products' ou le token est expiré.";
                } else {
                    $errorMessage = "Erreur API Shopify : {$status}";
                }
                
                if ($response->status() === 403) {
                    $store->update(['shopify_access_token' => null]);
                }
                
                return [
                    'synced'  => 0,
                    'updated' => 0,
                    'skipped' => 0,
                    'errors'  => [$errorMessage],
                ];
            }

            $shopifyProducts = $response->json('products', []);

            foreach ($shopifyProducts as $shopifyProduct) {
                try {
                    // Shopify peut avoir plusieurs variantes par produit
                    foreach ($shopifyProduct['variants'] ?? [] as $variant) {
                        $sku = $variant['sku'] ?? 'SHOPIFY-' . $variant['id'];
                        
                        // Si le SKU est vide, utiliser l'ID de la variante
                        if (empty(trim($sku))) {
                            $sku = 'SHOPIFY-' . $variant['id'];
                        }

                        // Vérifier si le produit existe déjà
                        $existingProduct = Product::where('client_id', $store->client_id)
                            ->where('sku', $sku)
                            ->first();

                        $productData = [
                            'client_id'   => $store->client_id,
                            'sku'         => $sku,
                            'name'        => $shopifyProduct['title'] . ($variant['title'] !== 'Default Title' ? ' - ' . $variant['title'] : ''),
                            'category'    => $shopifyProduct['product_type'] ?? null,
                            'description' => strip_tags($shopifyProduct['body_html'] ?? ''),
                            'price'       => (float) ($variant['price'] ?? 0),
                        ];

                        if ($existingProduct) {
                            // Mise à jour du produit existant
                            $existingProduct->update($productData);
                            
                            Stock::firstOrCreate(
                                ['product_id' => $existingProduct->id],
                                ['quantity' => (int) ($variant['inventory_quantity'] ?? 0), 'alert_threshold' => 5]
                            );

                            // Associer le produit à la boutique si ce n'est pas déjà fait
                            if (!$existingProduct->stores->contains($store->id)) {
                                $existingProduct->stores()->attach($store->id);
                            }
                            
                            $updated++;
                        } else {
                            // Création d'un nouveau produit
                            $newProduct = Product::create($productData);
                            
                            Stock::firstOrCreate(
                                ['product_id' => $newProduct->id],
                                ['quantity' => (int) ($variant['inventory_quantity'] ?? 0), 'alert_threshold' => 5]
                            );

                            // Associer le produit à la boutique
                            $newProduct->stores()->attach($store->id);
                            
                            $synced++;
                        }
                    }
                } catch (\Exception $e) {
                    Log::error("ShopifySync product #{$shopifyProduct['id']} failed: " . $e->getMessage());
                    $errors[] = "Produit Shopify '{$shopifyProduct['title']}' : {$e->getMessage()}";
                    $skipped++;
                }
            }
        } catch (\Exception $e) {
            Log::error("ShopifySync products store #{$store->id} failed: " . $e->getMessage());
            $errors[] = "Erreur de connexion Shopify : {$e->getMessage()}";
        }

        return compact('synced', 'updated', 'skipped', 'errors');
    }

    /**
     * Récupère les commandes récentes depuis Shopify pour une boutique.
     *
     * @param  Store  $store  La boutique avec ses credentials Shopify
     * @param  int    $limit  Nombre de commandes à récupérer (max 250)
     * @return array{synced: int, skipped: int, errors: array<string>}
     */
    public function syncOrders(Store $store, int $limit = 50): array
    {
        $token = $this->resolveToken($store->shopify_access_token ?? null);

        if (!$store->shopify_shop_url || !$token) {
            return ['synced' => 0, 'skipped' => 0, 'errors' => ["Boutique non connectée : Veuillez configurer l'URL Shopify et le token d'accès pour la boutique '{$store->name}' depuis la page Boutiques."]];
        }

        $synced  = 0;
        $skipped = 0;
        $errors  = [];

        try {
            $response = Http::withHeaders([
                'X-Shopify-Access-Token' => $token,
                'Content-Type'           => 'application/json',
            ])->timeout(30)->get(
                "https://{$store->shopify_shop_url}/admin/api/" . $this->apiVersion() . "/orders.json",
                ['limit' => $limit, 'status' => 'open']
            );

            if ($response->failed()) {
                $status = $response->status();
                if ($status === 401) {
                    $errorMessage = "Jeton d'accès invalide (Erreur 401). Vérifiez que le 'Jeton d'accès de l'API Admin' commence par shpat_.";
                } elseif ($status === 403) {
                    $errorMessage = "Permissions insuffisantes (Erreur 403). L'application n'a pas les droits 'read_orders'.";
                } else {
                    $errorMessage = "Erreur API Shopify : {$status}";
                }
                
                if ($response->status() === 403) {
                    $store->update(['shopify_access_token' => null]);
                }
                
                return [
                    'synced'  => 0,
                    'skipped' => 0,
                    'errors'  => [$errorMessage],
                ];
            }

            $shopifyOrders = $response->json('orders', []);

            foreach ($shopifyOrders as $shopifyOrder) {
                $shopifyId = (string) $shopifyOrder['id'];

                // Éviter les doublons
                if (Order::where('shopify_order_id', $shopifyId)->where('store_id', $store->id)->exists()) {
                    $skipped++;
                    continue;
                }

                try {
                    DB::transaction(function () use ($shopifyOrder, $shopifyId, $store) {
                        $shippingAddress = $shopifyOrder['shipping_address'] ?? $shopifyOrder['billing_address'] ?? [];

                        $order = Order::create([
                            'client_id'           => $store->client_id,
                            'store_id'            => $store->id,
                            'assigned_closer_id'  => $store->client->closingAgents()->first()?->id,
                            'shopify_order_id'    => $shopifyId,
                            'status'              => Order::STATUS_NEW,
                            'total'               => (float) ($shopifyOrder['total_price'] ?? 0),
                            'customer_name'       => $shippingAddress['name'] ?? ($shopifyOrder['customer']['first_name'] ?? '') . ' ' . ($shopifyOrder['customer']['last_name'] ?? ''),
                            'customer_phone'      => $shippingAddress['phone'] ?? ($shopifyOrder['customer']['phone'] ?? ''),
                            'customer_address'    => $shippingAddress['address1'] ?? '',
                            'customer_city'       => $shippingAddress['city'] ?? '',
                            'customer_country'    => $shippingAddress['country'] ?? '',
                            'notes'               => null, // Réservé aux closeurs uniquement
                        ]);

                        // Importer les lignes produits
                        foreach ($shopifyOrder['line_items'] ?? [] as $item) {
                            $itemSku = trim($item['sku'] ?? '');
                            $itemTitle = trim($item['title'] ?? ($item['name'] ?? ''));

                            $product = null;
                            if (!empty($itemSku)) {
                                $product = Product::where('client_id', $store->client_id)
                                                  ->where('sku', $itemSku)
                                                  ->first();
                            }

                            if (!$product && !empty($itemTitle)) {
                                $product = Product::where('client_id', $store->client_id)
                                                  ->where('name', 'like', '%' . $itemTitle . '%')
                                                  ->first();
                            }

                            // Si le produit n'existe pas encore dans ZLMS, le créer automatiquement
                            if (!$product) {
                                $skuToUse = !empty($itemSku) ? $itemSku : 'SHOPIFY-' . ($item['variant_id'] ?? $item['id'] ?? rand(10000, 99999));
                                $nameToUse = $itemTitle ?: 'Produit Shopify #' . ($item['product_id'] ?? rand(100, 999));
                                if (!empty($item['variant_title']) && $item['variant_title'] !== 'Default Title') {
                                    $nameToUse .= ' - ' . $item['variant_title'];
                                }

                                $product = Product::create([
                                    'client_id'   => $store->client_id,
                                    'sku'         => $skuToUse,
                                    'name'        => $nameToUse,
                                    'price'       => (float) ($item['price'] ?? 0),
                                    'description' => 'Produit créé automatiquement lors de l\'import de commande Shopify',
                                ]);

                                Stock::firstOrCreate(
                                    ['product_id' => $product->id],
                                    ['quantity' => 0, 'alert_threshold' => 5]
                                );

                                if (!$product->stores->contains($store->id)) {
                                    $product->stores()->attach($store->id);
                                }
                            }

                            if ($product) {
                                OrderItem::create([
                                    'order_id'   => $order->id,
                                    'product_id' => $product->id,
                                    'quantity'   => (int) ($item['quantity'] ?? 1),
                                    'price'      => (float) ($item['price'] ?? 0),
                                ]);
                            }
                        }
                    });

                    $synced++;
                } catch (\Exception $e) {
                    Log::error("ShopifySync order #{$shopifyId} failed: " . $e->getMessage());
                    $errors[] = "Commande Shopify #{$shopifyId} : {$e->getMessage()}";
                }
            }
        } catch (\Exception $e) {
            Log::error("ShopifySync store #{$store->id} failed: " . $e->getMessage());
            $errors[] = "Erreur de connexion Shopify : {$e->getMessage()}";
        }

        return compact('synced', 'skipped', 'errors');
    }

    /**
     * Teste la connexion avec l'API Shopify d'une boutique.
     *
     * @return array{success: bool, message: string, shop?: array}
     */
    public function testConnection(Store $store): array
    {
        $token = $this->resolveToken($store->shopify_access_token ?? null);

        if (!$store->shopify_shop_url || !$token) {
            return ['success' => false, 'message' => 'Credentials Shopify non configurés. Renseignez-les sur la boutique ou dans le .env.'];
        }

        try {
            $response = Http::withHeaders([
                'X-Shopify-Access-Token' => $token,
            ])->timeout(10)->get(
                "https://{$store->shopify_shop_url}/admin/api/" . $this->apiVersion() . "/shop.json"
            );

            if ($response->successful()) {
                $shop = $response->json('shop', []);
                return [
                    'success' => true,
                    'message' => "Connexion réussie à la boutique : {$shop['name']}",
                    'shop'    => $shop,
                ];
            }

            return [
                'success' => false,
                'message' => "Erreur HTTP {$response->status()} : vérifiez vos credentials Shopify.",
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => "Impossible de joindre Shopify : {$e->getMessage()}"];
        }
    }

    /**
     * Simulateur Shopify - génère des données de test réalistes sans connexion API réelle.
     * Utilisé pour le développement local et les démonstrations.
     *
     * @param  Client  $client
     * @param  int     $count   Nombre de commandes à simuler
     * @return array{synced: int, skipped: int, errors: array<string>}
     */
    public function simulate(Client $client, int $count = 5): array
    {
        $products = Product::where('client_id', $client->id)->get();

        if ($products->isEmpty()) {
            return ['synced' => 0, 'skipped' => 0, 'errors' => ['Aucun produit trouvé pour ce client. Ajoutez des produits en premier.']];
        }

        $synced = 0;
        $errors = [];

        $names     = ['Kouadio Jean', 'Fatima Diallo', 'Moussa Traoré', 'Amina Koné', 'Ibrahim Bah', 'Mariama Sow', 'Oumar Touré', 'Ndeye Fall'];
        $cities    = ['Abidjan', 'Dakar', 'Lomé', 'Cotonou', 'Bamako', 'Conakry', 'Accra', 'Lagos'];
        $countries = ['Côte d\'Ivoire', 'Sénégal', 'Togo', 'Bénin', 'Mali', 'Guinée', 'Ghana', 'Nigeria'];
        $phones    = ['+22500000001', '+22100000002', '+22800000003', '+22900000004', '+22300000005'];

        for ($i = 0; $i < $count; $i++) {
            try {
                DB::transaction(function () use ($client, $products, $names, $cities, $countries, $phones) {
                    $nameIndex    = array_rand($names);
                    $countryIndex = array_rand($countries);
                    $product      = $products->random();
                    $qty          = rand(1, 5);

                    $fakeShopifyId = 'SIM-' . strtoupper(substr(md5(uniqid()), 0, 8));

                    $order = Order::create([
                        'client_id'           => $client->id,
                        'assigned_closer_id'  => $client->closingAgents()->first()?->id,
                        'shopify_order_id'    => $fakeShopifyId,
                        'status'              => Order::STATUS_NEW,
                        'total'               => $qty * $product->price,
                        'customer_name'       => $names[$nameIndex],
                        'customer_phone'      => $phones[array_rand($phones)],
                        'customer_address'    => rand(1, 999) . ' Avenue Principale',
                        'customer_city'       => $cities[$countryIndex],
                        'customer_country'    => $countries[$countryIndex],
                        'notes'               => 'Commande simulée (test)',
                    ]);

                    OrderItem::create([
                        'order_id'   => $order->id,
                        'product_id' => $product->id,
                        'quantity'   => $qty,
                        'price'      => $product->price,
                    ]);
                });

                $synced++;
            } catch (\Exception $e) {
                $errors[] = "Simulation #{$i} : {$e->getMessage()}";
            }
        }

        return ['synced' => $synced, 'skipped' => 0, 'errors' => $errors];
    }
}
