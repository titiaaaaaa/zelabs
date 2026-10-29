<?php

namespace App\Livewire\Closing;

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Espace Closing')]
class ClosingAgentDelivery extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';

    // Notes éditables par commande
    public array $orderNotes = [];

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingStatusFilter(): void { $this->resetPage(); }

    /**
     * Mettre à jour le statut d'une commande dans la section closing
     */
    public function updateStatus(int $orderId, string $status): void
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $assignedClientIds = $user->isClosingAgent()
            ? $user->assignedClients()->pluck('clients.id')
            : collect();

        $order = Order::when($user->isClosingAgent(), fn($q) => $q->whereIn('client_id', $assignedClientIds))
            ->findOrFail($orderId);

        $order->update(['status' => $status]);
        session()->flash('success', 'Statut de la commande #' . str_pad($order->id, 5, '0', STR_PAD_LEFT) . ' mis à jour.');
    }

    /**
     * Sauvegarder les notes/commentaires de closing
     */
    public function saveNotes(int $orderId): void
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $assignedClientIds = $user->isClosingAgent()
            ? $user->assignedClients()->pluck('clients.id')
            : collect();

        $order = Order::when($user->isClosingAgent(), fn($q) => $q->whereIn('client_id', $assignedClientIds))
            ->findOrFail($orderId);

        $order->update(['notes' => $this->orderNotes[$orderId] ?? null]);
        session()->flash('success', 'Commentaire enregistré pour la commande #' . str_pad($order->id, 5, '0', STR_PAD_LEFT) . '.');
    }

    public function render()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        // Récupérer les IDs des clients assignés au closeur connecté
        // Si 0 client assigné → 0 commande affichée (restriction stricte)
        $assignedClientIds = $user->isClosingAgent()
            ? $user->assignedClients()->pluck('clients.id')
            : collect();

        $ordersQuery = Order::with(['client', 'items.product'])
            ->when($user->isClosingAgent(), fn($q) => $q->whereIn('client_id', $assignedClientIds))
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('customer_name', 'like', "%{$this->search}%")
                  ->orWhere('customer_phone', 'like', "%{$this->search}%")
                  ->orWhere('id', 'like', "%{$this->search}%");
            }))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->latest();

        $orders = $ordersQuery->paginate(20);

        // Pré-charger les notes
        foreach ($orders as $order) {
            if (!isset($this->orderNotes[$order->id])) {
                $this->orderNotes[$order->id] = $order->notes;
            }
        }

        $statuses = [
            Order::STATUS_NEW,
            Order::STATUS_CLOSING,
            Order::STATUS_CONFIRMED,
            Order::STATUS_CANCELLED,
            Order::STATUS_REFUSED,
            Order::STATUS_PENDING,
        ];

        return view('livewire.closing.closing-agent-delivery', compact('orders', 'statuses'));
    }
}
