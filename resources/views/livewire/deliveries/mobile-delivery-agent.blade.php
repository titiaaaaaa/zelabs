<div class="space-y-4 max-w-lg mx-auto">

    {{-- Flash Notifications --}}
    @if (session('success'))
        <div class="glass-card rounded-2xl p-4 border border-emerald-500/30 bg-emerald-500/10 flex items-center gap-3 animate-fade-in">
            <i class="ti ti-circle-check text-emerald-400 text-2xl shrink-0"></i>
            <span class="text-xs font-bold text-emerald-300">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="glass-card rounded-2xl p-4 border border-red-500/30 bg-red-500/10 flex items-center gap-3 animate-fade-in">
            <i class="ti ti-alert-triangle text-red-400 text-2xl shrink-0"></i>
            <span class="text-xs font-bold text-red-300">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Top KPI Cards --}}
    <div class="grid grid-cols-3 gap-2">
        <div class="glass-card p-3 rounded-2xl text-center border border-slate-200 dark:border-slate-800">
            <div class="text-xs text-slate-400 font-medium">À Livrer</div>
            <div class="text-xl font-black text-amber-500 dark:text-amber-400 mt-0.5">{{ $stats['pending_count'] }}</div>
        </div>
        <div class="glass-card p-3 rounded-2xl text-center border border-slate-200 dark:border-slate-800">
            <div class="text-xs text-slate-400 font-medium">Livrés</div>
            <div class="text-xl font-black text-emerald-500 dark:text-emerald-400 mt-0.5">{{ $stats['delivered_count'] }}</div>
        </div>
        <div class="glass-card p-3 rounded-2xl text-center border border-slate-200 dark:border-slate-800">
            <div class="text-xs text-slate-400 font-medium">Encaissé</div>
            <div class="text-xs font-black text-indigo-500 dark:text-indigo-400 mt-1 truncate">{{ number_format($stats['total_collected'], 0, ',', ' ') }} F</div>
        </div>
    </div>

    {{-- Barre de recherche & Filtres --}}
    <div class="space-y-2">
        <div class="relative">
            <i class="ti ti-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input wire:model.live.debounce.300ms="search" type="text"
                placeholder="Rechercher nom, téléphone, adresse..."
                class="w-full pl-10 pr-4 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 shadow-sm transition-all">
        </div>

        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 no-scrollbar text-xs">
            <button wire:click="selectTab('pending')"
                class="px-3.5 py-1.5 rounded-xl font-semibold whitespace-nowrap transition-all {{ $activeTab === 'pending' ? 'bg-indigo-600 text-white shadow-md' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
                À Livrer ({{ $stats['pending_count'] }})
            </button>
            <button wire:click="selectTab('delivered')"
                class="px-3.5 py-1.5 rounded-xl font-semibold whitespace-nowrap transition-all {{ $activeTab === 'delivered' ? 'bg-emerald-600 text-white shadow-md' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
                Livrés
            </button>
            <button wire:click="selectTab('failed')"
                class="px-3.5 py-1.5 rounded-xl font-semibold whitespace-nowrap transition-all {{ $activeTab === 'failed' ? 'bg-red-600 text-white shadow-md' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
                Échecs
            </button>
            <button wire:click="selectTab('all')"
                class="px-3.5 py-1.5 rounded-xl font-semibold whitespace-nowrap transition-all {{ $activeTab === 'all' ? 'bg-slate-700 text-white shadow-md' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
                Tous
            </button>
        </div>
    </div>

    {{-- Liste des Cartes de Livraison --}}
    <div class="space-y-3">
        @forelse($deliveries as $delivery)
            @php
                $order = $delivery->order;
                $isDone = $delivery->status === \App\Models\Delivery::STATUS_DELIVERED;
                $isFailed = in_array($delivery->status, [\App\Models\Delivery::STATUS_FAILED, \App\Models\Delivery::STATUS_RETURNED]);
            @endphp
            <div class="glass-card rounded-2xl p-4 border transition-all duration-200 {{ $isDone ? 'border-emerald-500/30 bg-emerald-500/5' : ($isFailed ? 'border-red-500/30 bg-red-500/5' : 'border-slate-200 dark:border-slate-800') }}">
                
                {{-- Ref & Badge Statut --}}
                <div class="flex items-center justify-between border-b border-slate-200/60 dark:border-slate-800/60 pb-2.5 mb-3">
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-indigo-500 dark:text-indigo-400 font-bold text-sm">#{{ str_pad($order?->id ?? $delivery->id, 5, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-[10px] text-slate-400">• {{ $delivery->created_at->format('H:i - d/m') }}</span>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold border border-current {{ $isDone ? 'bg-emerald-500/10 text-emerald-400' : ($isFailed ? 'bg-red-500/10 text-red-400' : 'bg-amber-500/10 text-amber-400') }}">
                        {{ $delivery->status }}
                    </span>
                </div>

                {{-- Client & Adresse --}}
                <div class="space-y-2 mb-3">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="font-bold text-slate-900 dark:text-white text-base leading-snug">{{ $order?->customer_name ?? 'Client inconnu' }}</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 flex items-start gap-1 mt-1">
                                <i class="ti ti-map-pin text-indigo-500 shrink-0 text-sm mt-0.5"></i>
                                <span>{{ $order?->customer_address ?? 'Adresse non renseignée' }}</span>
                            </p>
                        </div>
                    </div>

                    {{-- Boutons d'action rapide : Appel 1-clic & GPS Maps --}}
                    <div class="grid grid-cols-2 gap-2 pt-1">
                        @if($order?->customer_phone)
                            <a href="tel:{{ $order->customer_phone }}"
                                class="flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-emerald-500/10 text-emerald-500 border border-emerald-500/20 text-xs font-bold hover:bg-emerald-500/20 transition-all">
                                <i class="ti ti-phone-call text-base"></i>
                                Appeler
                            </a>
                        @endif

                        @if($order?->customer_address)
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($order->customer_address) }}" target="_blank"
                                class="flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-blue-500/10 text-blue-500 border border-blue-500/20 text-xs font-bold hover:bg-blue-500/20 transition-all">
                                <i class="ti ti-navigation text-base"></i>
                                GPS Waze/Maps
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Articles & Montant Total à Encaisser --}}
                <div class="p-3 rounded-xl bg-slate-100/80 dark:bg-slate-900/80 border border-slate-200/80 dark:border-slate-800/80 flex items-center justify-between mb-3">
                    <div class="text-xs space-y-0.5 pr-2">
                        @if($order && $order->items->count())
                            @foreach($order->items as $item)
                                <div class="text-slate-800 dark:text-slate-200 font-medium truncate max-w-[180px]">
                                    {{ $item->product?->name ?? 'Produit' }} <span class="text-indigo-500 font-bold">(x{{ $item->quantity }})</span>
                                </div>
                            @endforeach
                        @else
                            <span class="text-slate-400 italic">Détails articles indéterminés</span>
                        @endif
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">A Encaisser</div>
                        <div class="text-sm font-black text-emerald-600 dark:text-emerald-400">
                            {{ number_format($order?->total ?? $delivery->cod_amount_collected, 0, ',', ' ') }} FCFA
                        </div>
                    </div>
                </div>

                {{-- Motif échec si présent --}}
                @if($delivery->failed_reason)
                    <div class="p-2.5 rounded-xl bg-red-500/10 border border-red-500/20 text-xs text-red-400 flex items-center gap-2 mb-3">
                        <i class="ti ti-alert-circle text-base shrink-0"></i>
                        <span>Motif : {{ $delivery->failed_reason }}</span>
                    </div>
                @endif

                {{-- Boutons Tactiles de Validation 1-Tap --}}
                @if(!$isDone)
                    <div class="grid grid-cols-2 gap-2 pt-1 border-t border-slate-200/60 dark:border-slate-800/60">
                        <button wire:click="markDelivered({{ $delivery->id }})" wire:confirm="Confirmer la livraison et l'encaissement ?"
                            class="py-2.5 px-3 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white text-xs font-extrabold shadow-lg shadow-emerald-500/20 active:scale-95 transition-all flex items-center justify-center gap-1.5">
                            <i class="ti ti-check text-base"></i>
                            Colis Livré
                        </button>
                        
                        <button wire:click="openFailedModal({{ $delivery->id }})"
                            class="py-2.5 px-3 rounded-xl bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold hover:bg-red-500/20 hover:text-red-400 transition-all flex items-center justify-center gap-1.5">
                            <i class="ti ti-x text-base"></i>
                            Échec / Problème
                        </button>
                    </div>
                @endif
            </div>
        @empty
            <div class="glass-card p-10 rounded-2xl text-center text-slate-500 border border-slate-200 dark:border-slate-800">
                <i class="ti ti-truck-off text-4xl block mb-2 opacity-30 text-indigo-400"></i>
                <p class="text-sm font-semibold">Aucune livraison dans cette catégorie</p>
            </div>
        @endforelse
    </div>

    {{-- Modal Motif d'Échec --}}
    @if($showFailedModal)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-3 sm:p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showFailedModal', false)"></div>
            <div class="relative w-full max-w-md glass-card rounded-2xl p-4 sm:p-6 shadow-2xl z-10 animate-fade-in border border-slate-200 dark:border-slate-800 my-auto">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <i class="ti ti-alert-triangle text-amber-500 text-xl"></i>
                        Signaler un problème
                    </h3>
                    <button wire:click="$set('showFailedModal', false)" class="p-1 text-slate-400 hover:text-white">
                        <i class="ti ti-x text-xl"></i>
                    </button>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-semibold text-slate-400 mb-2 block">Motif de non-livraison</label>
                        <select wire:model.live="failedReason" class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-xs rounded-xl p-3 focus:ring-2 focus:ring-indigo-500">
                            <option value="Client absent">Client absent au rendez-vous</option>
                            <option value="Numéro injoignable">Téléphone injoignable / éteint</option>
                            <option value="Refus du colis">Refus du colis par le client</option>
                            <option value="Adresse erronée">Adresse introuvable / erronée</option>
                            <option value="Autre">Autre raison...</option>
                        </select>
                    </div>

                    @if($failedReason === 'Autre')
                        <div>
                            <input wire:model="customReason" type="text" placeholder="Préciser la raison..."
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-xs rounded-xl p-3 focus:ring-2 focus:ring-indigo-500">
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-2 pt-2">
                        <button wire:click="$set('showFailedModal', false)" class="py-2.5 rounded-xl bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold">
                            Annuler
                        </button>
                        <button wire:click="confirmFailedDelivery" class="py-2.5 rounded-xl bg-red-600 text-white text-xs font-bold shadow-lg shadow-red-500/20">
                            Confirmer Échec
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
