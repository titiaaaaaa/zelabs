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

        if ($user->isClient()) {
            return $this->renderClientDashboard($user);
        }

        if ($user->isClosingAgent() || $user->isDeliveryAgent() || $user->isAccueil() || $user->isStockManager()) {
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
        $stats = [
            'active_shipments' => Order::inProgress()->count(),
            'delivered_today'  => Order::delivered()
                ->whereDate('updated_at', today())
                ->count(),
            'low_stock'        => Product::lowStock()->count(),
            'new_clients'      => Client::whereMonth('created_at', now()->month)->count(),
        ];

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

        $recentOrders = Order::with(['client', 'items.product'])
            ->latest()
            ->take(5)
            ->get();

        $recentMovements = StockMovement::with(['product', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.dashboard-admin', compact(
            'stats', 'chartPoints', 'recentOrders', 'recentMovements'
        ));
    }

    private function renderClientDashboard(User $user): mixed
    {
        $clientId = $user->client_id;

        $stats = [
            'my_orders'    => Order::where('client_id', $clientId)->count(),
            'my_delivered' => Order::where('client_id', $clientId)->where('status', Order::STATUS_DELIVERED)->count(),
            'my_products'  => Product::where('client_id', $clientId)->count(),
            'my_low_stock' => Product::where('client_id', $clientId)->lowStock()->count(),
        ];

        $myOrders = Order::where('client_id', $clientId)
            ->with('items.product')
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.dashboard-client', compact('stats', 'myOrders'));
    }
}
