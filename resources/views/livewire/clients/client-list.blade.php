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
            <div class="w-11 h-11 rounded-xl bg-indigo-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-users text-xl text-indigo-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Total</p>
                <p class="text-xl font-bold text-slate-900 dark:text-white">{{ $stats['total'] }}</p>
            </div>
        </div>
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-emerald-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-circle-check text-xl text-emerald-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Actifs</p>
                <p class="text-xl font-bold text-slate-900 dark:text-white">{{ $stats['active'] }}</p>
            </div>
        </div>
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-green-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-brand-shopify text-xl text-green-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Shopify</p>
                <p class="text-xl font-bold text-slate-900 dark:text-white">{{ $stats['shopify'] }}</p>
            </div>
        </div>
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-slate-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-user-off text-xl text-slate-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Inactifs</p>
                <p class="text-xl font-bold text-slate-900 dark:text-white">{{ $stats['inactive'] }}</p>
            </div>
        </div>
    </div>

    {{-- Toolbar --}}
    <div class="glass-card rounded-2xl p-5 flex flex-col md:flex-row items-stretch md:items-center gap-4">
        <div class="relative w-full md:w-80">
            <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
            <input wire:model.live.debounce.300ms="search" type="text"
                placeholder="Nom, email, téléphone..."
                class="w-full pl-9 pr-4 py-2 bg-white dark:bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
        </div>

        <select wire:model.live="statusFilter"
            class="w-full md:w-auto bg-white dark:bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
            <option value="">Tous les statuts</option>
            <option value="active">Actif</option>
            <option value="inactive">Inactif</option>
        </select>

        <button wire:click="openCreateModal"
            class="w-full md:w-auto md:ml-auto flex items-center justify-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-all shrink-0">
            <i class="ti ti-plus"></i> Nouveau Client
        </button>
    </div>

    {{-- Grille clients --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($clients as $client)
            @php
                $initials = collect(explode(' ', $client->name))->map(fn($w) => strtoupper($w[0] ?? ''))->take(2)->join('');
                $gradients = ['from-indigo-500 to-blue-500', 'from-purple-500 to-indigo-500', 'from-emerald-500 to-teal-500', 'from-pink-500 to-rose-500', 'from-amber-500 to-orange-500', 'from-sky-500 to-cyan-500'];
                $gradient  = $gradients[$client->id % count($gradients)];
            @endphp
            <div class="glass-card rounded-2xl p-5 hover:border-white/10 transition-all group">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $gradient }} flex items-center justify-center text-slate-900 dark:text-white font-bold text-lg shrink-0 shadow-lg">
                            {{ $initials }}
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900 dark:text-white text-sm leading-tight">{{ $client->name }}</h3>
                            <span class="text-[10px] px-2 py-0.5 rounded-full font-bold mt-0.5 inline-block
                                {{ $client->status === 'active'
                                    ? 'bg-emerald-500/10 text-emerald-400'
                                    : 'bg-slate-500/10 text-slate-400' }}">
                                {{ $client->status === 'active' ? 'Actif' : 'Inactif' }}
                            </span>
                        </div>
                    </div>
                    @if($client->shopify_shop_url)
                        <div class="w-7 h-7 rounded-lg bg-green-500/10 flex items-center justify-center" title="Shopify connecté">
                            <i class="ti ti-brand-shopify text-sm text-green-400"></i>
                        </div>
                    @endif
                </div>

                <div class="space-y-2 mb-4">
                    @if($client->email)
                        <div class="flex items-center gap-2 text-xs text-slate-400">
                            <i class="ti ti-mail text-slate-600 shrink-0"></i>
                            <span class="truncate">{{ $client->email }}</span>
                        </div>
                    @endif
                    @if($client->phone)
                        <div class="flex items-center gap-2 text-xs text-slate-400">
                            <i class="ti ti-phone text-slate-600 shrink-0"></i>
                            <span>{{ $client->phone }}</span>
                        </div>
                    @endif
                    @if($client->address)
                        <div class="flex items-center gap-2 text-xs text-slate-400">
                            <i class="ti ti-map-pin text-slate-600 shrink-0"></i>
                            <span class="truncate">{{ $client->address }}</span>
                        </div>
                    @endif
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-slate-200 dark:border-slate-800">
                    <div class="flex gap-4 text-xs">
                        <span class="text-slate-500">
                            <span class="text-slate-900 dark:text-white font-bold">{{ $client->orders_count }}</span> cmd
                        </span>
                        <span class="text-slate-500">
                            <span class="text-slate-900 dark:text-white font-bold">{{ $client->products_count }}</span> prod.
                        </span>
                    </div>
                    <div class="flex gap-1.5">
                        <button wire:click="viewClient({{ $client->id }})"
                            class="p-1.5 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all" title="Voir">
                            <i class="ti ti-eye text-sm"></i>
                        </button>
                        <button wire:click="editClient({{ $client->id }})"
                            class="p-1.5 text-slate-400 hover:text-indigo-400 hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all" title="Modifier">
                            <i class="ti ti-pencil text-sm"></i>
                        </button>
                        <button wire:click="toggleStatus({{ $client->id }})"
                            class="p-1.5 text-slate-400 hover:text-amber-400 hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all"
                            title="{{ $client->status === 'active' ? 'Désactiver' : 'Activer' }}">
                            <i class="ti ti-{{ $client->status === 'active' ? 'toggle-right' : 'toggle-left' }} text-sm"></i>
                        </button>
                        <button wire:click="deleteClient({{ $client->id }})"
                            wire:confirm="Supprimer ce client ?"
                            class="p-1.5 text-slate-400 hover:text-red-400 hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all" title="Supprimer">
                            <i class="ti ti-trash text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 py-16 text-center text-slate-500">
                <i class="ti ti-users text-5xl block mb-3 opacity-20"></i>
                <p class="text-sm">Aucun client trouvé</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($clients->hasPages())
        <div class="glass-card rounded-xl px-5 py-4 flex items-center justify-between text-xs text-slate-500">
            <span>{{ $clients->firstItem() }}&ndash;{{ $clients->lastItem() }} sur {{ $clients->total() }}</span>
            <div class="flex gap-2">
                @if($clients->onFirstPage())
                    <span class="px-3 py-1.5 rounded-lg bg-slate-200/50 dark:bg-slate-800/50 text-slate-600 cursor-not-allowed">←</span>
                @else
                    <button wire:click="previousPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">←</button>
                @endif
                @if($clients->hasMorePages())
                    <button wire:click="nextPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">→</button>
                @else
                    <span class="px-3 py-1.5 rounded-lg bg-slate-200/50 dark:bg-slate-800/50 text-slate-600 cursor-not-allowed">→</span>
                @endif
            </div>
        </div>
    @endif

    {{-- Modal Créer/Éditer --}}
    @if($showModal)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showModal', false)"></div>
            <div class="relative w-full max-w-xl glass-card rounded-2xl p-6 shadow-2xl z-10 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $selectedClientId ? 'Modifier le client' : 'Nouveau client' }}</h2>
                    <button wire:click="$set('showModal', false)" class="p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Nom *</label>
                            <input wire:model="form.name" type="text"
                                class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            @error('form.name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Email</label>
                            <input wire:model="form.email" type="email"
                                class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            @error('form.email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Téléphone</label>
                            <input wire:model="form.phone" type="text"
                                class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        </div>
                        <div class="col-span-2">
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Adresse</label>
                            <input wire:model="form.address" type="text"
                                class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Statut</label>
                            <select wire:model="form.status"
                                class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                <option value="active">Actif</option>
                                <option value="inactive">Inactif</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <i class="ti ti-brand-shopify text-green-400"></i> Intégration Shopify (optionnel)
                        </p>
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="text-xs font-medium text-slate-400 mb-1.5 block">URL de la boutique</label>
                                <input wire:model="form.shopify_shop_url" type="url"
                                    placeholder="https://ma-boutique.myshopify.com"
                                    class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                @error('form.shopify_shop_url') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="text-xs font-medium text-slate-400 mb-1.5 block">
                                    Token d'accès {{ $selectedClientId ? '(laisser vide pour conserver)' : '' }}
                                </label>
                                <input wire:model="form.shopify_access_token" type="password"
                                    placeholder="{{ $selectedClientId ? '••••••••' : 'shpat_...' }}"
                                    class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button wire:click="$set('showModal', false)"
                        class="flex-1 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 text-sm font-medium transition-all">
                        Annuler
                    </button>
                    <button wire:click="saveClient"
                        class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition-all">
                        {{ $selectedClientId ? 'Mettre à jour' : 'Créer' }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Détail --}}
    @if($showDetailModal && $selectedClient)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showDetailModal', false)"></div>
            <div class="relative w-full max-w-lg glass-card rounded-2xl p-6 shadow-2xl z-10 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $selectedClient->name }}</h2>
                    <button wire:click="$set('showDetailModal', false)" class="p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-6">
                    <div class="bg-slate-100/50 dark:bg-slate-900/50 rounded-xl p-4 text-center">
                        <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $selectedClient->orders_count }}</p>
                        <p class="text-xs text-slate-500">Commandes</p>
                    </div>
                    <div class="bg-slate-100/50 dark:bg-slate-900/50 rounded-xl p-4 text-center">
                        <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $selectedClient->products_count }}</p>
                        <p class="text-xs text-slate-500">Produits</p>
                    </div>
                </div>

                <div class="space-y-2 mb-6">
                    @foreach([['ti-mail', $selectedClient->email], ['ti-phone', $selectedClient->phone], ['ti-map-pin', $selectedClient->address]] as [$icon, $val])
                        @if($val)
                            <div class="flex items-center gap-3 text-sm text-slate-700 dark:text-slate-300 bg-slate-100/30 dark:bg-slate-900/30 rounded-lg px-4 py-2.5">
                                <i class="ti {{ $icon }} text-slate-500"></i> {{ $val }}
                            </div>
                        @endif
                    @endforeach
                    @if($selectedClient->shopify_shop_url)
                        <div class="flex items-center gap-3 text-sm bg-green-500/5 border border-green-500/20 rounded-lg px-4 py-2.5">
                            <i class="ti ti-brand-shopify text-green-400"></i>
                            <span class="text-green-400 text-xs">{{ $selectedClient->shopify_shop_url }}</span>
                        </div>
                    @endif
                </div>

                @if($selectedClient->orders->count())
                    <div>
                        <p class="text-[10px] text-slate-500 uppercase font-bold mb-3">Dernières commandes</p>
                        <div class="space-y-2">
                            @foreach($selectedClient->orders as $order)
                                <div class="flex items-center justify-between bg-slate-100/50 dark:bg-slate-900/50 rounded-xl px-4 py-2.5">
                                    <span class="font-mono text-indigo-400 text-xs font-bold">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    <span class="text-xs text-slate-400">{{ $order->customer_name }}</span>
                                    <span class="text-[10px] text-slate-500">{{ $order->created_at->format('d/m/Y') }}</span>
                                    <span class="text-[10px] font-bold text-slate-700 dark:text-slate-300">{{ $order->status }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <button wire:click="$set('showDetailModal', false)"
                    class="w-full mt-6 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 text-sm font-medium transition-all">
                    Fermer
                </button>
            </div>
        </div>
    @endif

</div>
