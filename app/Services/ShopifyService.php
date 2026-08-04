<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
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
        return config('zelabs.shopify.api_version', '2024-01');
    }

    /**
     * Retourne le token Shopify : celui du client/store, ou le global par défaut.
     */
    private function resolveToken(?string $clientToken): ?string
    {
        return $clientToken ?: config('zelabs.shopify.access_token');
    }

    /**
     * Récupère les commandes récentes depuis Shopify pour un client.
     *
     * @param  Client  $client  Le client marchand avec ses credentials Shopify
     * @param  int     $limit   Nombre de commandes à récupérer (max 250)
     * @return array{synced: int, skipped: int, errors: array<string>}
     */
    public function syncOrders(Client $client, int $limit = 50): array
    {
        $token = $this->resolveToken($client->shopify_access_token);

        if (!$client->shopify_shop_url || !$token) {
            return ['synced' => 0, 'skipped' => 0, 'errors' => ['Credentials Shopify non configurés. Renseignez-les sur le client ou dans le .env (SHOPIFY_ACCESS_TOKEN).']];
        }

        $synced  = 0;
        $skipped = 0;
        $errors  = [];

        try {
            $response = Http::withHeaders([
                'X-Shopify-Access-Token' => $token,
                'Content-Type'           => 'application/json',
            ])->timeout(30)->get(
                "https://{$client->shopify_shop_url}/admin/api/" . $this->apiVersion() . "/orders.json",
                ['limit' => $limit, 'status' => 'open']
            );

            if ($response->failed()) {
                return [
                    'synced'  => 0,
                    'skipped' => 0,
                    'errors'  => ["Erreur API Shopify : {$response->status()} — {$response->body()}"],
                ];
            }

            $shopifyOrders = $response->json('orders', []);

            foreach ($shopifyOrders as $shopifyOrder) {
                $shopifyId = (string) $shopifyOrder['id'];

                // Éviter les doublons
                if (Order::where('shopify_order_id', $shopifyId)->where('client_id', $client->id)->exists()) {
                    $skipped++;
                    continue;
                }

                try {
                    DB::transaction(function () use ($shopifyOrder, $shopifyId, $client) {
                        $shippingAddress = $shopifyOrder['shipping_address'] ?? $shopifyOrder['billing_address'] ?? [];

                        $order = Order::create([
                            'client_id'        => $client->id,
                            'shopify_order_id' => $shopifyId,
                            'status'           => Order::STATUS_NEW,
                            'total'            => (float) ($shopifyOrder['total_price'] ?? 0),
                            'customer_name'    => $shippingAddress['name'] ?? ($shopifyOrder['customer']['first_name'] ?? '') . ' ' . ($shopifyOrder['customer']['last_name'] ?? ''),
                            'customer_phone'   => $shippingAddress['phone'] ?? ($shopifyOrder['customer']['phone'] ?? ''),
                            'customer_address' => $shippingAddress['address1'] ?? '',
                            'customer_city'    => $shippingAddress['city'] ?? '',
                            'customer_country' => $shippingAddress['country'] ?? '',
                            'notes'            => $shopifyOrder['note'] ?? null,
                        ]);

                        // Importer les lignes produits
                        foreach ($shopifyOrder['line_items'] ?? [] as $item) {
                            $product = Product::where('client_id', $client->id)
                                              ->where('sku', $item['sku'])
                                              ->first();

                            if ($product) {
                                OrderItem::create([
                                    'order_id'   => $order->id,
                                    'product_id' => $product->id,
                                    'quantity'   => (int) $item['quantity'],
                                    'price'      => (float) $item['price'],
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
            Log::error("ShopifySync client #{$client->id} failed: " . $e->getMessage());
            $errors[] = "Erreur de connexion Shopify : {$e->getMessage()}";
        }

        return compact('synced', 'skipped', 'errors');
    }

    /**
     * Teste la connexion avec l'API Shopify d'un client.
     *
     * @return array{success: bool, message: string, shop?: array}
     */
    public function testConnection(Client $client): array
    {
        $token = $this->resolveToken($client->shopify_access_token);

        if (!$client->shopify_shop_url || !$token) {
            return ['success' => false, 'message' => 'Credentials Shopify non configurés. Renseignez-les sur le client ou dans le .env.'];
        }

        try {
            $response = Http::withHeaders([
                'X-Shopify-Access-Token' => $token,
            ])->timeout(10)->get(
                "https://{$client->shopify_shop_url}/admin/api/" . $this->apiVersion() . "/shop.json"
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
     * Simulateur Shopify — génère des données de test réalistes sans connexion API réelle.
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
                        'client_id'        => $client->id,
                        'shopify_order_id' => $fakeShopifyId,
                        'status'           => Order::STATUS_NEW,
                        'total'            => $qty * $product->price,
                        'customer_name'    => $names[$nameIndex],
                        'customer_phone'   => $phones[array_rand($phones)],
                        'customer_address' => rand(1, 999) . ' Avenue Principale',
                        'customer_city'    => $cities[$countryIndex],
                        'customer_country' => $countries[$countryIndex],
                        'notes'            => 'Commande simulée (test)',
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
