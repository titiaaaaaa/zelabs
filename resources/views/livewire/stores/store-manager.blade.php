<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Boutiques (Stores)</h1>
            <p class="text-sm text-slate-400 mt-1">Gérez les boutiques de vos clients, leurs produits et les liens de tracking.</p>
        </div>
        <button wire:click="create" class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-xl text-sm font-medium transition-all shadow-lg shadow-indigo-900/20">
            <i class="ti ti-plus"></i> Nouvelle Boutique
        </button>
    </div>

    @if(session('success'))
        <div class="glass-card rounded-xl px-4 py-3 flex items-center gap-3 border border-emerald-500/20">
            <i class="ti ti-circle-check text-emerald-400 text-xl"></i>
            <span class="text-sm text-emerald-400">{{ session('success') }}</span>
        </div>
    @endif

    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <div class="relative w-full max-w-md">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Rechercher par nom de boutique ou client..." 
                    class="w-full pl-9 pr-4 py-2 bg-white dark:bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100/50 dark:bg-slate-900/50">
                        <th class="px-5 py-3">Boutique</th>
                        <th class="px-5 py-3">Client</th>
                        <th class="px-5 py-3">Intégrations</th>
                        <th class="px-5 py-3 text-center">Produits</th>
                        <th class="px-5 py-3 text-center">Statut</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($stores as $store)
                        <tr class="hover:bg-slate-100/80 dark:hover:bg-slate-800/30 transition-colors">
                            <td class="px-5 py-3">
                                <span class="font-bold text-slate-900 dark:text-white">{{ $store->name }}</span>
                            </td>
                            <td class="px-5 py-3">
                                <span class="text-slate-400">{{ $store->client->name }}</span>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex gap-2">
                                    @if($store->shopify_shop_url)
                                        <span class="px-2 py-1 bg-green-500/10 text-green-400 rounded text-xs border border-green-500/20" title="Shopify Configuré">Shopify</span>
                                    @endif
                                    @if($store->google_sheet_url)
                                        <span class="px-2 py-1 bg-blue-500/10 text-blue-400 rounded text-xs border border-blue-500/20" title="Google Sheet Configuré">Google Sheets</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3 text-center">
                                <button wire:click="manageProducts({{ $store->id }})" class="text-indigo-400 hover:text-indigo-300 transition-colors text-xs font-medium flex items-center justify-center gap-1 mx-auto">
                                    <i class="ti ti-box"></i> {{ $store->products->count() }}
                                </button>
                            </td>
                            <td class="px-5 py-3 text-center">
                                <button wire:click="toggleStatus({{ $store->id }})" class="w-10 h-5 rounded-full relative transition-colors focus:outline-none {{ $store->is_active ? 'bg-emerald-500' : 'bg-slate-700' }}">
                                    <span class="absolute top-0.5 left-0.5 bg-white w-4 h-4 rounded-full transition-transform {{ $store->is_active ? 'translate-x-5' : '' }}"></span>
                                </button>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button wire:click="edit({{ $store->id }})" class="p-1.5 text-slate-400 hover:text-indigo-400 hover:bg-slate-200 dark:hover:bg-slate-800 rounded-lg transition-all" title="Modifier">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-500">
                                <i class="ti ti-building-store text-4xl block mb-2 opacity-20"></i>
                                Aucune boutique trouvée
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-200 dark:border-slate-800">
            {{ $stores->links('vendor.livewire.tailwind') }}
        </div>
    </div>

    {{-- Modal Create/Edit --}}
    @if($showModal)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showModal', false)"></div>
            <div class="relative w-full max-w-lg glass-card rounded-2xl shadow-2xl z-10 flex flex-col max-h-[90vh]">
                <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between shrink-0">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $selectedStoreId ? 'Modifier la Boutique' : 'Nouvelle Boutique' }}</h2>
                    <button wire:click="$set('showModal', false)" class="text-slate-400 hover:text-slate-900 dark:text-white transition-colors">
                        <i class="ti ti-x text-xl"></i>
                    </button>
                </div>
                
                <div class="p-5 overflow-y-auto space-y-4">
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-400 mb-1.5">Nom de la Boutique *</label>
                            <input wire:model="form.name" type="text" class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-xl px-4 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            @error('form.name') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-400 mb-1.5">Client Propriétaire *</label>
                            <select wire:model="form.client_id" class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-xl px-4 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                <option value="">-- Choisir un client --</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                            @error('form.client_id') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="pt-2 border-t border-slate-200 dark:border-slate-800">
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3"><i class="ti ti-table text-blue-400"></i> Tracking Google Sheets</h3>
                            <label class="block text-xs font-medium text-slate-400 mb-1.5">Lien complet vers le tableau (ex: https://docs.google.com/...)</label>
                            <input wire:model="form.google_sheet_url" type="url" placeholder="Lien partagé Google Sheet" class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-xl px-4 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            @error('form.google_sheet_url') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="pt-2 border-t border-slate-200 dark:border-slate-800">
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3"><i class="ti ti-shopping-cart text-green-400"></i> API Shopify</h3>
                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <label class="block text-xs font-medium text-slate-400 mb-1.5">URL de la boutique (xxxx.myshopify.com)</label>
                                    <input wire:model="form.shopify_shop_url" type="text" class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-xl px-4 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-400 mb-1.5">Token d'accès (shpat_...)</label>
                                    <input wire:model="form.shopify_access_token" type="password" class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-xl px-4 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-5 border-t border-slate-200 dark:border-slate-800 flex gap-3 shrink-0">
                    <button wire:click="$set('showModal', false)" class="flex-1 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 font-medium transition-all">Annuler</button>
                    <button wire:click="save" class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-medium transition-all">Enregistrer</button>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Gérer les Produits --}}
    @if($showProductsModal)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showProductsModal', false)"></div>
            <div class="relative w-full max-w-lg glass-card rounded-2xl shadow-2xl z-10 flex flex-col max-h-[90vh]">
                <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between shrink-0">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Produits de la boutique</h2>
                    <button wire:click="$set('showProductsModal', false)" class="text-slate-400 hover:text-slate-900 dark:text-white transition-colors">
                        <i class="ti ti-x text-xl"></i>
                    </button>
                </div>
                
                <div class="p-5 overflow-y-auto space-y-4 bg-slate-100/30 dark:bg-slate-900/30">
                    <p class="text-sm text-slate-400 mb-3">Sélectionnez les produits qui sont vendus dans cette boutique spécifique.</p>
                    
                    @if($availableProducts->isEmpty())
                        <div class="p-4 border border-slate-200 dark:border-slate-800 rounded-xl text-center">
                            <p class="text-slate-400 text-sm">Ce client n'a aucun produit enregistré dans le système.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 gap-2">
                            @foreach($availableProducts as $product)
                                <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-white dark:bg-slate-900 hover:bg-slate-200 dark:hover:bg-slate-800/50 cursor-pointer transition-colors">
                                    <input type="checkbox" wire:model="selectedProducts" value="{{ $product->id }}" class="w-4 h-4 rounded border-slate-600 text-indigo-600 focus:ring-indigo-600 focus:ring-offset-slate-900 bg-slate-100 dark:bg-slate-800">
                                    <span class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $product->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="p-5 border-t border-slate-200 dark:border-slate-800 flex gap-3 shrink-0">
                    <button wire:click="$set('showProductsModal', false)" class="flex-1 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 font-medium transition-all">Annuler</button>
                    <button wire:click="saveProducts" class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-medium transition-all">Mettre à jour</button>
                </div>
            </div>
        </div>
    @endif
</div>
