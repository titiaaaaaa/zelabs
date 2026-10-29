<?php

namespace App\Livewire\Products;

use App\Models\Client;
use App\Models\Product;
use App\Models\Stock;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Catalogue Produits')]
class ProductList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $clientFilter = '';
    public string $categoryFilter = '';
    public bool $showProductModal = false;
    public ?int $selectedProductId = null;

    // Formulaire produit
    public array $productForm = [
        'client_id'   => '',
        'name'        => '',
        'sku'         => '',
        'category'    => '',
        'price'       => '',
        'quantity'    => 0,
        'alert_threshold' => 5,
        'location'    => '',
    ];

    protected array $rules = [
        'productForm.client_id'       => 'required|exists:clients,id',
        'productForm.name'            => 'required|string|max:255',
        'productForm.sku'             => 'required|string|max:100',
        'productForm.category'        => 'nullable|string|max:100',
        'productForm.price'           => 'required|numeric|min:0',
        'productForm.quantity'        => 'required|integer|min:0',
        'productForm.alert_threshold' => 'required|integer|min:0',
        'productForm.location'        => 'nullable|string|max:100',
    ];

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingClientFilter(): void { $this->resetPage(); }
    public function updatingCategoryFilter(): void { $this->resetPage(); }

    private function visibleProductsQuery(): Builder
    {
        $user = auth()->user();
        $query = Product::query();

        if ($user->isClient()) {
            return $user->client_id
                ? $query->forClientStore((int) $user->client_id)
                : $query->whereKey([]);
        }

        return $query->inActiveStores();
    }

    public function openCreateModal(): void
    {
        $this->reset('productForm', 'selectedProductId');
        $this->productForm['alert_threshold'] = 5;
        $this->showProductModal = true;
    }

    public function editProduct(int $id): void
    {
        $product = $this->visibleProductsQuery()->with('stock')->findOrFail($id);
        $this->productForm = [
            'client_id'       => $product->client_id,
            'name'            => $product->name,
            'sku'             => $product->sku,
            'category'        => $product->category ?? '',
            'price'           => $product->price,
            'quantity'        => $product->stock?->quantity ?? 0,
            'alert_threshold' => $product->stock?->alert_threshold ?? 5,
            'location'        => $product->stock?->location ?? '',
        ];
        $this->selectedProductId = $id;
        $this->showProductModal = true;
    }

    public function saveProduct(): void
    {
        if (auth()->user()->isClient()) {
            $this->productForm['client_id'] = auth()->user()->client_id;
        }

        $this->validate();

        if ($this->selectedProductId) {
            $product = $this->visibleProductsQuery()->findOrFail($this->selectedProductId);
            $product->update([
                'client_id' => $this->productForm['client_id'],
                'name'      => $this->productForm['name'],
                'sku'       => $this->productForm['sku'],
                'category'  => $this->productForm['category'],
                'price'     => $this->productForm['price'],
            ]);
            $product->stock()->updateOrCreate(
                ['product_id' => $product->id],
                [
                    'quantity'        => $this->productForm['quantity'],
                    'alert_threshold' => $this->productForm['alert_threshold'],
                    'location'        => $this->productForm['location'],
                ]
            );
            session()->flash('success', 'Produit mis à jour.');
        } else {
            $product = Product::create([
                'client_id' => $this->productForm['client_id'],
                'name'      => $this->productForm['name'],
                'sku'       => $this->productForm['sku'],
                'category'  => $this->productForm['category'],
                'price'     => $this->productForm['price'],
            ]);
            Stock::create([
                'product_id'      => $product->id,
                'quantity'        => $this->productForm['quantity'],
                'alert_threshold' => $this->productForm['alert_threshold'],
                'location'        => $this->productForm['location'],
            ]);
            session()->flash('success', 'Produit créé.');
        }

        $this->showProductModal = false;
        $this->reset('productForm', 'selectedProductId');
    }

    public function deleteProduct(int $id): void
    {
        $this->visibleProductsQuery()->findOrFail($id)->delete();
        session()->flash('success', 'Produit supprimé.');
    }

    public function render()
    {
        $user = auth()->user();
        $query = $this->visibleProductsQuery()->with(['stock', 'client'])
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('sku', 'like', "%{$this->search}%");
            }))
            ->when($this->clientFilter, fn($q) => $q->where('client_id', $this->clientFilter))
            ->when($this->categoryFilter, fn($q) => $q->where('category', $this->categoryFilter));

        $products = $query->latest()->paginate(15);
        $clients = $user->isClient() && $user->client_id
            ? Client::whereKey($user->client_id)->get()
            : Client::orderBy('name')->get();
        $categories = $this->visibleProductsQuery()
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->filter()
            ->toArray();

        return view('livewire.products.product-list', compact('products', 'clients', 'categories'));
    }
}
