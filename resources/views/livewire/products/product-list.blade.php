<div class="space-y-6">

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="glass-card rounded-xl px-4 py-3 flex items-center gap-3 border border-emerald-500/20">
            <i class="ti ti-circle-check text-emerald-400 text-xl"></i>
            <span class="text-sm text-emerald-400">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Header with action button --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900 dark:text-white tracking-tight">Catalogue de Produits</h2>
            <p class="text-xs text-slate-500">Gérez le catalogue des produits et les références SKU de vos clients marchands</p>
        </div>
        <button wire:click="openCreateModal"
            class="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-all shadow-lg shadow-indigo-600/20">
            <i class="ti ti-plus"></i> Nouveau Produit
        </button>
    </div>

    {{-- Filters and list card --}}
    <div class="glass-card rounded-2xl overflow-hidden">
        {{-- Toolbar --}}
        <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex flex-col md:flex-row items-stretch md:items-center gap-4">

            <select wire:model.live="clientFilter"
                class="w-full md:w-auto bg-white dark:bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                <option value="">Tous les clients</option>
                @foreach($clients as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>

            <select wire:model.live="categoryFilter"
                class="w-full md:w-auto bg-white dark:bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                <option value="">Toutes les catégories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100/50 dark:bg-slate-900/50">
                        <th class="px-5 py-3">SKU</th>
                        <th class="px-5 py-3">Nom du produit</th>
                        <th class="px-5 py-3">Client Propriétaire</th>
                        <th class="px-5 py-3">Catégorie</th>
                        <th class="px-5 py-3 whitespace-nowrap">Prix de vente</th>
                        <th class="px-5 py-3">Stock Actuel</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-100/80 dark:hover:bg-slate-800/30 transition-colors">
                            <td class="px-5 py-4 font-mono text-indigo-400 font-bold">{{ $product->sku }}</td>
                            <td class="px-5 py-4 font-semibold text-slate-900 dark:text-white">{{ $product->name }}</td>
                            <td class="px-5 py-4 text-slate-400">{{ $product->client?->name ?? '—' }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-400 border border-slate-300 dark:border-slate-700 text-[10px] font-medium">
                                    {{ $product->category ?: 'Non classé' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-slate-700 dark:text-slate-300 font-bold whitespace-nowrap">{{ number_format($product->price, 0, ',', ' ') }} FCFA</td>
                            <td class="px-5 py-4">
                                @if(!$product->stock)
                                    <span class="text-red-400">Pas de stock</span>
                                @else
                                    <span class="font-bold {{ $product->stock->quantity === 0 ? 'text-red-400' : ($product->stock->isLow() ? 'text-orange-400' : 'text-slate-900 dark:text-white') }}">
                                        {{ $product->stock->quantity }}
                                    </span>
                                    <span class="text-slate-600 text-[10px]"> (Alerte à {{ $product->stock->alert_threshold }})</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button wire:click="editProduct({{ $product->id }})"
                                        class="p-1.5 text-slate-400 hover:text-indigo-400 hover:bg-slate-200 dark:hover:bg-slate-800 rounded-lg transition-all" title="Modifier">
                                        <i class="ti ti-pencil text-sm"></i>
                                    </button>
                                    <button wire:click="deleteProduct({{ $product->id }})"
                                        wire:confirm="Supprimer définitivement ce produit ainsi que son stock associé ?"
                                        class="p-1.5 text-slate-400 hover:text-red-400 hover:bg-slate-200 dark:hover:bg-slate-800 rounded-lg transition-all" title="Supprimer">
                                        <i class="ti ti-trash text-sm"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-500">
                                <i class="ti ti-box text-4xl block mb-2 opacity-30"></i>
                                Aucun produit trouvé dans le catalogue.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-slate-200 dark:border-slate-800">
            {{ $products->links() }}
        </div>
    </div>

    {{-- Modal Product creation / edition --}}
    @if($showProductModal)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showProductModal', false)"></div>
            <div class="relative w-full max-w-lg glass-card rounded-2xl p-6 shadow-2xl z-10 border border-slate-200 dark:border-slate-800">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $selectedProductId ? 'Modifier le Produit' : 'Créer un Nouveau Produit' }}</h2>
                    <button wire:click="$set('showProductModal', false)" class="p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-200 dark:hover:bg-slate-800 rounded-lg">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <form wire:submit.prevent="saveProduct" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Client Marchand *</label>
                            <select wire:model="productForm.client_id"
                                class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                <option value="">Sélectionner un client</option>
                                @foreach($clients as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                            @error('productForm.client_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">SKU (Référence Unique) *</label>
                            <input wire:model="productForm.sku" type="text" placeholder="PROD-XYZ-01"
                                class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            @error('productForm.sku') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Nom du Produit *</label>
                            <input wire:model="productForm.name" type="text" placeholder="Ex: Crème hydratante"
                                class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            @error('productForm.name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Catégorie</label>
                            <input wire:model="productForm.category" type="text" placeholder="Ex: Cosmétique"
                                class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            @error('productForm.category') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Prix unitaire (FCFA) *</label>
                            <input wire:model="productForm.price" type="number" step="0.01" placeholder="5000"
                                class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            @error('productForm.price') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        @if(!$selectedProductId)
                            <div class="col-span-2 border-t border-slate-200 dark:border-slate-800 pt-4 mt-2">
                                <h4 class="text-xs font-bold text-indigo-400 uppercase tracking-wider mb-3">Initialisation du Stock</h4>
                            </div>

                            <div>
                                <label class="text-xs font-medium text-slate-400 mb-1.5 block">Quantité Initiale</label>
                                <input wire:model="productForm.quantity" type="number"
                                    class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                @error('productForm.quantity') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="text-xs font-medium text-slate-400 mb-1.5 block">Seuil d'Alerte</label>
                                <input wire:model="productForm.alert_threshold" type="number"
                                    class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                @error('productForm.alert_threshold') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="col-span-2">
                                <label class="text-xs font-medium text-slate-400 mb-1.5 block">Emplacement Physique</label>
                                <input wire:model="productForm.location" type="text" placeholder="Ex: Étagère A-04"
                                    class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                @error('productForm.location') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        @endif
                    </div>

                    <div class="flex gap-3 mt-6 border-t border-slate-200 dark:border-slate-800 pt-4">
                        <button type="button" wire:click="$set('showProductModal', false)"
                            class="flex-1 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 text-sm font-medium transition-all">
                            Annuler
                        </button>
                        <button type="submit"
                            class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition-all shadow-lg shadow-indigo-600/20">
                            {{ $selectedProductId ? 'Mettre à jour' : 'Enregistrer' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
