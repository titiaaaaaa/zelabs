<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Store;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ShopifySyncService
{
    /**
     * Sync orders for all active stores.
     */
    public function syncAll(): void
    {
        $stores = Store::whereNotNull('shopify_shop_url')
            ->whereNotNull('shopify_access_token')
            ->get();

        foreach ($stores as $store) {
            $this->syncStore($store);
        }
    }

    /**
     * Sync orders for a single store.
     */
    protected function syncStore(Store $store): void
    {
        $lastSync = $store->last_shopify_sync_at ?? Carbon::now()->subDays(1);
        $url = "https://{$store->shopify_shop_url}/admin/api/2024-04/orders.json";
        $query = [
            'status' => 'any',
            'updated_at_min' => $lastSync->toIso8601String(),
            'limit' => config('shopify.sync_batch_size', 50),
        ];

        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $store->shopify_access_token,
        ])->get($url, $query);

        if ($response->failed()) {
            Log::error('Shopify sync failed', ['store' => $store->id, 'status' => $response->status()]);
            return;
        }

        $orders = $response->json('orders', []);
        foreach ($orders as $shopifyOrder) {
            $this->handleOrder($store, $shopifyOrder);
        }

        $store->last_shopify_sync_at = Carbon::now();
        $store->save();
    }

    /**
     * Create or update a local Order based on Shopify payload.
     */
    protected function handleOrder(Store $store, array $payload): void
    {
        $order = Order::updateOrCreate(
            ['shopify_order_id' => $payload['id']],
            [
                'store_id'            => $store->id,
                'client_id'           => $store->client_id,
                'assigned_closer_id'  => $store->client->closingAgents()->first()?->id,
                'status'              => $this->mapStatus($payload['fulfillment_status'] ?? null, $payload['financial_status'] ?? null),
                'total'               => $payload['total_price'] ?? 0,
                'customer_name'       => $payload['customer']['first_name'] . ' ' . $payload['customer']['last_name'],
                'customer_phone'      => $payload['customer']['phone'] ?? '',
                'customer_address'    => $payload['shipping_address']['address1'] ?? '',
                'customer_city'       => $payload['shipping_address']['city'] ?? '',
                'customer_country'    => $payload['shipping_address']['country'] ?? '',
                'notes'               => null, // Réservé aux closeurs uniquement
            ]
        );

        // Append to Google Sheet if configured
        if ($store->google_sheet_url) {
            app(GoogleSheetService::class)->appendRow($store, $order);
        }
    }

    /**
     * Map Shopify fulfillment/financial status to our local statuses.
     */
    protected function mapStatus(?string $fulfillment, ?string $financial): string
    {
        if ($fulfillment === 'fulfilled') {
            return Order::STATUS_DELIVERED;
        }
        if ($fulfillment === 'partial') {
            return Order::STATUS_IN_DELIVERY;
        }
        if ($financial === 'paid') {
            return Order::STATUS_SHIPPED;
        }
        return Order::STATUS_NEW;
    }
}
?>
