<?php

namespace App\Livewire\Closing;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Gestion des Livraisons - Closing')]
class ClosingAgentDelivery extends Component
{
    use WithPagination;

    public string $search = '';
    public string $agentFilter = '';

    public bool $showAssignOrderModal = false;
    public ?int $selectedOrderId = null;

    public array $orderForm = [
        'delivery_agent_id' => '',
    ];

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingAgentFilter(): void { $this->resetPage(); }

    // --- LOGIQUE AFFECTATION COMMANDE --- //

    public function openOrderAssignModal(int $orderId): void
    {
        $this->selectedOrderId = $orderId;
        $this->orderForm = ['delivery_agent_id' => ''];
        $this->showAssignOrderModal = true;
    }

    public function assignOrderToAgent(): void
    {
        $this->validate([
            'orderForm.delivery_agent_id' => 'required|exists:users,id',
        ]);

        $order  = Order::with('items.product')->findOrFail($this->selectedOrderId);
        if (!in_array($order->status, [Order::STATUS_CONFIRMED, Order::STATUS_PREPARED])) {
            session()->flash('error', 'La commande doit être confirmée ou préparée avant d\'être assignée.');
            $this->showAssignOrderModal = false;
            return;
        }
        $agentId = $this->orderForm['delivery_agent_id'];

        DB::transaction(function () use ($order, $agentId) {
            $order->update([
                'assigned_delivery_id' => $agentId,
                'status'               => Order::STATUS_SHIPPED,
            ]);

            Delivery::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'delivery_agent_id' => $agentId,
                    'status'            => Delivery::STATUS_PENDING,
                ]
            );
        });

        session()->flash('success', 'Commande assignée au livreur avec succès.');
        $this->showAssignOrderModal = false;
        $this->reset('orderForm', 'selectedOrderId');
    }

    public function render()
    {
        $deliveryAgents = User::withRole(User::ROLE_DELIVERY_AGENT)->active()->get();

        // Commandes sans livreur assigné (uniquement les confirmées ou préparées)
        $pendingOrders = Order::whereNull('assigned_delivery_id')
            ->whereIn('status', [
                Order::STATUS_CONFIRMED,
                Order::STATUS_PREPARED,
            ])
            ->with(['client', 'items.product'])
            ->latest()
            ->paginate(30, ['*'], 'page1');

        // Commandes déjà assignées à un livreur
        $assignedOrders = Order::whereNotNull('assigned_delivery_id')
            ->whereIn('status', [
                Order::STATUS_SHIPPED,
                Order::STATUS_IN_DELIVERY,
                Order::STATUS_DELIVERED,
            ])
            ->with(['client', 'items.product', 'deliveryAgent'])
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('customer_name', 'like', "%{$this->search}%")
                  ->orWhere('customer_phone', 'like', "%{$this->search}%");
            }))
            ->when($this->agentFilter, fn($q) => $q->where('assigned_delivery_id', $this->agentFilter))
            ->latest()
            ->paginate(20);

        $selectedOrder = $this->selectedOrderId
            ? Order::with(['client', 'items.product'])->find($this->selectedOrderId)
            : null;

        return view('livewire.closing.closing-agent-delivery', compact(
            'pendingOrders', 'assignedOrders', 'deliveryAgents', 'selectedOrder'
        ));
    }
}
