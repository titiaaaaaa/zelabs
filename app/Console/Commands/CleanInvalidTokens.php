<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanInvalidTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stores:clean-invalid-tokens 
                            {--force : Nettoyer sans confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Nettoie les tokens Shopify invalides (non chiffrés correctement) de la base de données';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🔍 Recherche des tokens Shopify invalides...');

        $count = DB::table('stores')
            ->whereNotNull('shopify_access_token')
            ->where('shopify_access_token', '!=', '')
            ->count();

        if ($count === 0) {
            $this->info('✅ Aucun token à nettoyer.');
            return self::SUCCESS;
        }

        $this->warn("📊 {$count} boutique(s) avec des tokens Shopify trouvée(s).");
        $this->newLine();
        
        $this->line('⚠️  Cette commande va SUPPRIMER tous les tokens Shopify existants.');
        $this->line('    Les boutiques devront avoir un nouveau token ajouté depuis la page Boutiques.');
        $this->newLine();

        if (!$this->option('force')) {
            if (!$this->confirm('Voulez-vous continuer ?', false)) {
                $this->warn('❌ Opération annulée.');
                return self::FAILURE;
            }
        }

        // Nettoyer les tokens
        $cleaned = DB::table('stores')
            ->whereNotNull('shopify_access_token')
            ->where('shopify_access_token', '!=', '')
            ->update(['shopify_access_token' => null]);

        $this->newLine();
        $this->info("✅ {$cleaned} token(s) nettoyé(s) avec succès !");
        $this->info('ℹ️  Les boutiques peuvent maintenant recevoir un nouveau token depuis la page Gestion des Boutiques.');

        return self::SUCCESS;
    }
}
