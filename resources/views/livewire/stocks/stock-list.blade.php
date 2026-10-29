<div class="space-y-6">

    {{-- Flash --}}
    @if (session('success'))
        <div class="glass-card rounded-xl px-4 py-3 flex items-center gap-3 border border-emerald-500/20">
            <i class="ti ti-circle-check text-emerald-400 text-xl"></i>
            <span class="text-sm text-emerald-400">{{ session('success') }}</span>
        </div>
    @endif

    {{-- KPIs --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-blue-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-package text-xl text-blue-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Produits</p>
                <p class="text-xl font-bold text-slate-900 dark:text-white">{{ number_format($stats['total']) }}</p>
            </div>
        </div>
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-orange-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-alert-triangle text-xl text-orange-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Stock Faible</p>
                <p class="text-xl font-bold text-orange-400">{{ number_format($stats['low_stock']) }}</p>
            </div>
        </div>
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-red-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-circle-x text-xl text-red-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Rupture</p>
                <p class="text-xl font-bold text-red-400">{{ number_format($stats['empty']) }}</p>
            </div>
        </div>
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-emerald-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-coin text-xl text-emerald-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Valeur Stock</p>
                <p class="text-lg font-bold text-slate-900 dark:text-white">{{ number_format($stats['value'], 0, ',', ' ') }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Tableau Inventaire --}}
        <div class="lg:col-span-2 glass-card rounded-2xl overflow-hidden">
            {{-- Toolbar & Mobile Bottom Sheet Filter --}}
            <div x-data="{ showMobileFilters: false }" class="p-4 md:p-5 border-b border-slate-200 dark:border-slate-800 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3 md:gap-4">
                
                {{-- Bouton Filtre Mobile (< md) --}}
                <div class="flex items-center gap-2 md:hidden">
                    <button @click="showMobileFilters = true" type="button"
                        class="flex-1 py-2 px-3 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs font-bold text-slate-700 dark:text-slate-300 flex items-center justify-center gap-2 relative">
                        <i class="ti ti-adjustments-horizontal text-base text-indigo-500"></i>
                        <span>Filtres Stock</span>
                        @if($clientFilter || $stockFilter)
                            <span class="w-2 h-2 bg-indigo-500 rounded-full animate-ping"></span>
                            <span class="w-2 h-2 bg-indigo-500 rounded-full absolute top-2 right-2"></span>
                        @endif
                    </button>

                    <button wire:click="openCreateModal"
                        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition-colors inline-flex items-center justify-center gap-1 shrink-0">
                        <i class="ti ti-plus"></i> Produit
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

                    <select wire:model.live="stockFilter"
                        class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        <option value="">Tout le stock</option>
                        <option value="low">Stock faible</option>
                        <option value="empty">Rupture</option>
                    </select>

                    <button wire:click="openCreateModal"
                        class="flex items-center justify-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-all shrink-0">
                        <i class="ti ti-plus"></i> Produit
                    </button>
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
                                Filtres des Stocks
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
                                <label class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 block">Niveau de Stock</label>
                                <select wire:model.live="stockFilter"
                                    class="w-full bg-slate-100 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-semibold rounded-xl p-3 focus:ring-2 focus:ring-indigo-500">
                                    <option value="">Tout le stock</option>
                                    <option value="low">Stock faible</option>
                                    <option value="empty">Rupture</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 pt-3 border-t border-slate-200 dark:border-slate-800">
                            <button wire:click="$set('clientFilter', ''); $set('stockFilter', '')" @click="showMobileFilters = false"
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
            </div>

            {{-- Vue Mobile : Liste de Cartes de Stock --}}
            <div class="block md:hidden divide-y divide-slate-200 dark:divide-slate-800">
                @forelse($products as $product)
                    @php
                        $qty = $product->stock?->quantity ?? 0;
                        $threshold = $product->stock?->alert_threshold ?? 5;
                        $isEmpty = $qty === 0;
                        $isLow = !$isEmpty && $qty <= $threshold;
                    @endphp
                    <div class="p-4 space-y-2.5 hover:bg-slate-100/50 dark:hover:bg-slate-800/20 transition-colors {{ $isEmpty ? 'bg-red-900/5' : ($isLow ? 'bg-orange-900/5' : '') }}">
                        {{-- En-tête --}}
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-indigo-500 dark:text-indigo-400 font-bold text-xs bg-indigo-500/10 px-2 py-0.5 rounded-md">
                                {{ $product->sku ?: 'PROD-#' . $product->id }}
                            </span>
                            @if($isEmpty)
                                <span class="px-2 py-0.5 rounded-full bg-red-500/10 text-red-400 border border-red-500/20 text-[10px] font-extrabold">Rupture</span>
                            @elseif($isLow)
                                <span class="px-2 py-0.5 rounded-full bg-orange-500/10 text-orange-400 border border-orange-500/20 text-[10px] font-extrabold">Faible</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-extrabold">En stock</span>
                            @endif
                        </div>

                        {{-- Titre & Client --}}
                        <div>
                            <h4 class="font-bold text-slate-900 dark:text-white text-sm leading-snug">{{ $product->name }}</h4>
                            <p class="text-xs text-slate-500 mt-0.5"><i class="ti ti-building text-slate-400"></i> {{ $product->client?->name ?? 'Client inconnu' }}</p>
                        </div>

                        {{-- Quantité & Prix --}}
                        <div class="p-2.5 rounded-xl bg-slate-100/70 dark:bg-slate-900/60 border border-slate-200/50 dark:border-slate-800/50 flex items-center justify-between text-xs">
                            <div>
                                <span class="text-slate-400 text-[10px] block">Prix unitaire</span>
                                <span class="font-bold text-slate-900 dark:text-white text-xs">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                            </div>
                            <div class="text-right">
                                <span class="text-slate-400 text-[10px] block">Qté en stock</span>
                                <span class="font-black text-base {{ $isEmpty ? 'text-red-500' : ($isLow ? 'text-orange-400' : 'text-emerald-400') }}">
                                    {{ $qty }} <span class="text-[10px] font-normal text-slate-500">(seuil: {{ $threshold }})</span>
                                </span>
                            </div>
                        </div>

                        {{-- Actions tactiles --}}
                        <div class="flex items-center justify-end gap-1.5 pt-1">
                            <button wire:click="openMovementModal({{ $product->id }})" class="px-2.5 py-1.5 bg-emerald-500/10 text-emerald-500 rounded-lg text-xs font-semibold flex items-center gap-1">
                                <i class="ti ti-transfer"></i> Ajuster
                            </button>
                            <button wire:click="editProduct({{ $product->id }})" class="px-2.5 py-1.5 bg-indigo-500/10 text-indigo-500 rounded-lg text-xs font-semibold flex items-center gap-1">
                                <i class="ti ti-pencil"></i> Modifier
                            </button>
                            <button wire:click="deleteProduct({{ $product->id }})" wire:confirm="Supprimer ce produit ?" class="px-2.5 py-1.5 bg-red-500/10 text-red-500 rounded-lg text-xs font-semibold flex items-center gap-1">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-500">
                        <i class="ti ti-stack text-3xl block mb-2 opacity-30"></i>
                        Aucun produit trouvé dans les stocks
                    </div>
                @endforelse
            </div>

            {{-- Vue Desktop : Table --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100/50 dark:bg-slate-900/50">
                            <th class="px-5 py-3">SKU / Produit</th>
                            <th class="px-5 py-3">Client</th>
                            <th class="px-5 py-3 whitespace-nowrap">Prix (FCFA)</th>
                            <th class="px-5 py-3">Qté</th>
                            <th class="px-5 py-3 whitespace-nowrap">Statut</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800">
                        @forelse($products as $product)
                            @php
                                $qty = $product->stock?->quantity ?? 0;
                                $threshold = $product->stock?->alert_threshold ?? 5;
                                $isEmpty = $qty === 0;
                                $isLow = !$isEmpty && $qty <= $threshold;
                            @endphp
                            <tr class="hover:bg-slate-100/80 dark:hover:bg-slate-800/30 transition-colors {{ $isEmpty ? 'bg-red-900/5' : ($isLow ? 'bg-orange-900/5' : '') }}">
                                <td class="px-5 py-3">
                                    <div class="font-medium text-slate-900 dark:text-white">{{ $product->name }}</div>
                                    @if($product->sku && $product->sku !== $product->name)
                                        <div class="text-slate-500 text-[10px] font-mono">{{ $product->sku }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-slate-400">{{ $product->client?->name ?? '-' }}</td>
                                <td class="px-5 py-3 text-slate-700 dark:text-slate-300 whitespace-nowrap font-medium">{{ number_format($product->price, 0, ',', ' ') }} FCFA</td>
                                <td class="px-5 py-3">
                                    <span class="font-bold {{ $isEmpty ? 'text-red-400' : ($isLow ? 'text-orange-400' : 'text-slate-900 dark:text-white') }}">
                                        {{ $qty }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    @if($isEmpty)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-red-500/10 text-red-400 border border-red-500/20 text-[10px] font-bold whitespace-nowrap">Rupture</span>
                                    @elseif($isLow)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-orange-500/10 text-orange-400 border border-orange-500/20 text-[10px] font-bold whitespace-nowrap">Faible</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-bold whitespace-nowrap">En stock</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button wire:click="openMovementModal({{ $product->id }})"
                                            class="p-1.5 text-slate-400 hover:text-emerald-400 hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all" title="Mouvement de stock">
                                            <i class="ti ti-transfer text-sm"></i>
                                        </button>
                                        <button wire:click="editProduct({{ $product->id }})"
                                            class="p-1.5 text-slate-400 hover:text-indigo-400 hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all" title="Modifier">
                                            <i class="ti ti-pencil text-sm"></i>
                                        </button>
                                        <button wire:click="deleteProduct({{ $product->id }})"
                                            wire:confirm="Supprimer ce produit ?"
                                            class="p-1.5 text-slate-400 hover:text-red-400 hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all" title="Supprimer">
                                            <i class="ti ti-trash text-sm"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-slate-500">
                                    <i class="ti ti-box text-4xl block mb-2 opacity-30"></i>
                                    Aucun produit trouvé
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($products->hasPages())
                <div class="px-5 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
                    <span>{{ $products->firstItem() }}&ndash;{{ $products->lastItem() }} sur {{ $products->total() }}</span>
                    <div class="flex gap-2">
                        @if($products->onFirstPage())
                            <span class="px-3 py-1.5 rounded-lg bg-slate-200/50 dark:bg-slate-800/50 text-slate-600 cursor-not-allowed">←</span>
                        @else
                            <button wire:click="previousPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">←</button>
                        @endif
                        @if($products->hasMorePages())
                            <button wire:click="nextPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">→</button>
                        @else
                            <span class="px-3 py-1.5 rounded-lg bg-slate-200/50 dark:bg-slate-800/50 text-slate-600 cursor-not-allowed">→</span>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar : Derniers mouvements --}}
        <div class="glass-card rounded-2xl overflow-hidden">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Derniers Mouvements</h3>
            </div>
            <div class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse($recentMovements as $mv)
                    <div class="px-5 py-3 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0
                            {{ $mv->type === 'in' ? 'bg-emerald-500/10' : ($mv->type === 'out' ? 'bg-red-500/10' : 'bg-blue-500/10') }}">
                            <i class="ti ti-{{ $mv->type === 'in' ? 'arrow-down' : ($mv->type === 'out' ? 'arrow-up' : 'adjustments') }} text-sm
                                {{ $mv->type === 'in' ? 'text-emerald-400' : ($mv->type === 'out' ? 'text-red-400' : 'text-blue-400') }}"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-medium text-slate-900 dark:text-white truncate">{{ $mv->product?->name ?? '-' }}</p>
                            <p class="text-[10px] text-slate-500">{{ $mv->user?->name ?? 'Système' }} · {{ $mv->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="text-xs font-bold {{ $mv->type === 'in' ? 'text-emerald-400' : ($mv->type === 'out' ? 'text-red-400' : 'text-blue-400') }}">
                            {{ $mv->type === 'in' ? '+' : ($mv->type === 'out' ? '-' : '~') }}{{ $mv->quantity }}
                        </span>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-slate-500 text-xs">
                        Aucun mouvement récent
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Modal Produit --}}
    @if($showProductModal)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-3 sm:p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showProductModal', false)"></div>
            <div class="relative w-full max-w-xl sm:max-w-2xl glass-card rounded-2xl p-4 sm:p-6 shadow-2xl z-10 max-h-[85vh] sm:max-h-[90vh] overflow-y-auto my-auto">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $selectedProductId ? 'Modifier le produit' : 'Nouveau produit' }}</h2>
                    <button wire:click="$set('showProductModal', false)" class="p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                    <div class="md:col-span-2">
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Client *</label>
                        <select wire:model="productForm.client_id"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            <option value="">Sélectionner</option>
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('productForm.client_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Nom du produit *</label>
                        <input wire:model="productForm.name" type="text"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        @error('productForm.name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">SKU *</label>
                        <input wire:model="productForm.sku" type="text"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        @error('productForm.sku') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Catégorie</label>
                        <input wire:model="productForm.category" type="text"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Prix unitaire *</label>
                        <input wire:model="productForm.price" type="number" step="0.01"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        @error('productForm.price') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Quantité initiale *</label>
                        <input wire:model="productForm.quantity" type="number"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Seuil d'alerte *</label>
                        <input wire:model="productForm.alert_threshold" type="number"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Emplacement</label>
                        <input wire:model="productForm.location" type="text"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none"
                            placeholder="Ex: Entrepôt A - Rangée 3">
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button wire:click="$set('showProductModal', false)"
                        class="flex-1 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 text-sm font-medium transition-all">
                        Annuler
                    </button>
                    <button wire:click="saveProduct"
                        class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition-all">
                        {{ $selectedProductId ? 'Mettre à jour' : 'Créer le produit' }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Mouvement --}}
    @if($showMovementModal)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-3 sm:p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showMovementModal', false)"></div>
            <div class="relative w-full max-w-md glass-card rounded-2xl p-4 sm:p-6 shadow-2xl z-10 my-auto">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Mouvement de stock</h2>
                    <button wire:click="$set('showMovementModal', false)" class="p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Type de mouvement</label>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach(['in' => ['Entrée', 'emerald', 'ti-arrow-down'], 'out' => ['Sortie', 'red', 'ti-arrow-up'], 'adjustment' => ['Ajustement', 'blue', 'ti-adjustments']] as $type => [$label, $color, $icon])
                                <button wire:click="$set('movementForm.type', '{{ $type }}')"
                                    class="p-3 rounded-xl border text-center transition-all
                                        {{ $movementForm['type'] === $type
                                            ? "bg-{$color}-500/10 border-{$color}-500/30 text-{$color}-400"
                                            : 'border-slate-700 text-slate-500 hover:border-slate-600' }}">
                                    <i class="ti {{ $icon }} text-lg block mb-1"></i>
                                    <span class="text-[10px] font-bold">{{ $label }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Quantité *</label>
                        <input wire:model="movementForm.quantity" type="number" min="1"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        @error('movementForm.quantity') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Notes</label>
                        <textarea wire:model="movementForm.notes" rows="2"
                            placeholder="Raison du mouvement..."
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none resize-none"></textarea>
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button wire:click="$set('showMovementModal', false)"
                        class="flex-1 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 text-sm font-medium transition-all">
                        Annuler
                    </button>
                    <button wire:click="saveMovement"
                        class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition-all">
                        Enregistrer
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
