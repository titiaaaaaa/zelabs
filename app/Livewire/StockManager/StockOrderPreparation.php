<?php

namespace App\Livewire\StockManager;

use App\Notifications\GenericSystemNotification;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Gestionnaire de Stock - Préparation Commandes')]
class StockOrderPreparation extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch(): void { $this->resetPage(); }

    /**
     * Mark assigned order as prepared by Stock Manager
     */
    public function markAsPrepared(int $orderId): void
    {
        $order = Order::with(['items.product.stock', 'deliveryAgent'])->findOrFail($orderId);

        if ($order->status === Order::STATUS_PREPARED) {
            session()->flash('info', 'La commande est déjà marquée comme préparée.');
            return;
        }

        DB::transaction(function () use ($order) {
            // Décrémenter le stock pour chaque article si ce n'est pas déjà fait
            foreach ($order->items as $item) {
                if ($item->product && $item->product->stock) {
                    $item->product->stock->removeQuantity($item->quantity);
                }
            }

            // Mettre à jour le statut de la commande à 'Préparée'
            $order->update([
                'status' => Order::STATUS_PREPARED,
            ]);

            // Envoyer une notification à tous les utilisateurs du rôle Accueil
            $accueilUsers = User::withRole(User::ROLE_ACCUEIL)->get();
            $driverName = $order->deliveryAgent->name ?? 'le livreur';

            foreach ($accueilUsers as $accUser) {
                $accUser->notify(new GenericSystemNotification(
                    'Commande Préparée',
                    "La commande #".str_pad($order->id, 5, '0', STR_PAD_LEFT)." ({$order->customer_name}) a été préparée. Prête pour {$driverName}.",
                    'order_prepared',
                    [
                        'order_id'      => $order->id,
                        'order_ref'     => '#'.str_pad($order->id, 5, '0', STR_PAD_LEFT),
                        'customer_name' => $order->customer_name,
                        'new_status'    => 'Préparée',
                        'icon'          => 'ti-package-export',
                        'color'         => 'emerald',
                    ]
                ));
            }
        });

        session()->flash('success', "Commande #{$order->id} marquée comme PRÉPARÉE ! L'accueil a été notifié.");
    }

    public function render()
    {
        // Commandes avec livreur affecté en attente de préparation (statut Confirmée)
        $pendingPreparation = Order::whereNotNull('assigned_delivery_id')
            ->where('status', Order::STATUS_CONFIRMED)
            ->with(['client', 'items.product', 'deliveryAgent'])
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('customer_name', 'like', "%{$this->search}%")
                  ->orWhere('id', 'like', "%{$this->search}%");
            }))
            ->latest()
            ->paginate(15, ['*'], 'prepPage');

        // Commandes déjà préparées
        $preparedOrders = Order::where('status', Order::STATUS_PREPARED)
            ->with(['client', 'items.product', 'deliveryAgent'])
            ->latest()
            ->paginate(15, ['*'], 'donePage');

        return view('livewire.stock-manager.stock-order-preparation', compact(
            'pendingPreparation', 'preparedOrders'
        ));
    }
}
