<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShopifyWebhookController extends Controller
{
    /**
     * Traite les webhooks envoyés en temps réel par Shopify.
     */
    public function handle(Request $request): JsonResponse
    {
        $topic = $request->header('X-Shopify-Topic');
        $shopDomain = $request->header('X-Shopify-Shop-Domain');
        $hmacHeader = $request->header('X-Shopify-Hmac-SHA256');

        Log::info("Shopify Webhook reçu: [Topic: {$topic}] [Domain: {$shopDomain}]");

        if (!$shopDomain) {
            return response()->json(['error' => 'Header X-Shopify-Shop-Domain manquant'], 400);
        }

        // Trouver la boutique correspondante
        $store = Store::where('shopify_shop_url', 'like', "%{$shopDomain}%")->first();

        if (!$store) {
            Log::warning("Shopify Webhook: Aucune boutique trouvée pour le domaine {$shopDomain}");
            return response()->json(['message' => 'Boutique non enregistrée'], 200);
        }

        $payload = $request->all();

        switch ($topic) {
            case 'orders/create':
            case 'orders/updated':
            case 'orders/paid':
                $this->processOrderWebhook($store, $payload);
                break;

            case 'products/create':
            case 'products/update':
                $this->processProductWebhook($store, $payload);
                break;

            default:
                Log::info("Shopify Webhook non géré: {$topic}");
                break;
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Traite un webhook de création/mise à jour de commande Shopify.
     */
    protected function processOrderWebhook(Store $store, array $payload): void
    {
        try {
            $shopifyId = (string) ($payload['id'] ?? '');
            if (!$shopifyId) return;

            DB::transaction(function () use ($store, $payload, $shopifyId) {
                $shippingAddress = $payload['shipping_address'] ?? $payload['billing_address'] ?? [];

                $order = Order::updateOrCreate(
                    [
                        'store_id' => $store->id,
                        'shopify_order_id' => $shopifyId,
                    ],
                    [
                        'client_id'           => $store->client_id,
                        'assigned_closer_id'  => $store->client->closingAgents()->first()?->id,
                        'status'              => Order::STATUS_NEW,
                        'total'               => (float) ($payload['total_price'] ?? 0),
                        'customer_name'       => $shippingAddress['name'] ?? ($payload['customer']['first_name'] ?? '') . ' ' . ($payload['customer']['last_name'] ?? ''),
                        'customer_phone'      => $shippingAddress['phone'] ?? ($payload['customer']['phone'] ?? ''),
                        'customer_address'    => $shippingAddress['address1'] ?? '',
                        'customer_city'       => $shippingAddress['city'] ?? '',
                        'customer_country'    => $shippingAddress['country'] ?? '',
                    ]
                );

                // Lignes de commande
                foreach ($payload['line_items'] ?? [] as $item) {
                    $sku = trim($item['sku'] ?? '');
                    $title = trim($item['title'] ?? ($item['name'] ?? ''));

                    $product = null;
                    if ($sku) {
                        $product = Product::where('client_id', $store->client_id)->where('sku', $sku)->first();
                    }
                    if (!$product && $title) {
                        $product = Product::where('client_id', $store->client_id)->where('name', 'like', "%{$title}%")->first();
                    }

                    if (!$product) {
                        $product = Product::create([
                            'client_id'   => $store->client_id,
                            'name'        => $title ?: "Produit Shopify #{$shopifyId}",
                            'sku'         => $sku ?: "SHOPIFY-WEBHOOK-{$item['id']}",
                            'price'       => (float) ($item['price'] ?? 0),
                            'description' => 'Créé automatiquement via Webhook Shopify',
                        ]);
                    }

                    OrderItem::updateOrCreate(
                        [
                            'order_id'   => $order->id,
                            'product_id' => $product->id,
                        ],
                        [
                            'quantity'   => (int) ($item['quantity'] ?? 1),
                            'unit_price' => (float) ($item['price'] ?? 0),
                        ]
                    );
                }
            });

            Log::info("Shopify Webhook: Commande #{$shopifyId} synchronisée avec succès pour la boutique '{$store->name}'");

        } catch (\Throwable $e) {
            Log::error("Shopify Webhook Order Error: " . $e->getMessage());
        }
    }

    /**
     * Traite un webhook de création/mise à jour de produit Shopify.
     */
    protected function processProductWebhook(Store $store, array $payload): void
    {
        try {
            foreach ($payload['variants'] ?? [] as $variant) {
                $sku = trim($variant['sku'] ?? '');
                if (!$sku) {
                    $sku = 'SHOPIFY-' . $variant['id'];
                }

                $title = $payload['title'] ?? 'Produit Shopify';
                if (count($payload['variants'] ?? []) > 1 && !empty($variant['title']) && $variant['title'] !== 'Default Title') {
                    $title .= " ({$variant['title']})";
                }

                Product::updateOrCreate(
                    [
                        'client_id' => $store->client_id,
                        'sku'       => $sku,
                    ],
                    [
                        'name'        => $title,
                        'price'       => (float) ($variant['price'] ?? 0),
                        'description' => strip_tags($payload['body_html'] ?? ''),
                    ]
                );
            }

            Log::info("Shopify Webhook: Produit '{$payload['title']}' synchronisé avec succès pour la boutique '{$store->name}'");

        } catch (\Throwable $e) {
            Log::error("Shopify Webhook Product Error: " . $e->getMessage());
        }
    }
}
