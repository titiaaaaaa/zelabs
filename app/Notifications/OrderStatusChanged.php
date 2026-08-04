<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderStatusChanged extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Order  $order,
        public readonly string $oldStatus,
        public readonly string $newStatus,
        public readonly string $changedBy = ''
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'order_id'       => $this->order->id,
            'order_ref'      => '#' . str_pad($this->order->id, 5, '0', STR_PAD_LEFT),
            'customer_name'  => $this->order->customer_name,
            'old_status'     => $this->oldStatus,
            'new_status'     => $this->newStatus,
            'changed_by'     => $this->changedBy,
            'icon'           => $this->getIcon(),
            'color'          => $this->getColor(),
        ];
    }

    private function getIcon(): string
    {
        return match(true) {
            $this->newStatus === 'Livrée'         => 'ti-circle-check',
            str_contains($this->newStatus, 'Refus') || str_contains($this->newStatus, 'Annul') => 'ti-circle-x',
            str_contains($this->newStatus, 'Expéd') => 'ti-truck-delivery',
            str_contains($this->newStatus, 'Retour') => 'ti-arrow-back-up',
            str_contains($this->newStatus, 'closing') => 'ti-phone',
            default => 'ti-refresh',
        };
    }

    private function getColor(): string
    {
        return match(true) {
            $this->newStatus === 'Livrée' => 'emerald',
            in_array($this->newStatus, ['Refusée', 'Annulée', 'Échec de livraison']) => 'red',
            in_array($this->newStatus, ['Retournée', 'Détournée']) => 'orange',
            in_array($this->newStatus, ['Nouvelle', 'En attente']) => 'amber',
            default => 'blue',
        };
    }
}
