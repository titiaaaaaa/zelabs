<?php

namespace App\Livewire\Accueil;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Accueil - Affectation & Remise de colis')]
class AccueilDelivery extends Component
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

        $order = Order::findOrFail($this->selectedOrderId);
        $agentId = $this->orderForm['delivery_agent_id'];

        DB::transaction(function () use ($order, $agentId) {
            $order->update([
                'assigned_delivery_id' => $agentId,
            ]);

            Delivery::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'delivery_agent_id' => $agentId,
                    'status'            => Delivery::STATUS_PENDING,
                ]
            );
        });

        session()->flash('success', 'Livreur affecté à la commande #' . $order->id . ' avec succès. En attente de préparation par le stock.');
        $this->showAssignOrderModal = false;
        $this->reset('orderForm', 'selectedOrderId');
    }

    /**
     * Handover prepared order to driver
     */
    public function handoverToDriver(int $orderId): void
    {
        $order = Order::findOrFail($orderId);
        $order->update([
            'status' => Order::STATUS_SHIPPED,
        ]);

        if ($order->delivery) {
            $order->delivery->update(['status' => Delivery::STATUS_IN_TRANSIT]);
        }

        session()->flash('success', 'Commande #' . $order->id . ' remise au livreur. Statut mis à jour à Expédiée.');
    }

    public function render()
    {
        $deliveryAgents = User::withRole(User::ROLE_DELIVERY_AGENT)->active()->get();

        // 1. Commandes confirmées SANS livreur affecté (à affecter par Accueil)
        $confirmedOrders = Order::whereNull('assigned_delivery_id')
            ->where('status', Order::STATUS_CONFIRMED)
            ->with(['client', 'items.product'])
            ->latest()
            ->paginate(15, ['*'], 'confirmedPage');

        // 2. Commandes PRÉPARÉES par le Stock Manager (prêtes pour la remise physique au livreur)
        $preparedOrders = Order::whereNotNull('assigned_delivery_id')
            ->where('status', Order::STATUS_PREPARED)
            ->with(['client', 'items.product', 'deliveryAgent'])
            ->latest()
            ->paginate(15, ['*'], 'preparedPage');

        // 3. Commandes déjà expédiées / en livraison
        $inDeliveryOrders = Order::whereNotNull('assigned_delivery_id')
            ->whereIn('status', [Order::STATUS_SHIPPED, Order::STATUS_IN_DELIVERY, Order::STATUS_DELIVERED])
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('customer_name', 'like', "%{$this->search}%")
                  ->orWhere('customer_phone', 'like', "%{$this->search}%");
            }))
            ->when($this->agentFilter, fn($q) => $q->where('assigned_delivery_id', $this->agentFilter))
            ->with(['client', 'items.product', 'deliveryAgent'])
            ->latest()
            ->paginate(15, ['*'], 'shippedPage');

        $selectedOrder = $this->selectedOrderId
            ? Order::with(['client', 'items.product'])->find($this->selectedOrderId)
            : null;

        return view('livewire.accueil.accueil-delivery', compact(
            'confirmedOrders', 'preparedOrders', 'inDeliveryOrders', 'deliveryAgents', 'selectedOrder'
        ));
    }
}
