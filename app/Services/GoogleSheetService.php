<?php

namespace App\Services;

use App\Models\Store;
use App\Models\Order;
use Google\Client as GoogleClient;
use Google\Service\Sheets as GoogleSheets;
use Illuminate\Support\Facades\Log;
use Exception;

class GoogleSheetService
{
    /**
     * Google client instance.
     */
    protected GoogleClient $client;

    public function __construct()
    {
        $this->client = new GoogleClient();
        $this->client->setAuthConfig(config('services.google.service_account_json'));
        $this->client->addScope(GoogleSheets::SPREADSHEETS);
    }

    /**
     * Append a row for the given order to the store's Google Sheet.
     */
    public function appendRow(Store $store, Order $order): void
    {
        $sheetId = $this->extractSheetId($store->google_sheet_url);
        if (! $sheetId) {
            Log::warning('Invalid Google Sheet URL for store', ['store' => $store->id]);
            return;
        }

        $service = new GoogleSheets($this->client);
        $range = 'Sheet1!A1'; // Append to first sheet; can be customized
        $values = [[
            $order->id,
            $order->shopify_order_id,
            $order->status,
            $order->total,
            $order->customer_name,
            $order->customer_phone,
            $order->customer_address,
            $order->customer_city,
            $order->customer_country,
            now()->toDateTimeString(),
        ]];
        $body = new \Google_Service_Sheets_ValueRange(['values' => $values]);
        $params = ['valueInputOption' => 'RAW'];
        try {
            $service->spreadsheets_values->append($sheetId, $range, $body, $params);
        } catch (Exception $e) {
            Log::error('Failed to append row to Google Sheet', ['error' => $e->getMessage(), 'store' => $store->id]);
        }
    }

    /**
     * Extract the spreadsheet ID from a full Google Sheet URL.
     */
    protected function extractSheetId(string $url): ?string
    {
        if (preg_match('/\/d\/([a-zA-Z0-9-_]+)/', $url, $matches)) {
            return $matches[1];
        }
        return null;
    }
}
?>
