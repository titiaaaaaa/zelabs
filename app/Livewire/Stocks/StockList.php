<?php

namespace App\Livewire\Stocks;

use App\Models\Client;
use App\Models\Product;
use App\Models\Stock;
use App\Models\StockMovement;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Stocks')]

class StockList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $clientFilter = '';
    public string $stockFilter = ''; // 'low', 'empty', ''
    public bool $showProductModal = false;
    public bool $showMovementModal = false;
    public ?int $selectedProductId = null;

    // Formulaire produit
    public array $productForm = [
        'client_id'       => '',
        'name'            => '',
        'sku'             => '',
        'category'        => '',
        'price'           => '',
        'quantity'        => 0,
        'alert_threshold' => 5,
        'location'        => '',
    ];

    // Formulaire mouvement de stock
    public array $movementForm = [
        'product_id' => '',
        'type'       => StockMovement::TYPE_IN,
        'quantity'   => 1,
        'notes'      => '',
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
    public function updatingStockFilter(): void { $this->resetPage(); }

    public function openCreateModal(): void
    {
        $this->reset('productForm', 'selectedProductId');
        $this->productForm['alert_threshold'] = 5;
        $this->showProductModal = true;
    }

    public function editProduct(int $id): void
    {
        $product = Product::with('stock')->findOrFail($id);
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
        $this->validate();

        if ($this->selectedProductId) {
            $product = Product::findOrFail($this->selectedProductId);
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

    public function openMovementModal(int $productId): void
    {
        $this->movementForm = [
            'product_id' => $productId,
            'type'       => StockMovement::TYPE_IN,
            'quantity'   => 1,
            'notes'      => '',
        ];
        $this->showMovementModal = true;
    }

    public function saveMovement(): void
    {
        $this->validate([
            'movementForm.product_id' => 'required|exists:products,id',
            'movementForm.type'       => 'required|in:in,out,adjustment',
            'movementForm.quantity'   => 'required|integer|min:1',
            'movementForm.notes'      => 'nullable|string',
        ]);

        $stock = Stock::firstOrCreate(
            ['product_id' => $this->movementForm['product_id']],
            ['quantity' => 0, 'alert_threshold' => 5]
        );

        if ($this->movementForm['type'] === StockMovement::TYPE_IN) {
            $stock->addQuantity($this->movementForm['quantity']);
        } elseif ($this->movementForm['type'] === StockMovement::TYPE_OUT) {
            if ($stock->quantity < $this->movementForm['quantity']) {
                $this->addError('movementForm.quantity', "Stock insuffisant pour ce produit (Disponible : {$stock->quantity}).");
                return;
            }
            $stock->removeQuantity($this->movementForm['quantity']);
        } else {
            $stock->update(['quantity' => $this->movementForm['quantity']]);
        }

        StockMovement::create([
            'product_id' => $this->movementForm['product_id'],
            'user_id'    => auth()->id(),
            'type'       => $this->movementForm['type'],
            'quantity'   => $this->movementForm['quantity'],
            'notes'      => $this->movementForm['notes'],
        ]);

        session()->flash('success', 'Mouvement enregistré.');
        $this->showMovementModal = false;
        $this->reset('movementForm');
    }

    public function deleteProduct(int $id): void
    {
        Product::findOrFail($id)->delete();
        session()->flash('success', 'Produit supprimé.');
    }

    public function render()
    {
        $user = auth()->user();

        $query = Product::with(['stock', 'client'])
            ->inActiveStores() // Seulement les produits dans au moins une boutique
            ->when($user->isClient(), fn($q) => $q->where('client_id', $user->client_id))
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('sku', 'like', "%{$this->search}%");
            }))
            ->when(!$user->isClient() && $this->clientFilter, fn($q) => $q->where('client_id', $this->clientFilter))
            ->when($this->stockFilter === 'low', fn($q) => $q->whereHas('stock', fn($q) => $q->where('quantity', '>', 0)->where('quantity', '<=', 15)))
            ->when($this->stockFilter === 'empty', fn($q) => $q->whereHas('stock', fn($q) => $q->where('quantity', 0)));

        $products = $query->latest()->paginate(15);

        // Envoyer une notification si un produit passe sous ou atteint le seuil de 15 (mais non nul)
        if ($user->isClient() && $user->client_id) {
            $lowStockProducts = Product::where('client_id', $user->client_id)
                ->inActiveStores() // Seulement les produits en boutique
                ->whereHas('stock', fn($q) => $q->where('quantity', '>', 0)->where('quantity', '<=', 15))
                ->with('stock')
                ->get();

            foreach ($lowStockProducts as $p) {
                // Vérifier si une alerte a déjà été envoyée dans les 12 dernières heures
                // via la table notifications standard (notifiable_id = user_id)
                $exists = \Illuminate\Support\Facades\DB::table('notifications')
                    ->where('notifiable_type', \App\Models\User::class)
                    ->where('notifiable_id', $user->id)
                    ->where('type', \App\Notifications\GenericSystemNotification::class)
                    ->where('created_at', '>=', now()->subHours(12))
                    ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.product_id')) = ?", [$p->id])
                    ->exists();

                if (!$exists) {
                    $user->notify(new \App\Notifications\GenericSystemNotification(
                        'Alerte Stock Faible (≤ 15)',
                        "Le produit '{$p->name}' a un stock critique : {$p->stock->quantity} unité(s) restante(s).",
                        'stock_alert_15',
                        [
                            'product_id'    => $p->id,
                            'quantity'      => $p->stock->quantity,
                            'order_ref'     => 'Stock : ' . $p->name,
                            'customer_name' => "Qté : {$p->stock->quantity}",
                            'new_status'    => 'Stock Faible',
                            'icon'          => 'ti-alert-triangle',
                            'color'         => 'orange',
                        ]
                    ));
                }
            }
        }

        $baseProductQuery = Product::query()
            ->inActiveStores() // Seulement les produits en boutique
            ->when($user->isClient(), fn($q) => $q->where('client_id', $user->client_id));

        $stats = [
            'total'     => (clone $baseProductQuery)->count(),
            'low_stock' => (clone $baseProductQuery)->whereHas('stock', fn($q) => $q->where('quantity', '>', 0)->where('quantity', '<=', 15))->count(),
            'empty'     => (clone $baseProductQuery)->whereHas('stock', fn($q) => $q->where('quantity', 0))->count(),
            'value'     => (clone $baseProductQuery)->with('stock')->get()->sum(fn($p) => ($p->stock?->quantity ?? 0) * $p->price),
        ];

        $clients = Client::orderBy('name')->get();
        $recentMovements = StockMovement::with(['product', 'user'])
            ->whereHas('product', function($q) use ($user) {
                $q->inActiveStores(); // Seulement mouvements des produits en boutique
                if ($user->isClient()) {
                    $q->where('client_id', $user->client_id);
                }
            })
            ->latest('created_at')
            ->take(8)
            ->get();

        return view('livewire.stocks.stock-list', compact('products', 'stats', 'clients', 'recentMovements'));
    }
}
