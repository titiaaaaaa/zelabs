<?php

namespace App\Livewire\Orders;

use App\Models\Client;
use App\Models\Order;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Commandes')]

class OrderList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';
    public string $clientFilter = '';
    public bool $showModal = false;
    public bool $showDetailModal = false;
    public bool $showAssignModal = false;
    public ?int $selectedOrderId = null;
    public ?int $selectedDeliveryId = null;
    public array $assignForm = [
        'delivery_agent_id' => '',
        'shipping_fee' => '',
    ];
    
    // Notes éditables par commande (pour les closeurs)
    public array $orderNotes = [];

    // Formulaire création/édition
    public array $form = [
        'client_id'        => '',
        'customer_name'    => '',
        'customer_phone'   => '',
        'customer_address' => '',
        'customer_city'    => '',
        'customer_country' => '',
        'notes'            => '',
        'status'           => 'Nouvelle',
    ];

    protected array $rules = [
        'form.client_id'        => 'required|exists:clients,id',
        'form.customer_name'    => 'required|string|max:255',
        'form.customer_phone'   => 'required|string|max:50',
        'form.customer_address' => 'required|string',
        'form.customer_city'    => 'required|string|max:100',
        'form.customer_country' => 'required|string|max:100',
        'form.status'           => 'required|string',
        'form.notes'            => 'nullable|string',
        'assignForm.delivery_agent_id' => 'required|exists:users,id',
        'assignForm.shipping_fee'      => 'nullable|numeric|min:0',
    ];

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingStatusFilter(): void { $this->resetPage(); }
    public function updatingClientFilter(): void { $this->resetPage(); }

    public function openCreateModal(): void
    {
        $this->reset('form');
        $this->form['status'] = Order::STATUS_NEW;
        $this->showModal = true;
    }

    public function viewOrder(int $id): void
    {
        $this->selectedOrderId = $id;
        $this->showDetailModal = true;
    }

    public function editOrder(int $id): void
    {
        $order = Order::findOrFail($id);
        $this->form = $order->only([
            'client_id', 'customer_name', 'customer_phone',
            'customer_address', 'customer_city', 'customer_country',
            'notes', 'status',
        ]);
        $this->selectedOrderId = $id;
        $this->showModal = true;
    }

    /**
     * Open the assignment modal for a confirmed or prepared order.
     * Réservé aux admins et à l'accueil uniquement
     */
    public function openAssignModal(int $orderId): void
    {
        $user = auth()->user();
        
        // Seuls admin et accueil peuvent affecter des livreurs
        if (!$user->isAdmin() && !$user->isAccueil()) {
            session()->flash('error', 'Seuls les administrateurs et l\'accueil peuvent affecter des livreurs.');
            return;
        }
        
        $order = Order::findOrFail($orderId);
        $this->selectedOrderId = $orderId;
        $this->assignForm = [
            'delivery_agent_id' => $order->deliveryAgent->id ?? '',
            'shipping_fee'      => $order->delivery ? $order->delivery->shipping_fee : '',
        ];
        $this->showAssignModal = true;
    }

    /**
     * Assign a delivery agent and create/update the delivery record.
     * Réservé aux admins et à l'accueil uniquement
     */
    public function assignDelivery(): void
    {
        $user = auth()->user();
        
        // Seuls admin et accueil peuvent affecter des livreurs
        if (!$user->isAdmin() && !$user->isAccueil()) {
            session()->flash('error', 'Seuls les administrateurs et l\'accueil peuvent affecter des livreurs.');
            return;
        }
        
        $this->validate();
        $order = Order::findOrFail($this->selectedOrderId);

        // Create or update delivery record
        $delivery = \App\Models\Delivery::updateOrCreate(
            ['order_id' => $order->id],
            [
                'delivery_agent_id' => $this->assignForm['delivery_agent_id'],
                'shipping_fee'      => $this->assignForm['shipping_fee'] ?: 0,
                'status'            => \App\Models\Delivery::STATUS_PENDING,
            ]
        );

        // Update order status to shipped
        $order->update(['status' => \App\Models\Order::STATUS_SHIPPED, 'assigned_delivery_id' => $this->assignForm['delivery_agent_id']]);

        session()->flash('success', 'Livraison assignée avec succès.');
        $this->showAssignModal = false;
        $this->reset('assignForm', 'selectedOrderId');
    }

    public function saveOrder(): void
    {
        $user = auth()->user();

        if ($user->isClient() || $user->isAccueil()) {
            session()->flash('error', 'Action non autorisée.');
            return;
        }

        $this->validate();

        $data = $this->form;

        if ($this->selectedOrderId) {
            Order::findOrFail($this->selectedOrderId)->update($data);
            session()->flash('success', 'Commande mise à jour.');
        } else {
            $client = Client::find($data['client_id'] ?? null);
            $data['assigned_closer_id'] = $client?->closingAgents()->first()?->id;
            Order::create($data);
            session()->flash('success', 'Commande créée.');
        }

        $this->showModal = false;
        $this->reset('form', 'selectedOrderId');
    }

    public function updateStatus(int $id, string $status): void
    {
        if (auth()->user()->isClient()) {
            session()->flash('error', 'Action non autorisée en tant que client.');
            return;
        }

        Order::findOrFail($id)->update(['status' => $status]);
        session()->flash('success', 'Statut mis à jour.');
    }

    public function deleteOrder(int $id): void
    {
        if (auth()->user()->isClient()) {
            session()->flash('error', 'Action non autorisée en tant que client.');
            return;
        }

        Order::findOrFail($id)->delete();
        session()->flash('success', 'Commande supprimée.');
    }

    public function getStatusColor(string $status): string
    {
        return match($status) {
            Order::STATUS_DELIVERED                 => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
            Order::STATUS_SHIPPED, Order::STATUS_IN_DELIVERY => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
            Order::STATUS_CONFIRMED, Order::STATUS_PREPARED  => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20',
            Order::STATUS_NEW, Order::STATUS_PENDING         => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
            Order::STATUS_CLOSING                   => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
            Order::STATUS_CANCELLED, Order::STATUS_REFUSED, Order::STATUS_FAILED_DELIVERY => 'bg-red-500/10 text-red-400 border-red-500/20',
            default                                 => 'bg-slate-500/10 text-slate-400 border-slate-500/20',
        };
    }

    public function canEditNotes(): bool
    {
        return auth()->user()->isClosingAgent();
    }

    public function canEdit(): bool
    {
        $user = auth()->user();

        return $user->isAdmin() || $user->isClosingAgent() || $user->isStockManager();
    }
    
    /**
     * Sauvegarder les notes d'une commande spécifique (pour les closeurs)
     */
    public function saveNotes(int $orderId): void
    {
        if (!$this->canEditNotes()) {
            session()->flash('error', 'Seuls les closeurs peuvent modifier les commentaires.');
            return;
        }

        $order = Order::findOrFail($orderId);
        $order->update(['notes' => $this->orderNotes[$orderId] ?? null]);
        
        session()->flash('success', 'Commentaire enregistré.');
    }

    public function render()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $assignedClientIds = $user->isClosingAgent()
            ? $user->assignedClients()->pluck('clients.id')
            : collect();

        $ordersQuery = Order::with(['client', 'items.product'])
            ->when($user->isClient(), fn($q) => $q->where('client_id', $user->client_id))
            ->when($user->isClosingAgent(), fn($q) => $q->whereIn('client_id', $assignedClientIds))
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('customer_name', 'like', "%{$this->search}%")
                  ->orWhere('customer_phone', 'like', "%{$this->search}%")
                  ->orWhere('id', 'like', "%{$this->search}%");
            }))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->when(!$user->isClient() && $this->clientFilter, fn($q) => $q->where('client_id', $this->clientFilter))
            ->latest();

        $orders = (clone $ordersQuery)->paginate(15);
        
        // Pré-charger les notes existantes pour les closeurs
        if ($this->canEditNotes()) {
            foreach ($orders as $order) {
                if (!isset($this->orderNotes[$order->id])) {
                    $this->orderNotes[$order->id] = $order->notes;
                }
            }
        }

        $baseQuery = Order::query()
            ->when($user->isClient(), fn($q) => $q->where('client_id', $user->client_id))
            ->when($user->isClosingAgent(), fn($q) => $q->whereIn('client_id', $assignedClientIds));

        $stats = [
            'total'    => (clone $baseQuery)->count(),
            'active'   => (clone $baseQuery)->inProgress()->count(),
            'delivered'=> (clone $baseQuery)->delivered()->count(),
            'new'      => (clone $baseQuery)->where('status', Order::STATUS_NEW)->count(),
        ];

        $clients  = Client::orderBy('name')
            ->when($user->isClosingAgent(), fn($q) => $q->whereIn('id', $assignedClientIds))
            ->get();
        $statuses = Order::ALL_STATUSES;
        $selectedOrder = $this->selectedOrderId ? Order::with(['client', 'items.product', 'delivery'])->find($this->selectedOrderId) : null;

        return view('livewire.orders.order-list', compact('orders', 'stats', 'clients', 'statuses', 'selectedOrder'));
    }
}
