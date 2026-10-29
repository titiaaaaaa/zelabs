<?php

use App\Livewire\Accueil\AccueilDelivery;
use App\Livewire\Audit\AuditIndex;
use App\Livewire\ClientPendingAssociation;
use App\Livewire\Closing\ClosingAgentDelivery;
use App\Livewire\CommunityChat;
use App\Livewire\Dashboard;
use App\Livewire\Deliveries\DeliveryList;
use App\Livewire\Import\OrderImport;
use App\Livewire\Clients\ClientList;
use App\Livewire\Orders\OrderList;
use App\Livewire\Products\ProductList;
use App\Livewire\Reports\ReportIndex;
use App\Livewire\Settings\CommissionSettings;
use App\Livewire\StockManager\StockOrderPreparation;
use App\Livewire\Stocks\StockList;
use App\Livewire\Users\UserList;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
Route::view('/plateforme', 'plateforme')->name('plateforme');
Route::view('/services', 'services')->name('services');

// Route pour les clients en attente d'association (accessible uniquement aux clients connectés sans client_id)
Route::middleware(['auth'])->group(function () {
    Route::get('client/pending-association', ClientPendingAssociation::class)
        ->name('client.pending-association');
});

Route::middleware(['auth', 'verified', 'check.client.association'])->group(function () {

    // Dashboard
    Route::get('dashboard', Dashboard::class)->name('dashboard');

    // Chatbot / Communauté Client (le profil accueil n'y a pas accès)
    Route::get('community-chat', CommunityChat::class)
        ->middleware('role:admin,client,closing_agent,stock_manager')
        ->name('community-chat');

    // Catalogue des produits - admin, gestionnaire stock, client, closing
    Route::get('products', ProductList::class)
        ->middleware('role:admin,stock_manager,closing_agent,client')
        ->name('products');

    // Gestion des commandes - admin, closing, client (lecture seule), stock_manager, accueil
    Route::get('orders', OrderList::class)
        ->middleware('role:admin,closing_agent,client,stock_manager,accueil')
        ->name('orders');

    // Suivi des closeurs - remplace la page Commandes pour le profil accueil
    Route::get('closers-performance', \App\Livewire\Accueil\CloserPerformance::class)
        ->middleware('role:admin,accueil')
        ->name('closers-performance');

    // Gestion des stocks - admin, gestionnaire stock, client (lecture seule)
    Route::get('stocks', StockList::class)
        ->middleware('role:admin,stock_manager,closing_agent,client')
        ->name('stocks');

    // Espace Accueil - affectation et remise des colis
    Route::get('accueil-deliveries', AccueilDelivery::class)
        ->middleware('role:admin,accueil')
        ->name('accueil-deliveries');

    // Espace Gestionnaire de stock - préparation des commandes
    Route::get('stock-preparation', StockOrderPreparation::class)
        ->middleware('role:admin,stock_manager')
        ->name('stock-preparation');

    // Clients marchands - admin uniquement
    Route::get('clients', ClientList::class)
        ->middleware('role:admin')
        ->name('clients');

    // Boutiques - admin + client
    Route::get('stores', \App\Livewire\Stores\StoreManager::class)
        ->middleware('role:admin,client')
        ->name('stores');

    // Livraisons - admin + accueil + agent livreur
    Route::get('deliveries', function() {
        return auth()->user()->isDeliveryAgent() 
            ? redirect()->route('mobile-delivery') 
            : app(DeliveryList::class)();
    })->middleware('role:admin,closing_agent,accueil,delivery_agent')->name('deliveries');

    // Espace dédié pour l'Agent Livreur Mobile
    Route::get('mobile-delivery', \App\Livewire\Deliveries\MobileDeliveryAgent::class)
        ->middleware('role:admin,delivery_agent,accueil')
        ->name('mobile-delivery');

    // Gestion des livraisons pour les agents de closing
    Route::get('closing-deliveries', ClosingAgentDelivery::class)
        ->middleware('role:admin,closing_agent')
        ->name('closing-deliveries');

    // Utilisateurs - admin uniquement
    Route::get('users', UserList::class)
        ->middleware('role:admin')
        ->name('users');

    // Import Commandes - admin + gestionnaire stock + client
    Route::get('import', OrderImport::class)
        ->middleware('role:admin,closing_agent,client')
        ->name('import');

    // Rapports & exports - admin + client (vue filtrée) + closing
    Route::get('reports', ReportIndex::class)
        ->middleware('role:admin,closing_agent,client')
        ->name('reports');

    // Journal d'audit - admin uniquement
    Route::get('audit', AuditIndex::class)
        ->middleware('role:admin')
        ->name('audit');

    // Paramètres des commissions - admin uniquement
    Route::get('settings/commissions', CommissionSettings::class)
        ->middleware('role:admin')
        ->name('settings.commissions');

    // Export PDF (route dédiée pour l'impression navigateur)
    Route::get('reports/print', function () {
        $from     = request('from', now()->startOfMonth()->format('Y-m-d'));
        $to       = request('to', now()->format('Y-m-d'));
        $clientId = request('client_id') ?: (auth()->user()->isClient() ? auth()->user()->client_id : null);

        $service = new \App\Services\ReportService();
        $data    = $service->generate(
            \Illuminate\Support\Carbon::parse($from),
            \Illuminate\Support\Carbon::parse($to),
            $clientId
        );

        return view('reports.print', $data);
    })->middleware(['auth', 'verified'])->name('reports.print');
});

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Webhooks Shopify (Synchronisation temps réel)
Route::post('api/webhooks/shopify/{action?}', [\App\Http\Controllers\Api\ShopifyWebhookController::class, 'handle'])
    ->name('api.webhooks.shopify');

// ── Shopify OAuth 1-Clic ──────────────────────────────────────────────────────
// connect → redirige vers Shopify (protégé par auth)
Route::get('shopify/connect', [\App\Http\Controllers\ShopifyOAuthController::class, 'connect'])
    ->middleware(['auth', 'verified'])
    ->name('shopify.connect');

// callback → Shopify renvoie le code ici (GET, pas de CSRF)
Route::get('shopify/callback', [\App\Http\Controllers\ShopifyOAuthController::class, 'callback'])
    ->middleware(['auth'])
    ->name('shopify.callback');

require __DIR__.'/auth.php';

