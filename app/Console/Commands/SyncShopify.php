<?php

namespace App\Console\Commands;

use App\Models\Store;
use App\Services\ShopifyService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncShopify extends Command
{
    /**
     * Signature du nom de la commande console.
     *
     * @var string
     */
    protected $signature = 'shopify:sync {--store= : ID de la boutique spécifique à synchroniser}';

    /**
     * Description de la commande console.
     *
     * @var string
     */
    protected $description = 'Synchronise automatiquement les produits et commandes depuis Shopify pour toutes les boutiques connectées.';

    /**
     * Exécution de la commande.
     */
    public function handle(ShopifyService $shopifyService): int
    {
        $storeId = $this->option('store');

        $query = Store::whereNotNull('shopify_shop_url')
            ->whereNotNull('shopify_access_token')
            ->where('shopify_shop_url', '!=', '')
            ->where('shopify_access_token', '!=', '');

        if ($storeId) {
            $query->where('id', $storeId);
        }

        $stores = $query->get();

        if ($stores->isEmpty()) {
            $this->warn('Aucune boutique Shopify connectée trouvée.');
            return Command::SUCCESS;
        }

        $this->info("Début de la synchronisation Shopify pour {$stores->count()} boutique(s)...");
        Log::info("ShopifySync Cron: Début de la synchronisation pour {$stores->count()} boutique(s).");

        $totalProductsSynced = 0;
        $totalOrdersSynced = 0;
        $errorsCount = 0;

        foreach ($stores as $store) {
            $this->line("-> Synchronisation boutique: <fg=cyan>{$store->name}</> ({$store->shopify_shop_url})");

            // 1. Sync Produits
            $productResult = $shopifyService->syncProducts($store);
            $totalProductsSynced += ($productResult['synced'] ?? 0) + ($productResult['updated'] ?? 0);

            if (!empty($productResult['errors'])) {
                foreach ($productResult['errors'] as $error) {
                    $this->error("   [Produits Error] {$error}");
                    Log::error("ShopifySync Cron ({$store->name}): {$error}");
                    $errorsCount++;
                }
            } else {
                $this->info("   [Produits] Nouveaux: {$productResult['synced']}, Mis à jour: {$productResult['updated']}");
            }

            // 2. Sync Commandes
            $orderResult = $shopifyService->syncOrders($store);
            $totalOrdersSynced += $orderResult['synced'] ?? 0;

            if (!empty($orderResult['errors'])) {
                foreach ($orderResult['errors'] as $error) {
                    $this->error("   [Commandes Error] {$error}");
                    Log::error("ShopifySync Cron ({$store->name}): {$error}");
                    $errorsCount++;
                }
            } else {
                $this->info("   [Commandes] Importées: {$orderResult['synced']}, Déjà existantes: {$orderResult['skipped']}");
            }
        }

        $this->newLine();
        $this->info("Synchronisation Shopify terminée ! Total Produits: {$totalProductsSynced}, Total Commandes: {$totalOrdersSynced}, Erreurs: {$errorsCount}");
        Log::info("ShopifySync Cron terminé: {$totalProductsSynced} produits, {$totalOrdersSynced} commandes synchronisées.");

        return Command::SUCCESS;
    }
}
