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
            <p class="text-xs text-slate-500">Gérez le catalogue des produits et les références SKU de vos clients marchands</p>
        </div>
        <button wire:click="openCreateModal"
            class="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-all shadow-lg shadow-indigo-600/20">
            <i class="ti ti-plus"></i> Nouveau Produit
        </button>
    </div>

    {{-- Filters & Mobile Bottom Sheet --}}
    <div x-data="{ showMobileFilters: false }" class="glass-card rounded-2xl overflow-hidden">
        {{-- Toolbar --}}
        <div class="p-4 md:p-5 border-b border-slate-200 dark:border-slate-800 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3 md:gap-4">
            
            {{-- Recherche --}}
            <div class="relative flex-1">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
                <input wire:model.live.debounce.300ms="search" type="text"
                    placeholder="Rechercher produit, SKU..."
                    class="w-full pl-9 pr-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
            </div>

            {{-- Bouton Filtre Mobile (< md) --}}
            <div class="flex items-center gap-2 md:hidden">
                <button @click="showMobileFilters = true" type="button"
                    class="flex-1 py-2 px-3 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs font-bold text-slate-700 dark:text-slate-300 flex items-center justify-center gap-2 relative">
                    <i class="ti ti-adjustments-horizontal text-base text-indigo-500"></i>
                    <span>Filtres</span>
                    @if($clientFilter || $categoryFilter)
                        <span class="w-2 h-2 bg-indigo-500 rounded-full animate-ping"></span>
                        <span class="w-2 h-2 bg-indigo-500 rounded-full absolute top-2 right-2"></span>
                    @endif
                </button>
            </div>

            {{-- Filtres Desktop (≥ md) --}}
            <div class="hidden md:flex items-center gap-3">
                <select wire:model.live="clientFilter"
                    class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    <option value="">Tous les clients</option>
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="categoryFilter"
                    class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Tiroir Coulissant Mobile (Bottom Sheet Modal) --}}
        <div x-show="showMobileFilters"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-full"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-full"
             class="fixed inset-x-0 bottom-0 z-[200] md:hidden"
             style="display: none;">
            
            {{-- Backdrop --}}
            <div @click="showMobileFilters = false" class="fixed inset-0 bg-black/70 backdrop-blur-sm -z-10"></div>

            {{-- Panneau Coulissant --}}
            <div class="bg-white dark:bg-midnight-950 rounded-t-3xl p-6 pb-28 border-t border-slate-200 dark:border-slate-800 shadow-2xl space-y-5 max-h-[85vh] overflow-y-auto">
                <div class="w-12 h-1.5 bg-slate-300 dark:bg-slate-700 rounded-full mx-auto mb-2"></div>

                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <i class="ti ti-adjustments-horizontal text-indigo-500"></i>
                        Filtres Produits
                    </h3>
                    <button @click="showMobileFilters = false" class="p-1.5 rounded-lg text-slate-400 hover:text-white">
                        <i class="ti ti-x text-xl"></i>
                    </button>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 block">Client Marchand</label>
                        <select wire:model.live="clientFilter"
                            class="w-full bg-slate-100 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-semibold rounded-xl p-3 focus:ring-2 focus:ring-indigo-500">
                            <option value="">Tous les clients</option>
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 block">Catégorie</label>
                        <select wire:model.live="categoryFilter"
                            class="w-full bg-slate-100 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-semibold rounded-xl p-3 focus:ring-2 focus:ring-indigo-500">
                            <option value="">Toutes les catégories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button wire:click="$set('clientFilter', ''); $set('categoryFilter', '')" @click="showMobileFilters = false"
                        class="py-3 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-xs font-bold text-center">
                        Réinitialiser
                    </button>
                    <button @click="showMobileFilters = false"
                        class="py-3 rounded-xl bg-indigo-600 text-white text-xs font-bold text-center shadow-lg shadow-indigo-600/30">
                        Appliquer
                    </button>
                </div>
            </div>
        </div>

        {{-- Vue Mobile : Liste de Cartes Produit --}}
        <div class="block md:hidden divide-y divide-slate-200 dark:divide-slate-800">
            @forelse($products as $product)
                <div class="p-4 space-y-2.5 hover:bg-slate-100/50 dark:hover:bg-slate-800/20 transition-colors">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-indigo-500 dark:text-indigo-400 font-bold text-xs bg-indigo-500/10 px-2 py-0.5 rounded-md">
                            {{ $product->sku }}
                        </span>
                        <span class="text-xs font-bold text-slate-900 dark:text-white">
                            {{ number_format($product->price, 0, ',', ' ') }} FCFA
                        </span>
                    </div>

                    <div>
                        <h4 class="font-bold text-slate-900 dark:text-white text-sm leading-snug">{{ $product->name }}</h4>
                        <div class="flex items-center gap-2 mt-1 text-xs text-slate-500">
                            <span><i class="ti ti-building text-slate-400"></i> {{ $product->client?->name ?? 'Client inconnu' }}</span>
                            <span>•</span>
                            <span class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-400 text-[10px]">
                                {{ $product->category ?: 'Sans catégorie' }}
                            </span>
                        </div>
                    </div>

                    <div class="p-2 rounded-xl bg-slate-100/70 dark:bg-slate-900/60 border border-slate-200/50 dark:border-slate-800/50 flex items-center justify-between text-xs">
                        <span class="text-slate-500">Stock disponible :</span>
                        @if(!$product->stock)
                            <span class="text-red-400 font-bold text-xs">Pas de stock</span>
                        @else
                            @php
                                $stockQty = $product->stock->quantity;
                                $isLow = $product->stock->isLow();
                            @endphp
                            <div class="flex items-center gap-1.5">
                                <span class="font-black text-sm {{ $stockQty === 0 ? 'text-red-500' : ($isLow ? 'text-orange-400' : 'text-emerald-500') }}">
                                    {{ $stockQty }} unité{{ $stockQty > 1 ? 's' : '' }}
                                </span>
                                @if($isLow)
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">Alerte</span>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-1">
                        <button wire:click="editProduct({{ $product->id }})" class="px-3 py-1.5 bg-indigo-500/10 text-indigo-500 rounded-lg text-xs font-semibold flex items-center gap-1">
                            <i class="ti ti-pencil"></i> Modifier
                        </button>
                        <button wire:click="deleteProduct({{ $product->id }})" wire:confirm="Supprimer ce produit ?" class="px-3 py-1.5 bg-red-500/10 text-red-500 rounded-lg text-xs font-semibold flex items-center gap-1">
                            <i class="ti ti-trash"></i> Supprimer
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-slate-500">
                    <i class="ti ti-box text-3xl block mb-2 opacity-30"></i>
                    Aucun produit trouvé dans le catalogue
                </div>
            @endforelse
        </div>

        {{-- Vue Desktop : Table 7 colonnes --}}
        <div class="hidden md:block overflow-x-auto">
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
                            <td class="px-5 py-4 text-slate-400">{{ $product->client?->name ?? '-' }}</td>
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
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-3 sm:p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showProductModal', false)"></div>
            <div class="relative w-full max-w-lg glass-card rounded-2xl p-4 sm:p-6 shadow-2xl z-10 border border-slate-200 dark:border-slate-800 max-h-[85vh] sm:max-h-[90vh] overflow-y-auto my-auto">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $selectedProductId ? 'Modifier le Produit' : 'Créer un Nouveau Produit' }}</h2>
                    <button wire:click="$set('showProductModal', false)" class="p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-200 dark:hover:bg-slate-800 rounded-lg">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <form wire:submit.prevent="saveProduct" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <div class="col-span-1 sm:col-span-2">
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Client Marchand *</label>
                            <select wire:model="productForm.client_id"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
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
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            @error('productForm.sku') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Nom du Produit *</label>
                            <input wire:model="productForm.name" type="text" placeholder="Ex: Crème hydratante"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            @error('productForm.name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Catégorie</label>
                            <input wire:model="productForm.category" type="text" placeholder="Ex: Cosmétique"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            @error('productForm.category') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Prix unitaire (FCFA) *</label>
                            <input wire:model="productForm.price" type="number" step="0.01" placeholder="5000"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            @error('productForm.price') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        @if(!$selectedProductId)
                            <div class="col-span-1 sm:col-span-2 border-t border-slate-200 dark:border-slate-800 pt-4 mt-2">
                                <h4 class="text-xs font-bold text-indigo-400 uppercase tracking-wider mb-3">Initialisation du Stock</h4>
                            </div>

                            <div>
                                <label class="text-xs font-medium text-slate-400 mb-1.5 block">Quantité Initiale</label>
                                <input wire:model="productForm.quantity" type="number"
                                    class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                @error('productForm.quantity') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="text-xs font-medium text-slate-400 mb-1.5 block">Seuil d'Alerte</label>
                                <input wire:model="productForm.alert_threshold" type="number"
                                    class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                @error('productForm.alert_threshold') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="col-span-1 sm:col-span-2">
                                <label class="text-xs font-medium text-slate-400 mb-1.5 block">Emplacement Physique</label>
                                <input wire:model="productForm.location" type="text" placeholder="Ex: Étagère A-04"
                                    class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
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
