<?php

namespace App\Livewire;

use App\Models\Client;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Tableau de bord')]
class Dashboard extends Component
{
    public string $chartPeriod = '24h';

    public function refreshDashboard(): void
    {
        // Le cycle de rendu Livewire recharge les statistiques depuis la base.
    }

    // Récupérer les commissions depuis les settings
    public static function getCommissionCloser(): int
    {
        return Setting::get('commission_closer', 1000);
    }

    public static function getCommissionDelivery(): int
    {
        return Setting::get('commission_delivery', 1500);
    }

    public static function getCommissionZelabs(): int
    {
        return Setting::get('commission_zelabs', 4000);
    }

    public function render()
    {
        $user = auth()->user();

        if ($user->isAccueil()) {
            $this->redirect(route('accueil-deliveries'), navigate: true);
        }

        if ($user->isClient()) {
            return $this->renderClientDashboard($user);
        }

        if ($user->isClosingAgent() || $user->isStockManager()) {
            return $this->renderStaffDashboard($user);
        }

        return $this->renderAdminDashboard($user);
    }

    private function renderStaffDashboard(User $user): mixed
    {
        $today = today()->toDateString();

        if ($user->isClosingAgent()) {
            $totalAssigned = Order::where('assigned_closer_id', $user->id)->count();
            $deliveredToday = Order::where('assigned_closer_id', $user->id)
                ->whereHas('delivery', function ($q) use ($today) {
                    $q->where('status', Delivery::STATUS_DELIVERED)
                      ->whereDate('delivered_at', $today);
                })
                ->count();
            $deliveredTotal = Order::where('assigned_closer_id', $user->id)
                ->where('status', Order::STATUS_DELIVERED)
                ->count();

            $dailyRevenue = $deliveredToday * self::getCommissionCloser();
            $successRate = $totalAssigned > 0 ? round(($deliveredTotal / $totalAssigned) * 100, 1) : 0;

            $recentTasks = Order::with(['client', 'items.product', 'deliveryAgent'])
                ->where('assigned_closer_id', $user->id)
                ->latest()
                ->take(5)
                ->get();

            return view('livewire.dashboard-staff', compact(
                'deliveredToday', 'dailyRevenue', 'successRate', 'recentTasks', 'totalAssigned'
            ));
        }

        return view('livewire.dashboard-staff');
    }

    public function setChartPeriod(string $period): void
    {
        $this->chartPeriod = $period;
    }

    private function renderAdminDashboard(User $user): mixed
    {
        $today = today()->toDateString();

        $stats = [
            'active_shipments' => Order::inProgress()->count(),
            'delivered_today'  => Order::delivered()
                ->whereDate('updated_at', today())
                ->count(),
            'low_stock'        => Product::lowStock()->count(),
            'new_clients'      => Client::whereMonth('created_at', now()->month)->count(),
        ];

        // Performers closeurs
        $closers = User::withRole(User::ROLE_CLOSING_AGENT)->active()->get();
        $closerPerf = $closers->map(function ($c) use ($today) {
            // Récupérer tous les clients assignés à ce closer
            $clientIds = \App\Models\Client::whereHas('closingAgents', function($q) use ($c) {
                $q->where('closing_agent_id', $c->id);
            })->pluck('id');
            
            // Compter les commandes de ces clients
            $totalOrders = Order::whereIn('client_id', $clientIds)->count();
            $confirmed = Order::whereIn('client_id', $clientIds)
                ->whereIn('status', [Order::STATUS_CONFIRMED, Order::STATUS_PREPARED, Order::STATUS_SHIPPED, Order::STATUS_DELIVERED])
                ->count();
            $deliveredToday = Order::whereIn('client_id', $clientIds)
                ->where('status', Order::STATUS_DELIVERED)
                ->whereDate('updated_at', $today)
                ->count();

            \Log::info("Closer {$c->name}: clients=" . $clientIds->count() . ", total=$totalOrders, confirmed=$confirmed, today=$deliveredToday");

            $c->total_orders = $totalOrders;
            $c->confirmed_orders = $confirmed;
            $c->delivered_today = $deliveredToday;
            $c->daily_revenue = $deliveredToday * self::getCommissionCloser();
            return $c;
        });

        // Performers livreurs
        $drivers = User::withRole(User::ROLE_DELIVERY_AGENT)->active()->get();
        $driverPerf = $drivers->map(function ($d) use ($today) {
            $totalDeliveries = Delivery::where('delivery_agent_id', $d->id)->count();
            $delivered = Delivery::where('delivery_agent_id', $d->id)->where('status', Delivery::STATUS_DELIVERED)->count();
            $deliveredToday = Delivery::where('delivery_agent_id', $d->id)
                ->where('status', Delivery::STATUS_DELIVERED)
                ->whereDate('delivered_at', $today)
                ->count();

            $d->total_deliveries = $totalDeliveries;
            $d->delivered = $delivered;
            $d->delivered_today = $deliveredToday;
            $d->daily_revenue = $deliveredToday * self::getCommissionDelivery();
            return $d;
        });

        $statusStats = Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        $byCountry = Order::select('customer_country', DB::raw('count(*) as total'))
            ->whereNotNull('customer_country')
            ->where('customer_country', '!=', '')
            ->groupBy('customer_country')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        if ($this->chartPeriod === '7j') {
            $chartData = Order::select(
                    DB::raw('DATE(created_at) as label'),
                    DB::raw('COUNT(*) as total')
                )
                ->where('created_at', '>=', now()->subDays(7))
                ->groupBy('label')
                ->orderBy('label')
                ->pluck('total', 'label');

            $labels = collect();
            for ($i = 6; $i >= 0; $i--) {
                $labels->put(now()->subDays($i)->format('Y-m-d'), 0);
            }
            $chartPoints = $labels->merge($chartData);
        } else {
            $chartData = Order::select(
                    DB::raw('HOUR(created_at) as hour'),
                    DB::raw('COUNT(*) as total')
                )
                ->whereDate('created_at', today())
                ->groupBy('hour')
                ->pluck('total', 'hour');

            $chartPoints = collect(array_fill(0, 24, 0))
                ->replace($chartData->mapWithKeys(fn($val, $key) => [(int)$key => $val]));
        }

        $chartLabels = $chartPoints->keys()->toArray();
        $chartValues = $chartPoints->values()->toArray();

        $recentOrders = Order::with(['client', 'items.product'])
            ->latest()
            ->take(5)
            ->get();

        $recentMovements = StockMovement::with(['product', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.dashboard-admin', compact(
            'stats', 'closerPerf', 'driverPerf', 'statusStats', 'byCountry',
            'chartLabels', 'chartValues', 'recentOrders', 'recentMovements'
        ));
    }

    private function renderClientDashboard(User $user): mixed
    {
        $clientId = $user->client_id;

        $deliveredOrders = Order::where('client_id', $clientId)->where('status', Order::STATUS_DELIVERED)->get();
        $totalOrdersCount = Order::where('client_id', $clientId)->count();
        $deliveredCount = $deliveredOrders->count();

        $revenue = $deliveredOrders->sum('total');
        $commissionPerProduct = self::getCommissionZelabs();
        
        $zeLabsProducts = 0;
        foreach ($deliveredOrders as $order) {
            $zeLabsProducts += $order->items()->sum('quantity');
        }

        $zeLabsFee = $zeLabsProducts * $commissionPerProduct;
        $netRevenue = max($revenue - $zeLabsFee, 0);
        $deliveryRate = $totalOrdersCount > 0 ? round(($deliveredCount / $totalOrdersCount) * 100, 1) : 0;

        $stats = [
            'my_orders'    => $totalOrdersCount,
            'my_delivered' => $deliveredCount,
            'my_products'  => Product::where('client_id', $clientId)->inActiveStores()->count(),
            'my_low_stock' => Product::where('client_id', $clientId)->inActiveStores()->lowStock()->count(),
        ];

        $myOrders = Order::where('client_id', $clientId)
            ->with('items.product')
            ->latest()
            ->take(5)
            ->get();

        // Statistiques détaillées par statut
        $totalOrders = $totalOrdersCount;
        $inProgress = Order::where('client_id', $clientId)->inProgress()->count();
        $delivered = $deliveredCount;
        $refused = Order::where('client_id', $clientId)
            ->whereIn('status', [Order::STATUS_REFUSED, Order::STATUS_CANCELLED])
            ->count();
        $returned = Order::where('client_id', $clientId)->where('status', Order::STATUS_RETURNED)->count();

        // Répartition des statuts pour le graphique
        $statusBreakdown = Order::where('client_id', $clientId)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        // Données pour le graphique (30 derniers jours)
        $chartData = Order::where('client_id', $clientId)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $cLabels = collect();
        for ($i = 29; $i >= 0; $i--) {
            $cLabels->put(now()->subDays($i)->format('Y-m-d'), 0);
        }
        $chartPoints = $cLabels->merge($chartData);
        $cLabels = $chartPoints->keys()->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m'))->toArray();
        $cValues = $chartPoints->values()->toArray();

        // Données de stock
        $products = Product::where('client_id', $clientId)
            ->inActiveStores() // Seulement produits en boutique
            ->with('stock')
            ->orderBy('name')
            ->get();
        
        $totalStock = Stock::whereHas('product', function($q) use ($clientId) {
            $q->where('client_id', $clientId)->inActiveStores();
        })->sum('quantity');
        
        $lowStockCount = Product::where('client_id', $clientId)->inActiveStores()->lowStock()->count();
        
        $recentOrders = $myOrders;

        return view('livewire.dashboard-client', compact(
            'stats', 'myOrders', 'revenue', 'netRevenue', 'zeLabsFee',
            'zeLabsProducts', 'commissionPerProduct', 'deliveryRate',
            'totalOrders', 'inProgress', 'delivered', 'refused', 'returned',
            'statusBreakdown', 'cLabels', 'cValues', 'products', 'totalStock', 
            'lowStockCount', 'recentOrders'
        ));
    }
}
