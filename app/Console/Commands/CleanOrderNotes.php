<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class CleanOrderNotes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:clean-notes 
                            {--dry-run : Afficher ce qui serait nettoyé sans modifier la base}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Nettoie les notes importées depuis Shopify/Google Sheets pour les remplacer par NULL (réservé aux closeurs)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $dryRun = $this->option('dry-run');

        $this->info('🔍 Recherche des commandes avec des notes non-closeur...');

        // Trouver toutes les commandes avec des notes non vides
        $ordersWithNotes = Order::whereNotNull('notes')
            ->where('notes', '!=', '')
            ->get();

        if ($ordersWithNotes->isEmpty()) {
            $this->info('✅ Aucune commande avec des notes à nettoyer.');
            return self::SUCCESS;
        }

        $this->warn("📊 {$ordersWithNotes->count()} commande(s) trouvée(s) avec des notes.");

        if ($dryRun) {
            $this->newLine();
            $this->line('Mode DRY-RUN activé - Aperçu des notes qui seraient supprimées :');
            $this->newLine();

            foreach ($ordersWithNotes->take(10) as $order) {
                $this->line("  • Commande #{$order->id} ({$order->customer_name}):");
                $this->line("    Notes actuelles: " . $this->truncate($order->notes, 80));
                $this->newLine();
            }

            if ($ordersWithNotes->count() > 10) {
                $this->line("  ... et " . ($ordersWithNotes->count() - 10) . " autre(s)");
            }

            $this->newLine();
            $this->info('💡 Lancez sans --dry-run pour effectuer le nettoyage.');
            return self::SUCCESS;
        }

        // Confirmation
        if (!$this->confirm("Voulez-vous vraiment nettoyer les notes de {$ordersWithNotes->count()} commande(s) ?", false)) {
            $this->warn('❌ Opération annulée.');
            return self::FAILURE;
        }

        // Nettoyage
        $bar = $this->output->createProgressBar($ordersWithNotes->count());
        $bar->start();

        $cleaned = 0;
        foreach ($ordersWithNotes as $order) {
            $order->update(['notes' => null]);
            $cleaned++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->info("✅ {$cleaned} commande(s) nettoyée(s) avec succès !");
        $this->info('ℹ️  Les closeurs peuvent maintenant saisir leurs propres commentaires.');

        return self::SUCCESS;
    }

    /**
     * Tronque une chaîne pour l'affichage.
     */
    private function truncate(string $text, int $length = 50): string
    {
        return strlen($text) > $length 
            ? substr($text, 0, $length) . '...' 
            : $text;
    }
}
