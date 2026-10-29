<?php

namespace App\Livewire\Import;

use App\Models\Client;
use App\Models\Order;
use App\Services\GoogleSheetsService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Import Commandes')]
class OrderImport extends Component
{
    // ── Google Sheets ─────────────────────────────────────────────────────────
    public int    $sheetsClientId = 0;
    public string $sheetsId       = '';

    public function mount(): void
    {
        if (auth()->user()->isClient() && auth()->user()->client_id) {
            $this->sheetsClientId = auth()->user()->client_id;
        }
    }

    // ── Résultats / messages ──────────────────────────────────────────────────
    public ?string $message    = null;
    public string  $msgStatus  = ''; // success | error | warning
    public array   $results    = [];
    public bool    $showResults = false;

    // ── Google Sheets Sync ─────────────────────────────────────────────────────
    public function syncGoogleSheets(): void
    {
        $this->validate([
            'sheetsClientId' => 'required|integer|exists:clients,id',
            'sheetsId'       => 'required|string',
        ]);

        try {
            $client  = Client::findOrFail($this->sheetsClientId);
            $service = new GoogleSheetsService();
            
            // Utiliser la plage par défaut depuis la config
            $defaultRange = config('zelabs.google_sheets.default_range', 'A2:L1000');
            $result  = $service->syncFromSheet($client, $this->sheetsId, null, $defaultRange);

            $this->msgStatus  = empty($result['errors']) ? 'success' : 'warning';
            $this->message    = "{$result['synced']} commande(s) importées, {$result['skipped']} ignorées.";
            if (!empty($result['errors'])) {
                $this->results     = ['errors' => $result['errors']];
                $this->showResults = true;
            }
        } catch (\Exception $e) {
            $this->msgStatus = 'error';
            $this->message   = 'Erreur Google Sheets : ' . $e->getMessage();
        }
    }

    public function dismissMessage(): void
    {
        $this->message    = null;
        $this->showResults = false;
        $this->results    = [];
    }

    public function render()
    {
        $user = auth()->user();
        $isClient = $user->isClient();

        // Les clients ne voient pas la liste complète, juste leur propre client
        $clients = $isClient ? collect() : Client::orderBy('name')->get();
        
        // Filtrer les commandes récentes pour n'afficher que celles du client connecté
        $recentOrdersQuery = Order::with(['client', 'items.product'])
            ->whereIn('status', [Order::STATUS_NEW, Order::STATUS_PENDING]);
        
        if ($isClient) {
            if ($user->client_id) {
                $recentOrdersQuery->where('client_id', $user->client_id);
            } else {
                // Client sans client_id ne voit rien
                $recentOrdersQuery->whereRaw('1 = 0');
            }
        }
        
        $recentOrders = $recentOrdersQuery->latest()->take(8)->get();

        // Filtrer les statistiques pour ne compter que les commandes du client
        $statsQuery = Order::query();
        
        if ($isClient) {
            if ($user->client_id) {
                $statsQuery->where('client_id', $user->client_id);
            } else {
                // Client sans client_id ne voit rien
                $statsQuery->whereRaw('1 = 0');
            }
        }
        
        $stats = [
            'total_today' => (clone $statsQuery)->whereDate('created_at', today())->count(),
            'new'         => (clone $statsQuery)->where('status', Order::STATUS_NEW)->count(),
            'pending'     => (clone $statsQuery)->where('status', Order::STATUS_PENDING)->count(),
        ];

        return view('livewire.import.order-import', compact(
            'clients', 'recentOrders', 'stats', 'isClient'
        ));
    }
}
