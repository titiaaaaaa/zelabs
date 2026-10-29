<?php

namespace App\Services;

use App\Models\Store;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleSheetImportService
{
    /**
     * Import orders from a Google Sheet CSV export link for a specific store.
     * Expected Columns:
     * NUMÉRO DE COMMANDE, NOM COMPLET, NUMÉRO DE TÉLÉPHONE, ADRESSE, NOTE CLIENT, NOM DU PRODUIT, PRIX UNITAIRE, QUANTITÉ, PRIX TOTAL, STATUT, À RAPPELER, COMMENTAIRE
     *
     * @param Store $store
     * @return array{synced: int, skipped: int, errors: array<string>}
     */
    public function importOrders(Store $store): array
    {
        if (!$store->google_sheet_url) {
            return ['synced' => 0, 'skipped' => 0, 'errors' => ['Aucun lien Google Sheet configuré pour cette boutique.']];
        }

        $csvUrl = $this->getCsvExportUrl($store->google_sheet_url);
        if (!$csvUrl) {
            return ['synced' => 0, 'skipped' => 0, 'errors' => ['Format du lien Google Sheet invalide.']];
        }

        $synced = 0;
        $skipped = 0;
        $errors = [];

        try {
            $response = Http::timeout(30)->get($csvUrl);
            if ($response->failed()) {
                return ['synced' => 0, 'skipped' => 0, 'errors' => ['Impossible de lire le document. Vérifiez que le lien est "Accessible à tous les utilisateurs disposant du lien".']];
            }

            $csvContent = $response->body();
            $lines = explode(PHP_EOL, $csvContent);
            if (count($lines) < 2) {
                return ['synced' => 0, 'skipped' => 0, 'errors' => ['Le document semble vide ou mal formaté.']];
            }

            // Read headers (first line)
            $headers = str_getcsv(array_shift($lines));
            $headers = array_map(fn($h) => mb_strtoupper(trim($h)), $headers);

            // Required columns mapping
            $requiredCols = [
                'NUMÉRO DE COMMANDE' => -1,
                'NOM COMPLET' => -1,
                'NUMÉRO DE TÉLÉPHONE' => -1,
                'ADRESSE' => -1,
                'NOM DU PRODUIT' => -1,
                'QUANTITÉ' => -1,
                'PRIX TOTAL' => -1,
                'NOTE CLIENT' => -1,
            ];

            foreach ($headers as $index => $header) {
                if (isset($requiredCols[$header])) {
                    $requiredCols[$header] = $index;
                }
            }

            // Check if minimum required columns are present (allow missing Note Client)
            if ($requiredCols['NUMÉRO DE COMMANDE'] === -1 || $requiredCols['NOM COMPLET'] === -1 || $requiredCols['NOM DU PRODUIT'] === -1) {
                return ['synced' => 0, 'skipped' => 0, 'errors' => ['Les colonnes requises (NUMÉRO DE COMMANDE, NOM COMPLET, NOM DU PRODUIT) sont introuvables.']];
            }

            foreach ($lines as $line) {
                $row = str_getcsv($line);
                if (empty(array_filter($row))) {
                    continue; // Skip empty rows
                }

                $orderIdStr = $this->getValue($row, $requiredCols['NUMÉRO DE COMMANDE']);
                if (!$orderIdStr) {
                    continue; // Skip if no order ID
                }

                $productName = $this->getValue($row, $requiredCols['NOM DU PRODUIT']);
                if (!$productName) {
                    $skipped++;
                    continue;
                }

                $product = $store->products()->where('name', $productName)->first();
                if (!$product) {
                    // Try to find in client's products if not explicitly attached to store yet
                    $product = Product::where('client_id', $store->client_id)->where('name', $productName)->first();
                }

                if (!$product) {
                    $errors[] = "Produit inconnu: '{$productName}' pour la commande {$orderIdStr}.";
                    $skipped++;
                    continue;
                }

                // Avoid duplicates
                if (Order::where('shopify_order_id', $orderIdStr)->where('store_id', $store->id)->exists()) {
                    $skipped++;
                    continue;
                }

                try {
                    DB::transaction(function () use ($store, $row, $requiredCols, $orderIdStr, $product) {
                        $qty = (int)$this->getValue($row, $requiredCols['QUANTITÉ']);
                        $qty = $qty > 0 ? $qty : 1;
                        $totalPrice = (float)str_replace(',', '.', $this->getValue($row, $requiredCols['PRIX TOTAL']));

                        $order = Order::create([
                            'client_id'           => $store->client_id,
                            'store_id'            => $store->id,
                            'assigned_closer_id'  => $store->client->closingAgents()->first()?->id,
                            'shopify_order_id'    => $orderIdStr,
                            'status'              => Order::STATUS_NEW,
                            'total'               => $totalPrice > 0 ? $totalPrice : ($product->price * $qty),
                            'customer_name'       => $this->getValue($row, $requiredCols['NOM COMPLET']),
                            'customer_phone'      => $this->getValue($row, $requiredCols['NUMÉRO DE TÉLÉPHONE']),
                            'customer_address'    => $this->getValue($row, $requiredCols['ADRESSE']),
                            'customer_city'       => '',
                            'customer_country'    => '',
                            'notes'               => null, // Réservé aux closeurs uniquement
                        ]);

                        OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => $product->id,
                            'quantity' => $qty,
                            'price' => $product->price,
                        ]);
                    });

                    $synced++;
                } catch (\Exception $e) {
                    Log::error("GSheetSync order #{$orderIdStr} failed: " . $e->getMessage());
                    $errors[] = "Erreur sur la commande {$orderIdStr} : " . $e->getMessage();
                }
            }

        } catch (\Exception $e) {
            Log::error("GSheetSync store #{$store->id} failed: " . $e->getMessage());
            $errors[] = "Erreur globale : " . $e->getMessage();
        }

        return compact('synced', 'skipped', 'errors');
    }

    private function getCsvExportUrl(string $url): ?string
    {
        // Example URL: https://docs.google.com/spreadsheets/d/1BxiMVs0X_5B24213231321321/edit?usp=sharing
        if (preg_match('/spreadsheets\/d\/([a-zA-Z0-9-_]+)/', $url, $matches)) {
            $spreadsheetId = $matches[1];
            return "https://docs.google.com/spreadsheets/d/{$spreadsheetId}/export?format=csv";
        }
        return null;
    }

    private function getValue(array $row, int $index): string
    {
        if ($index === -1 || !isset($row[$index])) {
            return '';
        }
        return trim($row[$index]);
    }
}
