<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class NotificationBell extends Component
{
    public bool $open = false;

    public function toggle(): void
    {
        $this->open = !$this->open;
    }

    public function markAllRead(): void
    {
        auth()->user()->unreadNotifications->markAsRead();
        $this->open = false;
    }

    public function markRead(string $id): void
    {
        auth()->user()->notifications()->where('id', $id)->update(['read_at' => now()]);
    }

    public function deleteNotification(string $id): void
    {
        auth()->user()->notifications()->where('id', $id)->delete();
    }

    #[On('order-status-updated')]
    public function refresh(): void
    {
        // Re-render déclenché par l'event
    }

    public function render()
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->take(15)
            ->get();

        $unreadCount = auth()->user()->unreadNotifications()->count();

        return view('livewire.notification-bell', compact('notifications', 'unreadCount'));
    }
}
