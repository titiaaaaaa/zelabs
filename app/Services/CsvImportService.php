<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CsvImportService
{
    // Colonnes attendues dans le fichier CSV (dans cet ordre ou via les en-têtes)
    public const REQUIRED_COLUMNS = [
        'customer_name',
        'customer_phone',
        'customer_address',
        'customer_country',
        'sku',
        'quantity',
    ];

    public const OPTIONAL_COLUMNS = [
        'customer_city',
        'shopify_order_id',
        'notes',
        'price',
    ];

    /**
     * Importe les commandes depuis un fichier CSV pour un client donné.
     *
     * @param  \Illuminate\Http\UploadedFile|\Livewire\Features\SupportFileUploads\TemporaryUploadedFile  $file
     * @param  Client  $client
     * @return array{imported: int, failed: int, errors: array<string>}
     */
    public function import($file, Client $client): array
    {
        $path = $file->getRealPath();
        $rows = $this->parseCsv($path);

        $imported = 0;
        $failed   = 0;
        $errors   = [];

        foreach ($rows as $index => $row) {
            $lineNumber = $index + 2; // +2 car ligne 1 = en-têtes

            $validation = $this->validateRow($row, $lineNumber);
            if (!empty($validation)) {
                $errors = array_merge($errors, $validation);
                $failed++;
                continue;
            }

            try {
                DB::transaction(function () use ($row, $client) {
                    $order = Order::create([
                        'client_id'           => $client->id,
                        'assigned_closer_id'  => $client->closingAgents()->first()?->id,
                        'shopify_order_id'    => $row['shopify_order_id'] ?? null,
                        'status'              => Order::STATUS_NEW,
                        'total'               => 0,
                        'customer_name'       => trim($row['customer_name']),
                        'customer_phone'      => trim($row['customer_phone']),
                        'customer_address'    => trim($row['customer_address']),
                        'customer_city'       => trim($row['customer_city'] ?? ''),
                        'customer_country'    => trim($row['customer_country']),
                        'notes'               => null, // Réservé aux closeurs uniquement
                    ]);

                    $sku     = trim($row['sku']);
                    $product = Product::where('sku', $sku)
                                      ->where('client_id', $client->id)
                                      ->first();

                    if ($product) {
                        $qty   = (int) ($row['quantity'] ?? 1);
                        $price = isset($row['price']) && is_numeric($row['price'])
                            ? (float) $row['price']
                            : (float) $product->price;

                        OrderItem::create([
                            'order_id'   => $order->id,
                            'product_id' => $product->id,
                            'quantity'   => $qty,
                            'price'      => $price,
                        ]);

                        // Recalcul du total de la commande
                        $order->update(['total' => $qty * $price]);
                    }
                });

                $imported++;
            } catch (\Exception $e) {
                $failed++;
                $errors[] = "Ligne {$lineNumber} : Erreur lors de l'enregistrement - {$e->getMessage()}";
            }
        }

        return compact('imported', 'failed', 'errors');
    }

    /**
     * Parse un fichier CSV et retourne une collection de tableaux associatifs.
     *
     * @param string $path Chemin absolu du fichier
     * @return Collection<int, array<string, string>>
     */
    public function parseCsv(string $path): Collection
    {
        $rows    = [];
        $headers = [];

        if (($handle = fopen($path, 'r')) !== false) {
            $firstRow = true;

            while (($data = fgetcsv($handle, 0, ',')) !== false) {
                // Nettoyer le BOM éventuel UTF-8
                if ($firstRow) {
                    $data[0] = ltrim($data[0], "\xEF\xBB\xBF");
                    $headers = array_map('trim', $data);
                    $firstRow = false;
                    continue;
                }

                // Ignorer les lignes vides
                if (count(array_filter($data)) === 0) {
                    continue;
                }

                $rows[] = array_combine($headers, array_pad($data, count($headers), ''));
            }

            fclose($handle);
        }

        return collect($rows);
    }

    /**
     * Retourne un tableau d'exemples CSV pour guider l'utilisateur lors de l'import.
     */
    public function generateTemplate(): string
    {
        $columns = array_merge(self::REQUIRED_COLUMNS, self::OPTIONAL_COLUMNS);
        $header  = implode(',', $columns);
        $example = 'Jean Dupont,+22890000000,123 Rue Principale,Togo,SKU-001,2,Lomé,,Livrer avant 18h,25000';

        return $header . "\n" . $example;
    }

    /**
     * Valide une ligne CSV et retourne les erreurs éventuelles.
     *
     * @param  array<string, string>  $row
     * @return array<string>
     */
    private function validateRow(array $row, int $lineNumber): array
    {
        $errors = [];

        foreach (self::REQUIRED_COLUMNS as $column) {
            if (empty($row[$column] ?? '')) {
                $errors[] = "Ligne {$lineNumber} : La colonne '{$column}' est requise.";
            }
        }

        if (isset($row['quantity']) && !is_numeric($row['quantity'])) {
            $errors[] = "Ligne {$lineNumber} : La colonne 'quantity' doit être un nombre.";
        }

        if (isset($row['price']) && !empty($row['price']) && !is_numeric($row['price'])) {
            $errors[] = "Ligne {$lineNumber} : La colonne 'price' doit être un nombre.";
        }

        return $errors;
    }
}
