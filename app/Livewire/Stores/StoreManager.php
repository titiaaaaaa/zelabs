<?php

namespace App\Livewire\Stores;

use App\Models\Client;
use App\Models\Product;
use App\Models\Store;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Gestion des Boutiques (Stores)')]
class StoreManager extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showModal = false;
    public bool $showProductsModal = false;

    public ?int $selectedStoreId = null;

    public array $form = [
        'name' => '',
        'client_id' => '',
        'shopify_shop_url' => '',
        'shopify_access_token' => '',
        'google_sheet_url' => '',
    ];

    public array $selectedProducts = [];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->resetValidation();
        $this->reset('form', 'selectedStoreId');
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $this->resetValidation();
        $store = Store::findOrFail($id);
        $this->selectedStoreId = $store->id;
        $this->form = [
            'name' => $store->name,
            'client_id' => $store->client_id,
            'shopify_shop_url' => $store->shopify_shop_url,
            'shopify_access_token' => $store->shopify_access_token,
            'google_sheet_url' => $store->google_sheet_url,
        ];
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'form.name' => 'required|string|max:255',
            'form.client_id' => 'required|exists:clients,id',
            'form.shopify_shop_url' => 'nullable|string|max:255',
            'form.shopify_access_token' => 'nullable|string|max:255',
            'form.google_sheet_url' => 'nullable|url|max:1000',
        ]);

        if ($this->selectedStoreId) {
            $store = Store::findOrFail($this->selectedStoreId);
            $store->update($this->form);
            session()->flash('success', 'Boutique mise à jour avec succès.');
        } else {
            Store::create($this->form);
            session()->flash('success', 'Boutique créée avec succès.');
        }

        $this->showModal = false;
    }

    public function manageProducts(int $id): void
    {
        $store = Store::with('products')->findOrFail($id);
        $this->selectedStoreId = $store->id;
        $this->selectedProducts = $store->products->pluck('id')->map(fn($id) => (string)$id)->toArray();
        $this->showProductsModal = true;
    }

    public function saveProducts(): void
    {
        $store = Store::findOrFail($this->selectedStoreId);
        $store->products()->sync($this->selectedProducts);
        
        session()->flash('success', 'Produits associés mis à jour avec succès.');
        $this->showProductsModal = false;
    }

    public function toggleStatus(int $id): void
    {
        $store = Store::findOrFail($id);
        $store->update(['is_active' => !$store->is_active]);
    }

    public function render()
    {
        $stores = Store::with(['client', 'products'])
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhereHas('client', function ($q) {
                          $q->where('name', 'like', '%' . $this->search . '%');
                      });
            })
            ->latest()
            ->paginate(15);

        $clients = Client::active()->orderBy('name')->get();

        $availableProducts = collect();
        if ($this->showProductsModal && $this->selectedStoreId) {
            $store = Store::find($this->selectedStoreId);
            if ($store) {
                $availableProducts = Product::where('client_id', $store->client_id)->orderBy('name')->get();
            }
        }

        return view('livewire.stores.store-manager', compact('stores', 'clients', 'availableProducts'));
    }
}
