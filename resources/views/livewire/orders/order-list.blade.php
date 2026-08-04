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
            <div class="w-11 h-11 rounded-xl bg-amber-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-inbox text-xl text-amber-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Total</p>
                <p class="text-xl font-bold text-slate-900 dark:text-white">{{ number_format($stats['total']) }}</p>
            </div>
        </div>
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-indigo-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-loader text-xl text-indigo-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">En cours</p>
                <p class="text-xl font-bold text-slate-900 dark:text-white">{{ number_format($stats['active']) }}</p>
            </div>
        </div>
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-emerald-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-circle-check text-xl text-emerald-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Livrées</p>
                <p class="text-xl font-bold text-slate-900 dark:text-white">{{ number_format($stats['delivered']) }}</p>
            </div>
        </div>
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-blue-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-sparkles text-xl text-blue-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Nouvelles</p>
                <p class="text-xl font-bold text-slate-900 dark:text-white">{{ number_format($stats['new']) }}</p>
            </div>
        </div>
    </div>

    {{-- Tableau principal --}}
    <div class="glass-card rounded-2xl overflow-hidden">
        {{-- Header toolbar --}}
        <div class="p-4 md:p-5 border-b border-slate-200 dark:border-slate-800 flex flex-col md:flex-row items-stretch md:items-center gap-3 md:gap-4">
            <div class="relative w-full md:w-80">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
                <input wire:model.live.debounce.300ms="search" type="text"
                    placeholder="Nom, téléphone, ID..."
                    class="w-full pl-9 pr-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
            </div>

            <div class="grid grid-cols-2 md:flex items-center gap-3 w-full md:w-auto">
                <select wire:model.live="statusFilter"
                    class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    <option value="">Tous les statuts</option>
                    @foreach($statuses as $s)
                        <option value="{{ $s }}">{{ $s }}</option>
                    @endforeach
                </select>

                <select wire:model.live="clientFilter"
                    class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    <option value="">Tous les clients</option>
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100/50 dark:bg-slate-900/50">
                        <th class="px-5 py-3">Référence</th>
                        <th class="px-5 py-3">Client / Contact</th>
                        <th class="px-5 py-3">Ville</th>
                        <th class="px-5 py-3">Articles</th>
                        <th class="px-5 py-3">Date</th>
                        <th class="px-5 py-3">Statut</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-100/80 dark:hover:bg-slate-800/30 transition-colors">
                            <td class="px-5 py-3 font-mono text-indigo-400 font-bold">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-5 py-3">
                                <div class="font-medium text-slate-900 dark:text-white">{{ $order->customer_name }}</div>
                                <div class="text-slate-500 text-[10px]">{{ $order->customer_phone }}</div>
                            </td>
                            <td class="px-5 py-3 text-slate-400">{{ $order->customer_city }}</td>
                            <td class="px-5 py-3">
                                <span class="text-slate-300">{{ $order->items_count ?? $order->items->count() }} art.</span>
                            </td>
                            <td class="px-5 py-3 text-slate-500">{{ $order->created_at->format('d/m/Y') }}</td>
                            <td class="px-5 py-3">
                                <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold {{ $this->getStatusColor($order->status) }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button wire:click="viewOrder({{ $order->id }})"
                                        class="p-1.5 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all" title="Voir">
                                        <i class="ti ti-eye text-sm"></i>
                                    </button>
                                    @if(!auth()->user()->isClient())
                                        <button wire:click="editOrder({{ $order->id }})"
                                            class="p-1.5 text-slate-400 hover:text-indigo-400 hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all" title="Modifier">
                                            <i class="ti ti-pencil text-sm"></i>
                                        </button>
                                        <button wire:click="deleteOrder({{ $order->id }})"
                                            wire:confirm="Supprimer cette commande ?"
                                            class="p-1.5 text-slate-400 hover:text-red-400 hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all" title="Supprimer">
                                            <i class="ti ti-trash text-sm"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-500">
                                <i class="ti ti-inbox text-4xl block mb-2 opacity-30"></i>
                                Aucune commande trouvée
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($orders->hasPages())
            <div class="px-5 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
                <span>{{ $orders->firstItem() }}&ndash;{{ $orders->lastItem() }} sur {{ $orders->total() }}</span>
                <div class="flex gap-2">
                    @if($orders->onFirstPage())
                        <span class="px-3 py-1.5 rounded-lg bg-slate-200/50 dark:bg-slate-800/50 text-slate-600 cursor-not-allowed">←</span>
                    @else
                        <button wire:click="previousPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">←</button>
                    @endif
                    @if($orders->hasMorePages())
                        <button wire:click="nextPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">→</button>
                    @else
                        <span class="px-3 py-1.5 rounded-lg bg-slate-200/50 dark:bg-slate-800/50 text-slate-600 cursor-not-allowed">→</span>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- Modal Créer/Éditer --}}
    @if($showModal)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showModal', false)"></div>
            <div class="relative w-full max-w-2xl glass-card rounded-2xl p-6 shadow-2xl z-10 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                        {{ $selectedOrderId ? 'Modifier la commande' : 'Nouvelle commande' }}
                    </h2>
                    <button wire:click="$set('showModal', false)" class="p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Client marchand *</label>
                        <select wire:model="form.client_id"
                            class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            <option value="">Sélectionner un client</option>
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('form.client_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Nom du destinataire *</label>
                        <input wire:model="form.customer_name" type="text"
                            class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        @error('form.customer_name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Téléphone *</label>
                        <input wire:model="form.customer_phone" type="text"
                            class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        @error('form.customer_phone') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Ville *</label>
                        <input wire:model="form.customer_city" type="text"
                            class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        @error('form.customer_city') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Pays *</label>
                        <input wire:model="form.customer_country" type="text"
                            class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        @error('form.customer_country') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Adresse</label>
                        <input wire:model="form.customer_address" type="text"
                            class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Statut</label>
                        <select wire:model="form.status"
                            class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            @foreach($statuses as $s)
                                <option value="{{ $s }}">{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Notes</label>
                        <textarea wire:model="form.notes" rows="2"
                            class="w-full bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none resize-none"></textarea>
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button wire:click="$set('showModal', false)"
                        class="flex-1 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 text-sm font-medium transition-all">
                        Annuler
                    </button>
                    <button wire:click="saveOrder"
                        class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition-all">
                        {{ $selectedOrderId ? 'Mettre à jour' : 'Créer la commande' }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Détail --}}
    @if($showDetailModal && $selectedOrder)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showDetailModal', false)"></div>
            <div class="relative w-full max-w-2xl glass-card rounded-2xl p-6 shadow-2xl z-10 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Commande #{{ str_pad($selectedOrder->id, 5, '0', STR_PAD_LEFT) }}</h2>
                        <p class="text-xs text-slate-500">{{ $selectedOrder->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full border text-xs font-bold {{ $this->getStatusColor($selectedOrder->status) }}">
                        {{ $selectedOrder->status }}
                    </span>
                    <button wire:click="$set('showDetailModal', false)" class="ml-2 p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-slate-100/50 dark:bg-slate-900/50 rounded-xl p-4">
                        <p class="text-[10px] text-slate-500 uppercase font-bold mb-2">Destinataire</p>
                        <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $selectedOrder->customer_name }}</p>
                        <p class="text-xs text-slate-400">{{ $selectedOrder->customer_phone }}</p>
                        <p class="text-xs text-slate-400">{{ $selectedOrder->customer_address }}</p>
                        <p class="text-xs text-slate-400">{{ $selectedOrder->customer_city }}, {{ $selectedOrder->customer_country }}</p>
                    </div>
                    <div class="bg-slate-100/50 dark:bg-slate-900/50 rounded-xl p-4">
                        <p class="text-[10px] text-slate-500 uppercase font-bold mb-2">Client marchand</p>
                        <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $selectedOrder->client?->name }}</p>
                        @if($selectedOrder->notes)
                            <p class="text-[10px] text-slate-500 uppercase font-bold mt-3 mb-1">Notes</p>
                            <p class="text-xs text-slate-400">{{ $selectedOrder->notes }}</p>
                        @endif
                    </div>
                </div>

                @if($selectedOrder->items->count())
                    <div class="mb-6">
                        <p class="text-[10px] text-slate-500 uppercase font-bold mb-3">Articles commandés</p>
                        <div class="space-y-2">
                            @foreach($selectedOrder->items as $item)
                                <div class="flex items-center justify-between bg-slate-100/50 dark:bg-slate-900/50 rounded-xl px-4 py-3">
                                    <div>
                                        <p class="text-sm font-medium text-slate-900 dark:text-white">{{ $item->product?->name ?? 'Produit supprimé' }}</p>
                                        <p class="text-xs text-slate-500">SKU: {{ $item->product?->sku ?? 'N/A' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-bold text-slate-900 dark:text-white">×{{ $item->quantity }}</p>
                                        <p class="text-xs text-slate-400">{{ number_format($item->price, 0, ',', ' ') }} FCFA</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mb-6">
                    <p class="text-[10px] text-slate-500 uppercase font-bold mb-2">Changer le statut</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($statuses as $s)
                            <button wire:click="updateStatus({{ $selectedOrder->id }}, '{{ $s }}')"
                                class="px-3 py-1 rounded-full border text-[10px] font-bold transition-all
                                    {{ $selectedOrder->status === $s ? $this->getStatusColor($s) : 'border-slate-700 text-slate-500 hover:border-slate-600 hover:text-slate-300' }}">
                                {{ $s }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <button wire:click="$set('showDetailModal', false)"
                    class="w-full py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 text-sm font-medium transition-all">
                    Fermer
                </button>
            </div>
        </div>
    @endif

</div>
