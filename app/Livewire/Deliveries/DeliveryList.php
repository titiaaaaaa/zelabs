<?php

namespace App\Livewire\Deliveries;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Livraisons')]
class DeliveryList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';
    public string $agentFilter = '';
    public bool $showAssignModal = false;
    public bool $showDetailModal = false;
    public ?int $selectedDeliveryId = null;
    public ?int $selectedOrderId = null;

    // Formulaire affectation
    public array $assignForm = [
        'delivery_agent_id' => '',
        'shipping_fee'      => '',
    ];

    // Formulaire mise à jour statut
    public array $updateForm = [
        'status'               => '',
        'cod_amount_collected' => '',
        'failed_reason'        => '',
    ];

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingStatusFilter(): void { $this->resetPage(); }
    public function updatingAgentFilter(): void { $this->resetPage(); }

    // Ouvrir modal affectation livreur sur une commande confirmée
    // Réservé aux admins et à l'accueil uniquement
    public function openAssignModal(int $orderId): void
    {
        $user = auth()->user();
        
        // Seuls admin et accueil peuvent affecter des livreurs
        if (!$user->isAdmin() && !$user->isAccueil()) {
            session()->flash('error', 'Seuls les administrateurs et l\'accueil peuvent affecter des livreurs.');
            return;
        }
        
        $this->selectedOrderId = $orderId;
        $order = Order::with('delivery')->findOrFail($orderId);
        $this->assignForm = [
            'delivery_agent_id' => $order->delivery?->delivery_agent_id ?? '',
            'shipping_fee'      => $order->delivery?->shipping_fee ?? '',
        ];
        $this->showAssignModal = true;
    }

    public function assignDelivery(): void
    {
        $user = auth()->user();
        
        // Seuls admin et accueil peuvent affecter des livreurs
        if (!$user->isAdmin() && !$user->isAccueil()) {
            session()->flash('error', 'Seuls les administrateurs et l\'accueil peuvent affecter des livreurs.');
            return;
        }
        
        $this->validate([
            'assignForm.delivery_agent_id' => 'required|exists:users,id',
            'assignForm.shipping_fee'      => 'nullable|numeric|min:0',
        ]);

        $order = Order::findOrFail($this->selectedOrderId);

        // Créer ou mettre à jour la livraison
        $delivery = Delivery::updateOrCreate(
            ['order_id' => $order->id],
            [
                'delivery_agent_id' => $this->assignForm['delivery_agent_id'],
                'shipping_fee'      => $this->assignForm['shipping_fee'] ?: 0,
                'status'            => Delivery::STATUS_PENDING,
            ]
        );

        // Mettre à jour le statut de la commande
        $order->update([
            'status'                => Order::STATUS_SHIPPED,
            'assigned_delivery_id'  => $this->assignForm['delivery_agent_id'],
        ]);

        session()->flash('success', 'Livraison assignée avec succès.');
        $this->showAssignModal = false;
        $this->reset('assignForm', 'selectedOrderId');
    }

    public function openDetail(int $deliveryId): void
    {
        $this->selectedDeliveryId = $deliveryId;
        $delivery = Delivery::findOrFail($deliveryId);
        $this->updateForm = [
            'status'               => $delivery->status,
            'cod_amount_collected' => $delivery->cod_amount_collected,
            'failed_reason'        => $delivery->failed_reason ?? '',
        ];
        $this->showDetailModal = true;
    }

    public function updateDeliveryStatus(): void
    {
        $this->validate([
            'updateForm.status'               => 'required|string',
            'updateForm.cod_amount_collected' => 'nullable|numeric|min:0',
            'updateForm.failed_reason'        => 'nullable|string',
        ]);

        $delivery = Delivery::with('order')->findOrFail($this->selectedDeliveryId);

        $updateData = [
            'status'               => $this->updateForm['status'],
            'cod_amount_collected' => $this->updateForm['cod_amount_collected'] ?: 0,
            'failed_reason'        => $this->updateForm['failed_reason'] ?: null,
        ];

        if ($this->updateForm['status'] === Delivery::STATUS_DELIVERED) {
            $updateData['delivered_at'] = now();
            $delivery->order->update(['status' => Order::STATUS_DELIVERED]);

            // Soustraire du stock principal du produit
            foreach ($delivery->order->items as $item) {
                $stock = \App\Models\Stock::where('product_id', $item->product_id)->first();
                if ($stock && $stock->quantity >= $item->quantity) {
                    $stock->removeQuantity($item->quantity);
                }
            }
        } elseif ($this->updateForm['status'] === Delivery::STATUS_RETURNED) {
            $updateData['returned_at'] = now();
            $delivery->order->update(['status' => Order::STATUS_RETURNED]);
        } elseif ($this->updateForm['status'] === Delivery::STATUS_FAILED) {
            $delivery->order->update(['status' => Order::STATUS_FAILED_DELIVERY]);
        } elseif ($this->updateForm['status'] === Delivery::STATUS_IN_PROGRESS) {
            $delivery->order->update(['status' => Order::STATUS_IN_DELIVERY]);
        }

        $delivery->update($updateData);

        session()->flash('success', 'Statut de livraison mis à jour.');
        $this->showDetailModal = false;
        $this->reset('updateForm', 'selectedDeliveryId');
    }

    public function markOrderDelivered(int $orderId): void
    {
        $order = Order::with(['items.product', 'delivery'])->findOrFail($orderId);
        
        // Vérifier que la commande est affectée à l'utilisateur connecté
        if ($order->assigned_delivery_id !== auth()->id()) {
            session()->flash('error', 'Vous ne pouvez marquer que vos propres commandes.');
            return;
        }

        // Mettre à jour le statut de la commande
        $order->update(['status' => Order::STATUS_DELIVERED]);

        // Mettre à jour la livraison associée
        if ($order->delivery) {
            $order->delivery->update([
                'status'       => Delivery::STATUS_DELIVERED,
                'delivered_at' => now(),
            ]);
        }

        // Soustraire du stock principal
        foreach ($order->items as $item) {
            $stock = \App\Models\Stock::where('product_id', $item->product_id)->first();
            if ($stock && $stock->quantity >= $item->quantity) {
                $stock->removeQuantity($item->quantity);
            }
        }

        session()->flash('success', 'Commande marquée comme livrée et stock mis à jour.');
    }

    public function getStatusColor(string $status): string
    {
        return match($status) {
            Delivery::STATUS_DELIVERED   => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
            Delivery::STATUS_IN_PROGRESS => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
            Delivery::STATUS_PENDING     => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
            Delivery::STATUS_RETURNED    => 'bg-orange-500/10 text-orange-400 border-orange-500/20',
            Delivery::STATUS_FAILED      => 'bg-red-500/10 text-red-400 border-red-500/20',
            default                      => 'bg-slate-500/10 text-slate-400 border-slate-500/20',
        };
    }

    public function render()
    {
        $user = auth()->user();
        $isAdminOrClosingAgent = $user->isAdmin() || $user->isAccueil();

        $pendingAssignment = null;
        $assignedOrders = null;

        // Toutes les livraisons (admin, accueil, closing)
        $pendingAssignment = Order::whereIn('status', [Order::STATUS_CONFIRMED, Order::STATUS_PREPARED])
            ->with('client')
            ->whereDoesntHave('delivery', fn($q) => $q->whereIn('status', [
                Delivery::STATUS_PENDING, Delivery::STATUS_IN_PROGRESS, Delivery::STATUS_DELIVERED
            ]))
            ->latest()
            ->get();

        // Toutes les livraisons
        $deliveries = Delivery::with(['order.client', 'agent'])
            ->when($this->search, fn($q) => $q->whereHas('order', function ($q) {
                $q->where('customer_name', 'like', "%{$this->search}%")
                  ->orWhere('customer_phone', 'like', "%{$this->search}%");
            }))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->when($this->agentFilter, fn($q) => $q->where('delivery_agent_id', $this->agentFilter))
            ->latest()
            ->paginate(15);

        $stats = [
            'pending'     => Delivery::pending()->count(),
            'in_progress' => Delivery::where('status', Delivery::STATUS_IN_PROGRESS)->count(),
            'delivered'   => Delivery::successful()->count(),
            'failed'      => Delivery::failed()->count(),
        ];

        $agents   = User::withRole(User::ROLE_DELIVERY_AGENT)->active()->get();
        $statuses = [
            Delivery::STATUS_PENDING,
            Delivery::STATUS_IN_PROGRESS,
            Delivery::STATUS_DELIVERED,
            Delivery::STATUS_RETURNED,
            Delivery::STATUS_FAILED,
        ];

        $selectedDelivery = $this->selectedDeliveryId
            ? Delivery::with(['order.client', 'order.items.product', 'agent'])->find($this->selectedDeliveryId)
            : null;

        $selectedOrder = $this->selectedOrderId
            ? Order::with(['client', 'items.product'])->find($this->selectedOrderId)
            : null;

        return view('livewire.deliveries.delivery-list', compact(
            'deliveries', 'stats', 'agents', 'statuses',
            'pendingAssignment', 'selectedDelivery', 'selectedOrder',
            'isAdminOrClosingAgent', 'assignedOrders'
        ));
    }
}
