<?php

namespace App\Livewire;

use App\Models\CommunityMessage;
use App\Models\Order;
use App\Models\Stock;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app')]
#[Title('Messagerie & Communauté')]
class CommunityChat extends Component
{
    use WithFileUploads;

    public string $message = '';
    public bool $shareMetrics = false;
    public $attachment = null;
    public ?int $selectedRecipientId = null; // null = Salon Général, int = Discussion privée 1-on-1
    public string $searchContact = '';

    protected $rules = [
        'message'    => 'nullable|string|max:1000',
        'attachment' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,txt',
    ];

    public function selectRecipient(?int $userId): void
    {
        $this->selectedRecipientId = $userId;
        $this->reset(['message', 'attachment', 'shareMetrics']);
    }

    public function sendMessage(): void
    {
        $this->validate();

        if (empty(trim($this->message)) && !$this->attachment) {
            $this->addError('message', 'Veuillez saisir un message ou joindre un fichier.');
            return;
        }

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

        $attachmentPath = null;
        $attachmentName = null;
        $attachmentType = null;

        if ($this->attachment) {
            $attachmentName = $this->attachment->getClientOriginalName();
            $extension = strtolower($this->attachment->getClientOriginalExtension());
            
            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $attachmentType = 'image';
            } elseif (in_array($extension, ['pdf'])) {
                $attachmentType = 'pdf';
            } else {
                $attachmentType = 'document';
            }
            
            $attachmentPath = $this->attachment->store('community-attachments', 'public');
        }

        CommunityMessage::create([
            'user_id'         => $user->id,
            'recipient_id'    => $this->selectedRecipientId,
            'client_id'       => $user->client_id,
            'message'         => trim($this->message) ?: null,
            'shared_metrics'  => $metrics,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'attachment_type' => $attachmentType,
        ]);

        $this->reset(['message', 'shareMetrics', 'attachment']);
    }

    public function render()
    {
        $myId = auth()->id();

        // Récupérer uniquement les administrateurs et les utilisateurs clients
        $contactsQuery = User::with('client')
            ->where('id', '!=', $myId)
            ->where(function ($q) {
                $q->where('role', User::ROLE_ADMIN)
                  ->orWhere('role', User::ROLE_CLIENT)
                  ->orWhereNotNull('client_id');
            })
            ->when($this->searchContact, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('name', 'like', "%{$this->searchContact}%")
                        ->orWhere('email', 'like', "%{$this->searchContact}%")
                        ->orWhereHas('client', fn($c) => $c->where('name', 'like', "%{$this->searchContact}%"));
                });
            })
            ->orderBy('name');

        $contacts = $contactsQuery->get()->map(function ($contact) use ($myId) {
            // Dernier message échangé entre moi et ce contact
            $lastMsg = CommunityMessage::where(function ($q) use ($myId, $contact) {
                $q->where('user_id', $myId)->where('recipient_id', $contact->id);
            })->orWhere(function ($q) use ($myId, $contact) {
                $q->where('user_id', $contact->id)->where('recipient_id', $myId);
            })->latest()->first();

            $contact->last_message = $lastMsg;
            return $contact;
        });

        // Contact actuellement sélectionné
        $selectedContact = $this->selectedRecipientId ? User::with('client')->find($this->selectedRecipientId) : null;

        // Récupérer les messages du fil actif
        if ($this->selectedRecipientId) {
            // Discussion privée 1-on-1 entre moi et $selectedRecipientId
            $messages = CommunityMessage::with(['user', 'recipient', 'client'])
                ->where(function ($q) use ($myId) {
                    $q->where('user_id', $myId)->where('recipient_id', $this->selectedRecipientId);
                })
                ->orWhere(function ($q) use ($myId) {
                    $q->where('user_id', $this->selectedRecipientId)->where('recipient_id', $myId);
                })
                ->latest()
                ->take(50)
                ->get()
                ->reverse();
        } else {
            // Salon Général (messages publics sans recipient_id)
            $messages = CommunityMessage::with(['user', 'client'])
                ->whereNull('recipient_id')
                ->latest()
                ->take(50)
                ->get()
                ->reverse();
        }

        return view('livewire.community-chat', [
            'messages'        => $messages,
            'contacts'        => $contacts,
            'selectedContact' => $selectedContact,
        ]);
    }
}
