<?php

namespace App\Livewire\Stores;

use App\Models\Client;
use App\Models\Product;
use App\Models\Store;
use App\Services\GoogleSheetsService;
use App\Services\ShopifyService;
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

    public string $connectionMessage = '';
    public bool $connectionOk = false;

    public array $form = [
        'name' => '',
        'client_id' => '',
        'shopify_shop_url' => '',
        'shopify_access_token' => '',
        'google_sheet_url' => '',
    ];

    public bool $showTokenField = false;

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
        $store = Store::findOrFail($id);
        $user = auth()->user();
        
        // Vérifier les permissions
        if (!$store->canBeEditedBy($user)) {
            session()->flash('error', 'Vous n\'avez pas la permission de modifier cette boutique.');
            return;
        }
        
        $this->resetValidation();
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
        $user = auth()->user();
        
        $rules = [
            'form.name' => 'required|string|max:255',
            'form.client_id' => 'required|exists:clients,id',
            'form.shopify_shop_url' => 'nullable|string|max:255',
            'form.shopify_access_token' => 'nullable|string',
            'form.google_sheet_url' => 'nullable|url|max:1000',
        ];
        $this->validate($rules);
        
        // Nettoyer l'URL Shopify (retirer https://, https//, et les chemins)
        if (!empty($this->form['shopify_shop_url'])) {
            $url = $this->form['shopify_shop_url'];
            $url = preg_replace('#^(https?[:/]+)+#i', '', $url);
            $url = explode('/', $url)[0];
            $this->form['shopify_shop_url'] = trim($url);
        }
        
        // Si client, forcer son client_id
        if ($user->isClient()) {
            $this->form['client_id'] = $user->client_id;
        }

        // Valider la connexion Shopify si des credentials sont fournis
        if (!empty($this->form['shopify_shop_url']) && !empty($this->form['shopify_access_token'])) {
            $testStore = new Store([
                'shopify_shop_url' => $this->form['shopify_shop_url'],
                'shopify_access_token' => $this->form['shopify_access_token'],
            ]);
            
            $shopify = new ShopifyService();
            $result = $shopify->testConnection($testStore);
            
            if (!$result['success']) {
                $this->addError('shopify_connection', 'Impossible de se connecter à Shopify : ' . $result['message']);
                return;
            }
        }

        if ($this->selectedStoreId) {
            $store = Store::findOrFail($this->selectedStoreId);
            
            // Vérifier les permissions
            if (!$store->canBeEditedBy($user)) {
                session()->flash('error', 'Vous n\'avez pas la permission de modifier cette boutique.');
                $this->showModal = false;
                return;
            }
            
            $store->update($this->form);
            session()->flash('success', 'Boutique mise à jour avec succès.');
        } else {
            // Nouvelle boutique : enregistrer le créateur
            $storeData = $this->form;
            
            // Si créée par un admin, enregistrer son user_id
            if ($user->isAdmin()) {
                $storeData['created_by'] = $user->id;
            }
            // Si créée par client, created_by reste null
            
            Store::create($storeData);
            session()->flash('success', 'Boutique créée avec succès et connectée à Shopify.');
        }

        $this->showModal = false;
    }

    public function manageProducts(int $id): void
    {
        $store = Store::with('products')->findOrFail($id);
        $user = auth()->user();
        
        // Vérifier les permissions
        if (!$store->canBeEditedBy($user)) {
            session()->flash('error', 'Vous n\'avez pas la permission de gérer les produits de cette boutique.');
            return;
        }
        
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
        $user = auth()->user();
        
        // Vérifier les permissions
        if (!$store->canBeEditedBy($user)) {
            session()->flash('error', 'Vous n\'avez pas la permission de modifier cette boutique.');
            return;
        }
        
        $store->update(['is_active' => !$store->is_active]);
    }

    public function deleteStore(int $id): void
    {
        $store = Store::findOrFail($id);
        $user = auth()->user();

        if (!$store->canBeEditedBy($user)) {
            session()->flash('error', 'Vous n\'avez pas la permission de supprimer cette boutique.');
            return;
        }

        $store->delete();
        session()->flash('success', 'Boutique supprimée avec succès.');
    }


    public function testConnection(int $id): void
    {
        $store = Store::findOrFail($id);
        $shopify = new ShopifyService();
        $result = $shopify->testConnection($store);
        $this->connectionOk = $result['success'];
        $this->connectionMessage = $result['message'];
    }

    public function render()
    {
        $user = auth()->user();
        
        // Si client, ne voir que ses propres boutiques
        $storesQuery = Store::withCount('products')->with(['client', 'products']);
        
        if ($user->isClient()) {
            $storesQuery->where('client_id', $user->client_id);
        }
        
        $stores = $storesQuery
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhereHas('client', function ($q) {
                          $q->where('name', 'like', '%' . $this->search . '%');
                      });
            })
            ->latest()
            ->paginate(10);
            
        // Si client, pré-remplir le client_id et ne montrer que son client
        if ($user->isClient()) {
            $clients = Client::where('id', $user->client_id)->get();
            if (!$this->selectedStoreId && empty($this->form['client_id'])) {
                $this->form['client_id'] = $user->client_id;
            }
        } else {
            $clients = Client::active()->orderBy('name')->get();
        }
        
        // Produits disponibles pour la modal de gestion
        $availableProducts = collect();
        if ($this->selectedStoreId) {
            $store = Store::find($this->selectedStoreId);
            if ($store) {
                $availableProducts = Product::where('client_id', $store->client_id)
                    ->orderBy('name')
                    ->get();
            }
        }
        
        return view('livewire.stores.store-manager', compact('stores', 'clients', 'availableProducts'));
    }
}
