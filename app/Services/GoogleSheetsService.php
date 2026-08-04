<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Service de synchronisation avec Google Sheets.
 *
 * Utilise l'API Google Sheets v4 pour lire les données d'un tableau de tracking.
 * Format attendu dans la feuille (12 colonnes) :
 *   A : NUMÉRO DE COMMANDE
 *   B : DATE
 *   C : NOM COMPLET
 *   D : NUMÉRO DE TÉLÉPHONE
 *   E : ADRESSE
 *   F : NOM DU PRODUIT
 *   G : PRIX UNITAIRE
 *   H : QUANTITÉ
 *   I : PRIX TOTAL
 *   J : STATUT
 *   K : COMMENTAIRE / À RAPPELER
 */
class GoogleSheetsService
{
    private const SHEETS_API_BASE = 'https://sheets.googleapis.com/v4/spreadsheets';

    /**
     * Résout la clé API : celle passée en paramètre, ou la globale.
     */
    private function resolveApiKey(?string $apiKey): ?string
    {
        return $apiKey ?: config('zelabs.google_sheets.api_key');
    }

    /**
     * Résout le range : celui passé en paramètre, ou le par défaut.
     */
    private function resolveRange(?string $range): string
    {
        return $range ?: config('zelabs.google_sheets.default_range', 'A2:L1000');
    }

    /**
     * Extrait l'ID du Google Sheet à partir d'une URL complète ou retourne l'ID s'il est déjà propre.
     */
    private function extractSpreadsheetId(string $input): string
    {
        if (preg_match('/\/d\/([a-zA-Z0-9-_]+)/', $input, $matches)) {
            return $matches[1];
        }
        
        // Si l'utilisateur a collé l'ID avec /edit à la fin par erreur
        if (strpos($input, '/') !== false) {
            $parts = explode('/', $input);
            return $parts[0];
        }

        return $input;
    }

    /**
     * Synchronise les commandes depuis un Google Sheet vers ZLMS.
     *
     * @param  Client  $client        Client marchand propriétaire des commandes
     * @param  string  $spreadsheetId ID du Google Sheet (dans l'URL)
     * @param  string  $apiKey        Clé API Google (lecture seule suffit)
     * @param  string  $range         Plage de cellules à lire (ex: "Commandes!A2:I500")
     * @return array{synced: int, skipped: int, errors: array<string>}
     */
    public function syncFromSheet(
        Client $client,
        string $spreadsheetId,
        ?string $apiKey = null,
        ?string $range = null
    ): array {
        $apiKey = $this->resolveApiKey($apiKey);
        $range  = $this->resolveRange($range);
        $spreadsheetId = $this->extractSpreadsheetId($spreadsheetId);
        
        $synced  = 0;
        $skipped = 0;
        $errors  = [];

        if (empty(trim((string)$apiKey))) {
            return [
                'synced'  => 0,
                'skipped' => 0,
                'errors'  => ["La clé API Google Sheets (GOOGLE_SHEETS_API_KEY) est vide dans le fichier .env."],
            ];
        }

        try {
            $url = self::SHEETS_API_BASE . "/{$spreadsheetId}/values/" . urlencode($range);

            $response = Http::withoutVerifying()->timeout(30)->get($url, [
                'key'              => $apiKey,
                'valueRenderOption' => 'UNFORMATTED_VALUE',
            ]);

            if ($response->failed()) {
                $errorBody = $response->json('error.message', 'Erreur inconnue');
                return [
                    'synced'  => 0,
                    'skipped' => 0,
                    'errors'  => ["Erreur API Google Sheets : {$errorBody}"],
                ];
            }

            $rows = $response->json('values', []);

            if (empty($rows)) {
                return ['synced' => 0, 'skipped' => 0, 'errors' => ['Aucune donnée trouvée dans la feuille.']];
            }

            foreach ($rows as $index => $row) {
                $lineNumber = $index + 2;

                // Ignorer les lignes vides
                if (empty(array_filter($row))) {
                    continue;
                }

                // Normaliser la ligne (remplir les colonnes manquantes)
                $row = array_pad($row, 11, '');

                [$orderRef, $date, $customerName, $customerPhone, $customerAddress, $productName, $unitPrice, $quantity, $totalPrice, $status, $agentComment] = $row;

                // Validation minimale - on ignore silencieusement les lignes vides pour ne pas spammer d'erreurs
                if (empty(trim($customerName)) || empty(trim($customerPhone))) {
                    $skipped++;
                    continue;
                }

                // Déduplication basique par téléphone (évite les reimports le même jour)
                $duplicate = Order::where('client_id', $client->id)
                    ->where('customer_phone', trim($customerPhone))
                    ->whereDate('created_at', today())
                    ->exists();

                if ($duplicate) {
                    $skipped++;
                    continue;
                }

                try {
                    DB::transaction(function () use (
                        $client, $orderRef, $date, $customerName, $customerPhone,
                        $customerAddress, $productName, $unitPrice, $quantity, $status, $agentComment
                    ) {
                        $fullNotes = "";
                        if (!empty(trim($agentComment))) {
                            $fullNotes .= "Commentaire Agent: " . trim($agentComment);
                        }
                        if (!empty(trim($status))) {
                            $fullNotes .= "\nStatut Sheet: " . trim($status);
                        }
                        if (!empty(trim($orderRef))) {
                            $fullNotes .= "\nRéf Originale: " . trim($orderRef);
                        }
                        if (!empty(trim($date))) {
                            $fullNotes .= "\nDate Originale: " . trim($date);
                        }

                        $order = Order::create([
                            'client_id'        => $client->id,
                            'status'           => Order::STATUS_NEW,
                            'total'            => 0,
                            'customer_name'    => trim($customerName),
                            'customer_phone'   => trim($customerPhone),
                            'customer_address' => trim($customerAddress ?: 'Non précisée'),
                            'customer_city'    => '',
                            'customer_country' => '',
                            'notes'            => trim($fullNotes) ?: null,
                        ]);

                        // Associer ou créer le produit
                        if (!empty(trim($productName))) {
                            $priceVal = (float) str_replace(',', '.', preg_replace('/[^-0-9\.,]/', '', $unitPrice));

                            $product = Product::firstOrCreate(
                                ['client_id' => $client->id, 'name' => trim($productName)],
                                ['sku' => \Illuminate\Support\Str::slug(trim($productName)), 'price' => $priceVal]
                            );

                            if ($product) {
                                // Mettre à jour le prix si différent
                                if ($priceVal > 0 && $product->price != $priceVal) {
                                    $product->update(['price' => $priceVal]);
                                }

                                $qty = max(1, (int) $quantity);
                                OrderItem::create([
                                    'order_id'   => $order->id,
                                    'product_id' => $product->id,
                                    'quantity'   => $qty,
                                    'price'      => $priceVal > 0 ? $priceVal : $product->price,
                                ]);
                                $order->update(['total' => $qty * ($priceVal > 0 ? $priceVal : $product->price)]);
                            }
                        }
                    });

                    $synced++;
                } catch (\Exception $e) {
                    Log::error("GoogleSheets import line {$lineNumber}: " . $e->getMessage());
                    $errors[] = "Ligne {$lineNumber} : {$e->getMessage()}";
                    $skipped++;
                }
            }
        } catch (\Exception $e) {
            Log::error("GoogleSheets sync failed: " . $e->getMessage());
            $errors[] = "Erreur de connexion : {$e->getMessage()}";
        }

        return compact('synced', 'skipped', 'errors');
    }

    /**
     * Valide la configuration d'un Google Sheet (test de connexion).
     *
     * @return array{success: bool, message: string, rows_count?: int}
     */
    public function testConnection(string $spreadsheetId, ?string $apiKey = null): array
    {
        $apiKey = $this->resolveApiKey($apiKey);
        $spreadsheetId = $this->extractSpreadsheetId($spreadsheetId);

        if (!$apiKey) {
            return ['success' => false, 'message' => 'Clé API Google non configurée. Renseignez-la dans le .env (GOOGLE_SHEETS_API_KEY) ou dans le formulaire.'];
        }

        try {
            $url = self::SHEETS_API_BASE . "/{$spreadsheetId}";
            $response = Http::withoutVerifying()->timeout(10)->get($url, ['key' => $apiKey]);

            if ($response->successful()) {
                $title = $response->json('properties.title', 'Feuille inconnue');
                return [
                    'success' => true,
                    'message' => "Connexion réussie : « {$title} »",
                ];
            }

            $errorMsg = $response->json('error.message', "HTTP {$response->status()}");
            return ['success' => false, 'message' => "Erreur : {$errorMsg}"];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => "Impossible de joindre Google : {$e->getMessage()}"];
        }
    }
}
