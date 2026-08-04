<?php

use App\Livewire\Accueil\AccueilDelivery;
use App\Livewire\Audit\AuditIndex;
use App\Livewire\Closing\ClosingAgentDelivery;
use App\Livewire\CommunityChat;
use App\Livewire\Dashboard;
use App\Livewire\Deliveries\DeliveryList;
use App\Livewire\Import\ShopifyImport;
use App\Livewire\Clients\ClientList;
use App\Livewire\Orders\OrderList;
use App\Livewire\Products\ProductList;
use App\Livewire\Reports\ReportIndex;
use App\Livewire\StockManager\StockOrderPreparation;
use App\Livewire\Stocks\StockList;
use App\Livewire\Users\UserList;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
Route::view('/plateforme', 'plateforme')->name('plateforme');
Route::view('/services', 'services')->name('services');

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('dashboard', Dashboard::class)->name('dashboard');

    // Chatbot / Communauté Client
    Route::get('community-chat', CommunityChat::class)
        ->middleware('role:admin,client,closing_agent,accueil,stock_manager')
        ->name('community-chat');

    // Catalogue des produits — admin, gestionnaire stock, client, closing
    Route::get('products', ProductList::class)
        ->middleware('role:admin,stock_manager,closing_agent,client')
        ->name('products');

    // Gestion des commandes — admin, closing, client (lecture seule), accueil, stock_manager
    Route::get('orders', OrderList::class)
        ->middleware('role:admin,closing_agent,client,accueil,stock_manager')
        ->name('orders');

    // Gestion des stocks — admin, gestionnaire stock, client (lecture seule)
    Route::get('stocks', StockList::class)
        ->middleware('role:admin,stock_manager,closing_agent,client')
        ->name('stocks');

    // Espace Accueil — affectation et remise des colis
    Route::get('accueil-deliveries', AccueilDelivery::class)
        ->middleware('role:admin,accueil')
        ->name('accueil-deliveries');

    // Espace Gestionnaire de stock — préparation des commandes
    Route::get('stock-preparation', StockOrderPreparation::class)
        ->middleware('role:admin,stock_manager')
        ->name('stock-preparation');

    // Clients marchands — admin uniquement
    Route::get('clients', ClientList::class)
        ->middleware('role:admin')
        ->name('clients');

    // Boutiques — admin uniquement
    Route::get('stores', \App\Livewire\Stores\StoreManager::class)
        ->middleware('role:admin')
        ->name('stores');

    // Livraisons — admin + agents livraison + accueil
    Route::get('deliveries', DeliveryList::class)
        ->middleware('role:admin,delivery_agent,closing_agent,accueil')
        ->name('deliveries');

    // Gestion des livraisons pour les agents de closing
    Route::get('closing-deliveries', ClosingAgentDelivery::class)
        ->middleware('role:admin,closing_agent')
        ->name('closing-deliveries');

    // Utilisateurs — admin uniquement
    Route::get('users', UserList::class)
        ->middleware('role:admin')
        ->name('users');

    // Import & Shopify — admin + gestionnaire stock + client
    Route::get('import', ShopifyImport::class)
        ->middleware('role:admin,closing_agent,client')
        ->name('import');

    // Rapports & exports — admin + client (vue filtrée) + closing
    Route::get('reports', ReportIndex::class)
        ->middleware('role:admin,closing_agent,client')
        ->name('reports');

    // Journal d'audit — admin uniquement
    Route::get('audit', AuditIndex::class)
        ->middleware('role:admin')
        ->name('audit');

    // Export PDF (route dédiée pour l'impression navigateur)
    Route::get('reports/print', function () {
        $from     = request('from', now()->startOfMonth()->format('Y-m-d'));
        $to       = request('to', now()->format('Y-m-d'));
        $clientId = request('client_id') ?: (auth()->user()->isClient() ? auth()->user()->client_id : null);

        $service = new \App\Services\ReportService();
        $data    = $service->generate(
            \Carbon\Carbon::parse($from),
            \Carbon\Carbon::parse($to),
            $clientId
        );

        return view('reports.print', $data);
    })->middleware(['auth', 'verified'])->name('reports.print');
});

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
