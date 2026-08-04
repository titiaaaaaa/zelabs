<?php

namespace App\Livewire;

use App\Models\CommunityMessage;
use App\Models\Order;
use App\Models\Stock;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Chatbot & Communauté Client')]
class CommunityChat extends Component
{
    public string $message = '';
    public bool $shareMetrics = false;

    protected $rules = [
        'message' => 'required|string|max:1000',
    ];

    public function sendMessage(): void
    {
        $this->validate();

        $user = auth()->user();
        $metrics = null;

        if ($this->shareMetrics && $user->client_id) {
            $totalOrders = Order::where('client_id', $user->client_id)->count();
            $deliveredOrders = Order::where('client_id', $user->client_id)->where('status', Order::STATUS_DELIVERED)->count();
            $totalStock = Stock::whereHas('product', function ($q) use ($user) {
                $q->where('client_id', $user->client_id);
            })->sum('quantity');

            $metrics = [
                'total_orders'     => $totalOrders,
                'delivered_orders' => $deliveredOrders,
                'total_stock'      => $totalStock,
            ];
        }

        CommunityMessage::create([
            'user_id'        => $user->id,
            'client_id'      => $user->client_id,
            'message'        => trim($this->message),
            'shared_metrics' => $metrics,
        ]);

        $this->reset(['message', 'shareMetrics']);
    }

    public function render()
    {
        $messages = CommunityMessage::with(['user', 'client'])
            ->latest()
            ->take(50)
            ->get()
            ->reverse();

        return view('livewire.community-chat', [
            'messages' => $messages,
        ]);
    }
}
