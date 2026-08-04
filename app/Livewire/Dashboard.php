<?php

namespace App\Livewire;

use App\Models\Client;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Product;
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

    public const COMMISSION_CLOSER   = 1000;
    public const COMMISSION_DELIVERY = 1500;
    public const COMMISSION_ZELABS   = 1500;
    public const COMMISSION_TOTAL    = 4000;

    public function render()
    {
        $user = auth()->user();

        // Rediriger vers le dashboard client si l'utilisateur est un client
        if ($user->isClient()) {
            return $this->renderClientDashboard($user);
        }

        // Rediriger vers le dashboard staff si l'utilisateur est closeur ou livreur
        if ($user->isClosingAgent() || $user->isDeliveryAgent()) {
            return $this->renderStaffDashboard($user);
        }

        return $this->renderAdminDashboard($user);
    }

    private function renderStaffDashboard(User $user): mixed
    {
        $today = today()->toDateString();
        
        if ($user->isDeliveryAgent()) {
            $totalDeliveries = Delivery::where('delivery_agent_id', $user->id)->count();
            $deliveredToday = Delivery::where('delivery_agent_id', $user->id)
                ->where('status', Delivery::STATUS_DELIVERED)
                ->whereDate('delivered_at', $today)
                ->count();
            $deliveredTotal = Delivery::where('delivery_agent_id', $user->id)
                ->where('status', Delivery::STATUS_DELIVERED)
                ->count();
                
            $dailyRevenue = $deliveredToday * self::COMMISSION_DELIVERY;
            $successRate = $totalDeliveries > 0 ? round(($deliveredTotal / $totalDeliveries) * 100, 1) : 0;
            
            // Récupérer les 5 dernières livraisons affectées
            $recentTasks = Order::with(['client', 'items.product'])
                ->where('assigned_delivery_id', $user->id)
                ->latest()
                ->take(5)
                ->get();
                
            return view('livewire.dashboard-staff', compact(
                'deliveredToday', 'dailyRevenue', 'successRate', 'recentTasks', 'totalDeliveries'
            ));
        }
        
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
                
            $dailyRevenue = $deliveredToday * self::COMMISSION_CLOSER;
            $successRate = $totalAssigned > 0 ? round(($deliveredTotal / $totalAssigned) * 100, 1) : 0;
            
            // Récupérer les 5 dernières commandes assignées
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

    private function renderAdminDashboard(User $user): mixed
    {
        // ── KPIs ──────────────────────────────────────────────────────────────
        $stats = [
            'active_shipments' => Order::inProgress()->count(),
            'delivered_today'  => Order::delivered()
                ->whereDate('updated_at', today())
                ->count(),
            'low_stock'        => Product::lowStock()->count(),
            'new_clients'      => Client::whereMonth('created_at', now()->month)->count(),
        ];

        // ── Graphique : commandes par heure (24h) ou par jour (7j) ───────────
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
            $merged = $labels->merge($chartData);
            $chartLabels = $merged->keys()->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m'))->values();
            $chartValues = $merged->values();
        } else {
            $hourExpression = DB::connection()->getDriverName() === 'sqlite'
                ? "CAST(strftime('%H', created_at) AS INTEGER)"
                : 'HOUR(created_at)';

            $chartData = Order::select(
                    DB::raw("{$hourExpression} as hour"),
                    DB::raw('COUNT(*) as total')
                )
                ->whereDate('created_at', today())
                ->groupBy('hour')
                ->orderBy('hour')
                ->pluck('total', 'hour');

            $chartLabels = collect(range(0, 23))->map(fn($h) => str_pad($h, 2, '0', STR_PAD_LEFT) . ':00');
            $chartValues = collect(range(0, 23))->map(fn($h) => $chartData->get($h, 0));
        }

        // ── Répartition statuts ───────────────────────────────────────────────
        $statusStats = Order::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->orderByDesc('total')
            ->limit(6)
            ->pluck('total', 'status');

        // ── Stats par pays ────────────────────────────────────────────────────
        $byCountry = Order::select('customer_country', DB::raw('COUNT(*) as total'))
            ->groupBy('customer_country')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // ── Performances agents closing ───────────────────────────────────────
        $today = today()->toDateString();
        $closerPerf = User::withRole(User::ROLE_CLOSING_AGENT)
            ->withCount(['assignedClosingOrders as total_orders',
                'assignedClosingOrders as confirmed_orders' => fn($q) =>
                    $q->where('status', Order::STATUS_CONFIRMED)])
            ->withCount(['assignedClosingOrders as delivered_today' => fn($q) =>
                $q->whereHas('delivery', fn($dq) =>
                    $dq->where('status', Delivery::STATUS_DELIVERED)
                      ->whereDate('delivered_at', $today))
            ])
            ->get()
            ->each(fn($a) => $a->daily_revenue = $a->delivered_today * self::COMMISSION_CLOSER);

        // ── Performances livreurs ─────────────────────────────────────────────
        $driverPerf = User::withRole(User::ROLE_DELIVERY_AGENT)
            ->withCount(['assignedDeliveries as total_deliveries',
                'assignedDeliveries as delivered' => fn($q) =>
                    $q->where('status', Delivery::STATUS_DELIVERED)])
            ->withCount(['assignedDeliveries as delivered_today' => fn($q) =>
                $q->where('status', Delivery::STATUS_DELIVERED)
                  ->whereDate('delivered_at', $today)])
            ->get()
            ->each(fn($a) => $a->daily_revenue = $a->delivered_today * self::COMMISSION_DELIVERY);

        // ── Dernières commandes ───────────────────────────────────────────────
        $recentOrders = Order::with('client')
            ->latest()
            ->take(8)
            ->get();

        // ── Derniers mouvements de stock ──────────────────────────────────────
        $recentMovements = StockMovement::with(['product', 'user'])
            ->latest('created_at')
            ->take(5)
            ->get();

        return view('livewire.dashboard-admin', compact(
            'stats', 'chartLabels', 'chartValues',
            'statusStats', 'byCountry', 'closerPerf', 'driverPerf',
            'recentOrders', 'recentMovements'
        ));
    }

    private function renderClientDashboard(User $user): mixed
    {
        $clientId = $user->client_id;

        if (empty($clientId) || !is_numeric($clientId)) {
            return view('livewire.dashboard-client', [
                'totalOrders' => 0, 'delivered' => 0, 'refused' => 0,
                'returned' => 0, 'inProgress' => 0, 'deliveryRate' => 0,
                'revenue' => 0, 'zeLabsFee' => 0, 'netRevenue' => 0,
                'zeLabsProducts' => 0, 'commissionPerProduct' => self::COMMISSION_TOTAL,
                'totalStock' => 0, 'lowStockCount' => 0, 'products' => collect(),
                'cLabels' => collect(), 'cValues' => collect(),
                'recentOrders' => collect(), 'statusBreakdown' => collect(),
            ]);
        }

        // ── KPIs client ───────────────────────────────────────────────────────
        $totalOrders    = Order::forClient($clientId)->count();
        $delivered      = Order::forClient($clientId)->delivered()->count();
        $refused        = Order::forClient($clientId)->whereIn('status', [Order::STATUS_REFUSED, Order::STATUS_CANCELLED])->count();
        $returned       = Order::forClient($clientId)->where('status', Order::STATUS_RETURNED)->count();
        $inProgress     = Order::forClient($clientId)->inProgress()->count();
        $deliveryRate   = $totalOrders > 0 ? round(($delivered / $totalOrders) * 100, 1) : 0;

        // Chiffre d'affaires (somme des commandes livrées)
        $revenue = Order::forClient($clientId)->delivered()->sum('total');

        // Commission Zelabs = 4000 F par produit (1000 closeur + 1500 livreur + 1500 Zelabs)
        $deliveredCount = Order::forClient($clientId)
            ->where('status', Order::STATUS_DELIVERED)
            ->withCount('items')
            ->get()
            ->sum('items_count');
        $commissionPerProduct = self::COMMISSION_TOTAL;
        $zeLabsFee = $deliveredCount * $commissionPerProduct;
        $netRevenue = $revenue - $zeLabsFee;
        $zeLabsProducts = $deliveredCount;

        // ── Stock disponible ──────────────────────────────────────────────────
        $products = Product::with('stock')
            ->forClientStore((int) $clientId)
            ->get();
        $totalStock    = $products->sum(fn($p) => $p->stock?->quantity ?? 0);
        $lowStockCount = $products->filter(fn($p) => $p->is_low_stock)->count();

        // ── Graphique évolution commandes (30 derniers jours) ─────────────────
        $chartData = Order::forClient($clientId)
            ->select(DB::raw('DATE(created_at) as day'), DB::raw('COUNT(*) as total'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day');

        $chartLabels = collect();
        for ($i = 29; $i >= 0; $i--) {
            $chartLabels->put(now()->subDays($i)->format('Y-m-d'), 0);
        }
        $merged      = $chartLabels->merge($chartData);
        $cLabels     = $merged->keys()->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m'))->values();
        $cValues     = $merged->values();

        // ── Dernières commandes ───────────────────────────────────────────────
        $recentOrders = Order::forClient($clientId)
            ->with('delivery')
            ->latest()
            ->take(10)
            ->get();

        // ── Répartition statuts ───────────────────────────────────────────────
        $statusBreakdown = Order::forClient($clientId)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->orderByDesc('total')
            ->pluck('total', 'status');

        return view('livewire.dashboard-client', compact(
            'totalOrders', 'delivered', 'refused', 'returned', 'inProgress',
            'deliveryRate', 'revenue', 'zeLabsFee', 'netRevenue', 'zeLabsProducts', 'commissionPerProduct',
            'totalStock', 'lowStockCount', 'products',
            'cLabels', 'cValues', 'recentOrders', 'statusBreakdown'
        ));
    }

    public function setChartPeriod(string $period): void
    {
        $this->chartPeriod = $period;
    }
}
