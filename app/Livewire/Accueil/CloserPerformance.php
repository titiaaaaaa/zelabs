<?php

namespace App\Livewire\Accueil;

use App\Models\Order;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Suivi des Closeurs')]
class CloserPerformance extends Component
{
    public string $search = '';

    public function render()
    {
        // Statuts considérés comme "abouti au livreur"
        $deliveryStatuses = [
            Order::STATUS_SHIPPED,
            Order::STATUS_IN_DELIVERY,
            Order::STATUS_DELIVERED,
        ];

        $closers = User::withRole(User::ROLE_CLOSING_AGENT)
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%");
            }))
            ->get()
            ->map(function ($closer) use ($deliveryStatuses) {
                // Récupérer les IDs des clients assignés à ce closer
                $clientIds = \App\Models\Client::whereHas('closingAgents', function($q) use ($closer) {
                    $q->where('closing_agent_id', $closer->id);
                })->pluck('id');
                
                // Compter les commandes par statut pour ces clients
                $closer->closing_count = Order::whereIn('client_id', $clientIds)
                    ->where('status', Order::STATUS_CLOSING)
                    ->count();
                    
                $closer->confirmed_count = Order::whereIn('client_id', $clientIds)
                    ->where('status', Order::STATUS_CONFIRMED)
                    ->count();
                    
                $closer->delivered_count = Order::whereIn('client_id', $clientIds)
                    ->whereIn('status', $deliveryStatuses)
                    ->count();
                    
                return $closer;
            })
            ->sortBy('name');

        $stats = [
            'closers'   => $closers->count(),
            'closing'   => $closers->sum('closing_count'),
            'confirmed' => $closers->sum('confirmed_count'),
            'delivered' => $closers->sum('delivered_count'),
        ];

        return view('livewire.accueil.closer-performance', compact('closers', 'stats'));
    }
}
