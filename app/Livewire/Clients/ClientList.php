<?php

namespace App\Livewire\Clients;

use App\Models\Client;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Clients')]

class ClientList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';
    public bool $showModal = false;
    public bool $showDetailModal = false;
    public ?int $selectedClientId = null;

    public array $form = [
        'name'               => '',
        'email'              => '',
        'phone'              => '',
        'address'            => '',
        'status'             => Client::STATUS_ACTIVE,
        'shopify_shop_url'   => '',
        'shopify_access_token' => '',
    ];

    protected array $rules = [
        'form.name'    => 'required|string|max:255',
        'form.email'   => 'nullable|email|max:255',
        'form.phone'   => 'nullable|string|max:50',
        'form.address' => 'nullable|string',
        'form.status'  => 'required|in:active,inactive',
        'form.shopify_shop_url'     => 'nullable|url|max:255',
        'form.shopify_access_token' => 'nullable|string|max:255',
    ];

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingStatusFilter(): void { $this->resetPage(); }

    public function openCreateModal(): void
    {
        $this->reset('form', 'selectedClientId');
        $this->form['status'] = Client::STATUS_ACTIVE;
        $this->showModal = true;
    }

    public function editClient(int $id): void
    {
        $client = Client::findOrFail($id);
        $this->form = $client->only(['name', 'email', 'phone', 'address', 'status', 'shopify_shop_url']);
        $this->form['shopify_access_token'] = '';
        $this->selectedClientId = $id;
        $this->showModal = true;
    }

    public function viewClient(int $id): void
    {
        $this->selectedClientId = $id;
        $this->showDetailModal = true;
    }

    public function saveClient(): void
    {
        $this->validate();

        $data = $this->form;
        // Ne pas écraser le token si on le laisse vide lors d'une édition
        if ($this->selectedClientId && empty($data['shopify_access_token'])) {
            unset($data['shopify_access_token']);
        }

        if ($this->selectedClientId) {
            Client::findOrFail($this->selectedClientId)->update($data);
            session()->flash('success', 'Client mis à jour.');
        } else {
            Client::create($data);
            session()->flash('success', 'Client créé.');
        }

        $this->showModal = false;
        $this->reset('form', 'selectedClientId');
    }

    public function toggleStatus(int $id): void
    {
        $client = Client::findOrFail($id);
        $client->update([
            'status' => $client->status === Client::STATUS_ACTIVE
                ? Client::STATUS_INACTIVE
                : Client::STATUS_ACTIVE,
        ]);
    }

    public function deleteClient(int $id): void
    {
        Client::findOrFail($id)->delete();
        session()->flash('success', 'Client supprimé.');
    }

    public function render()
    {
        $clients = Client::withCount(['orders', 'products'])
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%")
                  ->orWhere('phone', 'like', "%{$this->search}%");
            }))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(12);

        $stats = [
            'total'    => Client::count(),
            'active'   => Client::active()->count(),
            'shopify'  => Client::withShopify()->count(),
            'inactive' => Client::where('status', Client::STATUS_INACTIVE)->count(),
        ];

        $selectedClient = $this->selectedClientId
            ? Client::withCount(['orders', 'products'])->with(['orders' => fn($q) => $q->latest()->take(5)])->find($this->selectedClientId)
            : null;

        return view('livewire.clients.client-list', compact('clients', 'stats', 'selectedClient'));
    }
}
