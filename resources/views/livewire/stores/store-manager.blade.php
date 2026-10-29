<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-slate-400 mt-1">Gérez les boutiques de vos clients, leurs produits et connexions Shopify.</p>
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

    @if(session('error'))
        <div class="glass-card rounded-xl px-4 py-3 flex items-center gap-3 border border-red-500/20">
            <i class="ti ti-alert-circle text-red-400 text-xl"></i>
            <span class="text-sm text-red-400">{{ session('error') }}</span>
        </div>
    @endif

    @if($connectionMessage)
        <div class="glass-card rounded-xl px-4 py-3 flex items-center gap-3 border {{ $connectionOk ? 'border-emerald-500/20' : 'border-red-500/20' }}">
            <i class="ti {{ $connectionOk ? 'ti-circle-check text-emerald-400' : 'ti-alert-circle text-red-400' }} text-xl"></i>
            <span class="text-sm {{ $connectionOk ? 'text-emerald-400' : 'text-red-400' }}">{{ $connectionMessage }}</span>
        </div>
    @endif

    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <div class="relative w-full max-w-md">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Rechercher par nom de boutique ou client..."
                    class="w-full pl-9 pr-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
            </div>
        </div>

        {{-- Desktop Table View --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100/50 dark:bg-slate-900/50">
                        <th class="px-5 py-3">Boutique</th>
                        <th class="px-5 py-3">Client</th>
                        <th class="px-5 py-3">Intégrations</th>
                        <th class="px-5 py-3 text-center">Produits</th>
                        <th class="px-5 py-3 text-center whitespace-nowrap">Statut</th>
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
                                    @if($store->shopify_shop_url && $store->shopify_access_token)
                                        <span class="px-2 py-1 bg-green-500/10 text-green-400 rounded text-xs border border-green-500/20 flex items-center gap-1 whitespace-nowrap" title="Shopify Connecté">
                                            <i class="ti ti-check"></i> Shopify
                                        </span>
                                    @elseif($store->shopify_shop_url)
                                        <span class="px-2 py-1 bg-yellow-500/10 text-yellow-400 rounded text-xs border border-yellow-500/20 flex items-center gap-1 whitespace-nowrap" title="Shopify Non Connecté">
                                            <i class="ti ti-alert-triangle"></i> Shopify
                                        </span>
                                    @endif
                                    @if($store->google_sheet_url)
                                        <span class="px-2 py-1 bg-blue-500/10 text-blue-400 rounded text-xs border border-blue-500/20 whitespace-nowrap" title="Google Sheet Configuré">Google Sheets</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3 text-center">
                                <button wire:click="manageProducts({{ $store->id }})" class="text-indigo-400 hover:text-indigo-300 transition-colors text-xs font-medium flex items-center justify-center gap-1 mx-auto">
                                    <i class="ti ti-box"></i> {{ $store->products_count }}
                                </button>
                            </td>
                            <td class="px-5 py-3 text-center whitespace-nowrap">
                                <button wire:click="toggleStatus({{ $store->id }})" class="w-10 h-5 rounded-full relative transition-colors focus:outline-none {{ $store->is_active ? 'bg-emerald-500' : 'bg-slate-700' }}">
                                    <span class="absolute top-0.5 left-0.5 bg-white w-4 h-4 rounded-full transition-transform {{ $store->is_active ? 'translate-x-5' : '' }}"></span>
                                </button>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button wire:click="edit({{ $store->id }})" class="p-1.5 text-slate-400 hover:text-indigo-400 hover:bg-slate-200 dark:hover:bg-slate-800 rounded-lg transition-all" title="Modifier">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                    <button wire:click="deleteStore({{ $store->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer cette boutique ?" class="p-1.5 text-slate-400 hover:text-red-400 hover:bg-slate-200 dark:hover:bg-slate-800 rounded-lg transition-all" title="Supprimer">
                                        <i class="ti ti-trash"></i>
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

        {{-- Mobile Cards View --}}
        <div class="block md:hidden divide-y divide-slate-200 dark:divide-slate-800">
            @forelse($stores as $store)
                <div class="p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-bold text-slate-900 dark:text-white text-base">{{ $store->name }}</h4>
                            <p class="text-xs text-slate-400 flex items-center gap-1 mt-0.5">
                                <i class="ti ti-user"></i> {{ $store->client->name }}
                            </p>
                        </div>
                        <button wire:click="toggleStatus({{ $store->id }})" class="w-10 h-5 rounded-full relative transition-colors focus:outline-none {{ $store->is_active ? 'bg-emerald-500' : 'bg-slate-700' }}">
                            <span class="absolute top-0.5 left-0.5 bg-white w-4 h-4 rounded-full transition-transform {{ $store->is_active ? 'translate-x-5' : '' }}"></span>
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-100 dark:border-slate-800/60">
                        <div class="flex items-center gap-1.5">
                            @if($store->shopify_shop_url && $store->shopify_access_token)
                                <span class="px-2 py-0.5 bg-emerald-500/10 text-emerald-400 rounded text-xs border border-emerald-500/20 font-medium">
                                    ✓ Shopify Connecté
                                </span>
                            @elseif($store->shopify_shop_url)
                                <span class="px-2 py-0.5 bg-amber-500/10 text-amber-400 rounded text-xs border border-amber-500/20 font-medium">
                                    ⚠️ Incomplet
                                </span>
                            @endif
                            @if($store->google_sheet_url)
                                <span class="px-2 py-0.5 bg-blue-500/10 text-blue-400 rounded text-xs border border-blue-500/20 font-medium">
                                    Sheets
                                </span>
                            @endif
                        </div>

                        <button wire:click="manageProducts({{ $store->id }})" class="px-2.5 py-1 bg-indigo-500/10 text-indigo-400 rounded-lg text-xs font-medium flex items-center gap-1 border border-indigo-500/20">
                            <i class="ti ti-box"></i> {{ $store->products_count }} produit(s)
                        </button>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button wire:click="edit({{ $store->id }})" class="flex-1 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-slate-700 dark:text-slate-300 rounded-xl text-xs font-medium flex items-center justify-center gap-1">
                            <i class="ti ti-edit"></i> Modifier
                        </button>
                        <button wire:click="deleteStore({{ $store->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer cette boutique ?" class="py-2 px-3 bg-red-500/10 text-red-400 rounded-xl text-xs font-medium flex items-center justify-center gap-1">
                            <i class="ti ti-trash"></i>
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-slate-500">
                    <i class="ti ti-building-store text-4xl block mb-2 opacity-20"></i>
                    Aucune boutique trouvée
                </div>
            @endforelse
        </div>

        <div class="p-4 border-t border-slate-200 dark:border-slate-800">
            {{ $stores->links('vendor.livewire.tailwind') }}
        </div>
    </div>

    {{-- Modal Create/Edit --}}
    @if($showModal)
        <div x-data="{ open: true }"
             x-show="open"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[100] flex items-center justify-center p-3 sm:p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm"
                 @click="open = false; $wire.set('showModal', false)"></div>
            <div class="relative w-full max-w-lg glass-card rounded-2xl shadow-2xl z-10 flex flex-col max-h-[85vh] sm:max-h-[90vh] my-auto overflow-hidden">
                <form wire:submit.prevent="save" class="flex flex-col flex-1 overflow-hidden">
                    <div class="p-4 sm:p-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between shrink-0">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $selectedStoreId ? 'Modifier la Boutique' : 'Nouvelle Boutique' }}</h2>
                        <button type="button" @click="open = false; $wire.set('showModal', false)" class="text-slate-400 hover:text-slate-900 dark:text-white transition-colors">
                            <i class="ti ti-x text-xl"></i>
                        </button>
                    </div>
                    
                    <div class="p-4 sm:p-5 overflow-y-auto space-y-4">
                        @if($errors->has('shopify_connection'))
                            <div class="p-3 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-xs flex items-center gap-2">
                                <i class="ti ti-alert-circle text-base shrink-0"></i>
                                <span>{{ $errors->first('shopify_connection') }}</span>
                            </div>
                        @endif

                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-slate-400 mb-1.5">Nom de la Boutique *</label>
                                <input wire:model="form.name" type="text" class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-xl px-4 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                @error('form.name') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            @if(auth()->user()->isAdmin())
                                <div>
                                    <label class="block text-xs font-medium text-slate-400 mb-1.5">Client Propriétaire *</label>
                                    <select wire:model="form.client_id" class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-xl px-4 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                        <option value="">-- Choisir un client --</option>
                                        @foreach($clients as $client)
                                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('form.client_id') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            @endif

                            <div class="pt-2 border-t border-slate-200 dark:border-slate-800">
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3 flex items-center gap-2">
                                    <i class="ti ti-shopping-cart text-green-400"></i> Connexion Shopify
                                </h3>

                                {{-- Statut connexion actuelle --}}
                                @if($selectedStoreId && $form['shopify_shop_url'] && $form['shopify_access_token'])
                                    <div class="flex items-center gap-2 mb-3 p-2.5 rounded-xl bg-emerald-500/10 border border-emerald-500/20">
                                        <i class="ti ti-circle-check text-emerald-400 text-base shrink-0"></i>
                                        <div class="min-w-0">
                                            <p class="text-xs font-semibold text-emerald-400">Boutique connectée</p>
                                            <p class="text-xs text-slate-400 truncate">{{ $form['shopify_shop_url'] }}</p>
                                        </div>
                                    </div>
                                @endif

                                {{-- ── Méthode 1 : OAuth 1-Clic ── --}}
                                @if(config('services.shopify.client_id'))
                                    <div x-data="{ shopDomain: '{{ $form['shopify_shop_url'] ?? '' }}' }" class="space-y-2 mb-3">
                                        <label class="block text-xs font-medium text-slate-400 mb-1.5">
                                            Domaine de la boutique
                                        </label>
                                        <div class="flex gap-2">
                                            <input
                                                x-model="shopDomain"
                                                wire:model="form.shopify_shop_url"
                                                type="text"
                                                placeholder="mon-magasin.myshopify.com"
                                                class="flex-1 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-xl px-4 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none min-w-0"
                                            >
                                        </div>
                                        <p class="text-xs text-slate-500">Entrez uniquement le sous-domaine, ex: <em>mon-magasin</em></p>

                                        {{-- Bouton principal OAuth --}}
                                        <a
                                            :href="shopDomain ? '{{ route('shopify.connect') }}?shop=' + shopDomain.trim() + '{{ $selectedStoreId ? '&store_id=' . $selectedStoreId : '' }}{{ (!$selectedStoreId && auth()->user()->isAdmin()) ? '&client_id=' : '' }}' + ({{ !$selectedStoreId && auth()->user()->isAdmin() ? 'document.querySelector(\'[wire\\\\:model=\\"form.client_id\\"]\')?.value || \'\'': '\'\''}}) : '#'"
                                            @click="if (!shopDomain.trim()) { $event.preventDefault(); alert('Veuillez entrer le domaine de votre boutique Shopify.'); }"
                                            class="w-full flex items-center justify-center gap-2.5 py-2.5 px-4 rounded-xl font-semibold text-sm transition-all duration-200
                                                   bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-500 hover:to-emerald-500
                                                   text-white shadow-lg shadow-green-900/30 hover:shadow-green-900/50 hover:-translate-y-0.5 active:translate-y-0"
                                        >
                                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M15.337 23.979l.642-.198-4.1-13.22-5.025 1.558.642.198 4.1 13.22 3.741-1.558z"/>
                                                <path d="M20.43 5.56a.293.293 0 00-.258-.04l-2.056.638a4.553 4.553 0 00-3.119-1.9l-.416-2.71A.3.3 0 0014.289 1.3c-.083.005-2.097.415-2.097.415a.3.3 0 00-.248.323l.19 1.32a9.175 9.175 0 00-3.547 1.45L7.22 4.317a.3.3 0 00-.358.228L5.705 8.93a.3.3 0 00.198.359l1.023.316a8.82 8.82 0 00-.277 2.25c0 4.74 3.86 8.6 8.6 8.6 4.741 0 8.6-3.86 8.6-8.6 0-2.83-1.377-5.35-3.419-6.295zM15.25 18.434c-3.839 0-6.95-3.11-6.95-6.95 0-3.839 3.111-6.95 6.95-6.95s6.95 3.111 6.95 6.95c0 3.84-3.111 6.95-6.95 6.95z"/>
                                            </svg>
                                            {{ ($selectedStoreId && $form['shopify_access_token']) ? 'Reconnecter avec Shopify' : 'Connecter avec Shopify' }}
                                            <i class="ti ti-external-link text-xs opacity-70"></i>
                                        </a>
                                        <p class="text-center text-xs text-slate-500">
                                            Vous serez redirigé vers Shopify pour autoriser l'accès en 1 clic.
                                        </p>
                                    </div>

                                    {{-- Séparateur avec option manuelle --}}
                                    @if(auth()->user()->isAdmin())
                                        <div x-data="{ showManual: false }" class="border-t border-slate-200 dark:border-slate-800 pt-3">
                                            <button type="button" @click="showManual = !showManual"
                                                class="flex items-center gap-1.5 text-xs text-slate-500 hover:text-slate-400 transition-colors w-full">
                                                <i class="ti ti-settings-2 text-sm"></i>
                                                <span x-text="showManual ? 'Masquer la saisie manuelle' : 'Saisie manuelle du token (admin)'"></span>
                                                <i class="ti ml-auto" :class="showManual ? 'ti-chevron-up' : 'ti-chevron-down'"></i>
                                            </button>
                                            <div x-show="showManual" x-collapse class="mt-3 space-y-3">
                                                <div>
                                                    <label class="block text-xs font-medium text-slate-400 mb-1.5">Jeton d'accès Admin (shpat_...)</label>
                                                    <textarea wire:model="form.shopify_access_token" rows="3"
                                                        placeholder="shpat_xxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
                                                        class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-xs rounded-xl px-4 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none font-mono"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                @else
                                    {{-- Fallback : OAuth non configuré, afficher les champs manuels --}}
                                    <div class="p-3 rounded-xl bg-amber-500/10 border border-amber-500/20 mb-3">
                                        <p class="text-xs text-amber-400 flex items-center gap-2">
                                            <i class="ti ti-info-circle shrink-0"></i>
                                            La connexion automatique n'est pas configurée. Saisissez vos identifiants manuellement ou contactez l'administrateur.
                                        </p>
                                    </div>
                                    <div class="space-y-3">
                                        <div>
                                            <label class="block text-xs font-medium text-slate-400 mb-1.5">URL de la boutique</label>
                                            <input wire:model="form.shopify_shop_url" type="text" placeholder="mon-magasin.myshopify.com"
                                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-xl px-4 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-400 mb-1.5">Jeton d'accès de l'API Admin</label>
                                            <textarea wire:model="form.shopify_access_token" rows="3" placeholder="shpat_xxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
                                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-xl px-4 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none font-mono"></textarea>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="pt-2 border-t border-slate-200 dark:border-slate-800">
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3 flex items-center gap-2">
                                    <i class="ti ti-table text-blue-400"></i> Tracking Google Sheets
                                </h3>
                                <label class="block text-xs font-medium text-slate-400 mb-1.5">Lien complet vers le tableau (optionnel)</label>
                                <input wire:model="form.google_sheet_url" type="url" placeholder="https://docs.google.com/spreadsheets/d/..." class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-xl px-4 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                @error('form.google_sheet_url') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="p-4 sm:p-5 border-t border-slate-200 dark:border-slate-800 flex gap-3 shrink-0">
                        <button type="button" @click="open = false; $wire.set('showModal', false)" class="flex-1 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 font-medium transition-all">Annuler</button>
                        <button type="submit" wire:loading.attr="disabled" class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-medium transition-all flex items-center justify-center gap-2 disabled:opacity-50">
                            <span wire:loading.remove>{{ $selectedStoreId ? 'Mettre à jour' : 'Créer et connecter' }}</span>
                            <span wire:loading class="flex items-center gap-2">
                                <i class="ti ti-loader animate-spin"></i> Traitement...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal Gérer les Produits --}}
    @if($showProductsModal)
        <div x-data="{ open: true }"
             x-show="open"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[100] flex items-center justify-center p-3 sm:p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm"
                 @click="open = false; $wire.set('showProductsModal', false)"></div>
            <div class="relative w-full max-w-lg glass-card rounded-2xl shadow-2xl z-10 flex flex-col max-h-[85vh] sm:max-h-[90vh] my-auto overflow-hidden">
                <form wire:submit.prevent="saveProducts" class="flex flex-col flex-1 overflow-hidden">
                    <div class="p-4 sm:p-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between shrink-0">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Produits de la boutique</h2>
                        <button type="button" @click="open = false; $wire.set('showProductsModal', false)" class="text-slate-400 hover:text-slate-900 dark:text-white transition-colors">
                            <i class="ti ti-x text-xl"></i>
                        </button>
                    </div>
                    
                    <div class="p-4 sm:p-5 overflow-y-auto space-y-4 bg-slate-100/30 dark:bg-slate-900/30">
                        <p class="text-sm text-slate-400 mb-3">Sélectionnez les produits qui sont vendus dans cette boutique spécifique.</p>
                        
                        @if($availableProducts->isEmpty())
                            <div class="p-4 border border-slate-200 dark:border-slate-800 rounded-xl text-center">
                                <p class="text-slate-400 text-sm">Ce client n'a aucun produit enregistré dans le système.</p>
                            </div>
                        @else
                            <div class="grid grid-cols-1 gap-2">
                                @foreach($availableProducts as $product)
                                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 hover:bg-slate-200 dark:hover:bg-slate-800/50 cursor-pointer transition-colors">
                                        <input type="checkbox" wire:model="selectedProducts" value="{{ $product->id }}" class="w-4 h-4 rounded border-slate-600 text-indigo-600 focus:ring-indigo-600 focus:ring-offset-slate-900 bg-slate-100 dark:bg-slate-800">
                                        <span class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $product->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="p-4 sm:p-5 border-t border-slate-200 dark:border-slate-800 flex gap-3 shrink-0">
                        <button type="button" @click="open = false; $wire.set('showProductsModal', false)" class="flex-1 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 font-medium transition-all">Annuler</button>
                        <button type="submit" wire:loading.attr="disabled" class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-medium transition-all flex items-center justify-center gap-2 disabled:opacity-50">
                            <span wire:loading.remove>Mettre à jour</span>
                            <span wire:loading class="flex items-center gap-2">
                                <i class="ti ti-loader animate-spin"></i> Traitement...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
