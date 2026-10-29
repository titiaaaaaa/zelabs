<?php

namespace App\Livewire\Deliveries;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\Stock;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Mon Espace Livreur')]
class MobileDeliveryAgent extends Component
{
    public string $activeTab = 'pending'; // 'pending', 'delivered', 'failed', 'all'
    public string $search = '';
    
    public bool $showFailedModal = false;
    public ?int $selectedDeliveryId = null;
    public string $failedReason = '';
    public string $customReason = '';

    public function selectTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function markDelivered(int $deliveryId): void
    {
        $delivery = Delivery::with(['order.items'])->findOrFail($deliveryId);
        $user = auth()->user();

        if (!$user->isAdmin() && $delivery->delivery_agent_id !== $user->id) {
            session()->flash('error', 'Vous n\'êtes pas autorisé à modifier cette livraison.');
            return;
        }

        $codAmount = $delivery->order?->total ?? 0;

        $delivery->update([
            'status'               => Delivery::STATUS_DELIVERED,
            'delivered_at'         => now(),
            'cod_amount_collected' => $codAmount,
        ]);

        if ($delivery->order) {
            $delivery->order->update(['status' => Order::STATUS_DELIVERED]);

            // Déduction de stock
            foreach ($delivery->order->items as $item) {
                $stock = Stock::where('product_id', $item->product_id)->first();
                if ($stock && $stock->quantity >= $item->quantity) {
                    $stock->removeQuantity($item->quantity);
                }
            }
        }

        session()->flash('success', 'Livraison validée et encaissement enregistré !');
    }

    public function openFailedModal(int $deliveryId): void
    {
        $this->selectedDeliveryId = $deliveryId;
        $this->failedReason = 'Client absent';
        $this->customReason = '';
        $this->showFailedModal = true;
    }

    public function confirmFailedDelivery(): void
    {
        if (!$this->selectedDeliveryId) return;

        $delivery = Delivery::with('order')->findOrFail($this->selectedDeliveryId);
        $reason = $this->failedReason === 'Autre' ? $this->customReason : $this->failedReason;

        $delivery->update([
            'status'        => Delivery::STATUS_FAILED,
            'failed_reason' => $reason,
        ]);

        if ($delivery->order) {
            $delivery->order->update(['status' => Order::STATUS_FAILED_DELIVERY]);
        }

        session()->flash('success', 'Statut mis à jour : Échec de livraison.');
        $this->showFailedModal = false;
        $this->reset('selectedDeliveryId', 'failedReason', 'customReason');
    }

    public function render()
    {
        $user = auth()->user();

        $query = Delivery::with(['order.client', 'order.items.product'])
            ->when(!$user->isAdmin(), fn($q) => $q->where('delivery_agent_id', $user->id))
            ->when($this->search, fn($q) => $q->whereHas('order', fn($o) => 
                $o->where('customer_name', 'like', "%{$this->search}%")
                  ->orWhere('customer_phone', 'like', "%{$this->search}%")
                  ->orWhere('customer_address', 'like', "%{$this->search}%")
            ));

        if ($this->activeTab === 'pending') {
            $query->whereIn('status', [Delivery::STATUS_PENDING, Delivery::STATUS_IN_PROGRESS]);
        } elseif ($this->activeTab === 'delivered') {
            $query->where('status', Delivery::STATUS_DELIVERED);
        } elseif ($this->activeTab === 'failed') {
            $query->whereIn('status', [Delivery::STATUS_FAILED, Delivery::STATUS_RETURNED]);
        }

        $deliveries = $query->latest()->get();

        $baseQuery = Delivery::when(!$user->isAdmin(), fn($q) => $q->where('delivery_agent_id', $user->id));

        $stats = [
            'pending_count'   => (clone $baseQuery)->whereIn('status', [Delivery::STATUS_PENDING, Delivery::STATUS_IN_PROGRESS])->count(),
            'delivered_count' => (clone $baseQuery)->where('status', Delivery::STATUS_DELIVERED)->whereDate('delivered_at', today())->count(),
            'total_collected' => (clone $baseQuery)->where('status', Delivery::STATUS_DELIVERED)->whereDate('delivered_at', today())->sum('cod_amount_collected'),
        ];

        return view('livewire.deliveries.mobile-delivery-agent', compact('deliveries', 'stats'));
    }
}
