<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class GenericSystemNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly string $title,
        public readonly string $message,
        public readonly string $type = 'info',
        public readonly array  $data = []
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return array_merge([
            'title'         => $this->title,
            'message'       => $this->message,
            'type'          => $this->type,
            'order_ref'     => $this->data['order_ref'] ?? $this->title,
            'customer_name' => $this->data['customer_name'] ?? $this->message,
            'new_status'    => $this->data['new_status'] ?? $this->title,
            'icon'          => $this->data['icon'] ?? 'ti-bell',
            'color'         => $this->data['color'] ?? 'indigo',
        ], $this->data);
    }
}
