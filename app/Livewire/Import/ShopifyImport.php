<?php

namespace App\Livewire\Import;

use App\Models\Client;
use App\Models\Order;
use App\Services\CsvImportService;
use App\Services\GoogleSheetsService;
use App\Services\ShopifyService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app')]
#[Title('Import & Shopify')]
class ShopifyImport extends Component
{
    use WithFileUploads;

    // ── CSV ───────────────────────────────────────────────────────────────────
    public $csvFile           = null;
    public int $csvClientId   = 0;

    // ── Shopify ───────────────────────────────────────────────────────────────
    public bool $showSimulateModal = false;
    public int  $simulateClientId  = 0;
    public int  $simulateCount     = 5;

    // ── Google Sheets ─────────────────────────────────────────────────────────
    public int    $sheetsClientId    = 0;
    public string $sheetsId          = '';
    public string $sheetsRange       = '';
    public bool   $testingConnection = false;

    public function mount(): void
    {
        // Pré-remplir depuis la config globale
        $this->sheetsRange  = config('zelabs.google_sheets.default_range', 'A2:L1000');

        if (auth()->user()->isClient() && auth()->user()->client_id) {
            $this->csvClientId = auth()->user()->client_id;
            $this->simulateClientId = auth()->user()->client_id;
            $this->sheetsClientId = auth()->user()->client_id;
        }
    }

    // ── Résultats / messages ──────────────────────────────────────────────────
    public ?string $message    = null;
    public string  $msgStatus  = ''; // success | error | warning
    public array   $results    = [];
    public bool    $showResults = false;

    public function updatedCsvFile(): void
    {
        $this->validate(['csvFile' => 'file|mimes:csv,txt|max:10240']);
    }

    // ── CSV Import ────────────────────────────────────────────────────────────
    public function importCsv(): void
    {
        $this->validate([
            'csvFile'    => 'required|file|mimes:csv,txt|max:10240',
            'csvClientId' => 'required|integer|exists:clients,id',
        ]);

        try {
            $client  = Client::findOrFail($this->csvClientId);
            $service = new CsvImportService();
            $result  = $service->import($this->csvFile, $client);

            $this->results    = $result;
            $this->showResults = true;
            $this->msgStatus  = $result['failed'] > 0 ? 'warning' : 'success';
            $this->message    = "Import terminé : {$result['imported']} commandes créées, {$result['failed']} erreurs.";
        } catch (\Exception $e) {
            $this->msgStatus = 'error';
            $this->message   = 'Erreur import CSV : ' . $e->getMessage();
        }

        $this->csvFile = null;
    }

    public function downloadTemplate(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $service  = new CsvImportService();
        $content  = $service->generateTemplate();
        $filename = 'modele_import_zlms.csv';

        return response()->streamDownload(function () use ($content) {
            echo "\xEF\xBB\xBF" . $content;
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // ── Shopify Sync ──────────────────────────────────────────────────────────
    public function syncShopify(int $clientId): void
    {
        try {
            $client  = Client::findOrFail($clientId);
            $service = new ShopifyService();
            $result  = $service->syncOrders($client);

            $this->msgStatus  = empty($result['errors']) ? 'success' : 'warning';
            $this->message    = "{$result['synced']} commande(s) sync., {$result['skipped']} ignorée(s).";
            if (!empty($result['errors'])) {
                $this->message .= ' (' . count($result['errors']) . ' erreur(s))';
            }
        } catch (\Exception $e) {
            $this->msgStatus = 'error';
            $this->message   = 'Erreur Shopify : ' . $e->getMessage();
        }
    }

    public function simulateShopify(): void
    {
        $this->validate([
            'simulateClientId' => 'required|integer|exists:clients,id',
            'simulateCount'    => 'required|integer|min:1|max:50',
        ]);

        try {
            $client  = Client::findOrFail($this->simulateClientId);
            $service = new ShopifyService();
            $result  = $service->simulate($client, $this->simulateCount);

            $this->msgStatus       = 'success';
            $this->message         = "{$result['synced']} commande(s) simulée(s) créées.";
            $this->showSimulateModal = false;
        } catch (\Exception $e) {
            $this->msgStatus = 'error';
            $this->message   = 'Erreur simulation : ' . $e->getMessage();
        }
    }

    // ── Google Sheets ─────────────────────────────────────────────────────────
    public function testSheetsConnection(): void
    {
        $this->validate([
            'sheetsId'     => 'required|string',
        ]);

        $this->testingConnection = true;
        $service = new GoogleSheetsService();
        $result  = $service->testConnection($this->sheetsId, null);

        $this->msgStatus         = $result['success'] ? 'success' : 'error';
        $this->message           = $result['message'];
        $this->testingConnection = false;
    }

    public function syncGoogleSheets(): void
    {
        $this->validate([
            'sheetsClientId' => 'required|integer|exists:clients,id',
            'sheetsId'       => 'required|string',
            'sheetsRange'    => 'required|string',
        ]);

        try {
            $client  = Client::findOrFail($this->sheetsClientId);
            $service = new GoogleSheetsService();
            $result  = $service->syncFromSheet($client, $this->sheetsId, null, $this->sheetsRange);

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
        $clients        = Client::orderBy('name')->get();
        $shopifyClients = Client::withShopify()->get();

        $recentOrders = Order::with(['client', 'items.product'])
            ->whereIn('status', [Order::STATUS_NEW, Order::STATUS_PENDING])
            ->latest()
            ->take(8)
            ->get();

        $stats = [
            'total_today' => Order::whereDate('created_at', today())->count(),
            'new'         => Order::where('status', Order::STATUS_NEW)->count(),
            'pending'     => Order::where('status', Order::STATUS_PENDING)->count(),
        ];

        return view('livewire.import.shopify-import', compact(
            'clients', 'shopifyClients', 'recentOrders', 'stats'
        ));
    }
}
