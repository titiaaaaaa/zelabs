<div class="space-y-6" wire:poll.15s.visible>

    @if(session('success'))
        <div class="glass-card rounded-xl px-4 py-3 flex items-center gap-3 border border-emerald-500/20">
            <i class="ti ti-circle-check text-emerald-400 text-xl"></i>
            <span class="text-sm text-emerald-400">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="glass-card rounded-xl px-4 py-3 flex items-center gap-3 border border-red-500/20">
            <i class="ti ti-alert-triangle text-red-400 text-xl"></i>
            <span class="text-sm text-red-400">{!! session('error') !!}</span>
        </div>
    @endif

    {{-- Commandes prêtes à être récupérées --}}
    <div class="glass-card rounded-2xl overflow-hidden border border-amber-500/10">
        <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex items-center gap-3">
            <span class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></span>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                Commandes à assigner ({{ $pendingOrders->total() }})
            </h3>
            <span class="text-xs text-slate-500">Confirmées ou préparées — en attente d'un livreur</span>
        </div>

        <div class="overflow-hidden">
            <table class="w-full text-left border-collapse block md:table">
                <thead class="hidden md:table-header-group">
                    <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100/50 dark:bg-slate-900/50 block md:table-row">
                        <th class="px-5 py-3 block md:table-cell">Référence</th>
                        <th class="px-5 py-3 block md:table-cell">Client</th>
                        <th class="px-5 py-3 block md:table-cell">Destinataire</th>
                        <th class="px-5 py-3 block md:table-cell">Produits</th>
                        <th class="px-5 py-3 block md:table-cell">Statut</th>
                        <th class="px-5 py-3 text-right block md:table-cell">Action</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800 block md:table-row-group">
                    @forelse($pendingOrders as $order)
                        <tr class="hover:bg-slate-100/80 dark:hover:bg-slate-800/30 transition-colors block md:table-row p-4 md:p-0">
                            <td class="md:px-5 md:py-3 py-1 font-mono text-indigo-400 font-bold block md:table-cell">
                                <div class="flex items-center justify-between md:block">
                                    <span class="md:hidden text-xs text-slate-400 font-normal uppercase">Réf:</span>
                                    <span>#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                                </div>
                            </td>
                            <td class="md:px-5 md:py-3 py-1 text-slate-500 dark:text-slate-400 block md:table-cell">
                                <div class="flex items-center justify-between md:block">
                                    <span class="md:hidden text-xs text-slate-400 font-normal uppercase">Client:</span>
                                    <span>{{ $order->client?->name }}</span>
                                </div>
                            </td>
                            <td class="md:px-5 md:py-3 py-2 text-slate-900 dark:text-white font-medium block md:table-cell border-t border-b border-slate-100 dark:border-slate-800/50 md:border-0 my-2 md:my-0">
                                <span class="md:hidden text-xs text-slate-400 font-normal uppercase block mb-1">Destinataire:</span>
                                {{ $order->customer_name }} <span class="text-slate-500 font-normal ml-1">({{ $order->customer_city }})</span>
                            </td>
                            <td class="md:px-5 md:py-3 py-2 block md:table-cell">
                                <span class="md:hidden text-xs text-slate-400 font-normal uppercase block mb-1">Produits:</span>
                                <div class="bg-slate-50 dark:bg-slate-800/30 p-2 md:p-0 rounded-lg md:bg-transparent">
                                    @foreach($order->items as $item)
                                        <div class="text-slate-600 dark:text-slate-400 font-medium">{{ $item->quantity }}x {{ $item->product?->name }}</div>
                                    @endforeach
                                </div>
                            </td>
                            <td class="md:px-5 md:py-3 py-1 block md:table-cell">
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-[10px] font-bold
                                    {{ $order->status === 'Préparée' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-amber-500/20 text-amber-400' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $order->status === 'Préparée' ? 'bg-emerald-400' : 'bg-amber-400' }}"></span>
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="md:px-5 md:py-3 py-2 text-right block md:table-cell mt-3 md:mt-0">
                                <button wire:click="openOrderAssignModal({{ $order->id }})"
                                    class="flex items-center justify-center gap-1.5 w-full md:w-auto px-4 py-2 md:px-3 md:py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-all ml-auto">
                                    <i class="ti ti-user-check text-xs"></i> Assigner livreur
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr class="block md:table-row">
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500 block md:table-cell">
                                <i class="ti ti-package-off text-3xl block mb-2 opacity-30"></i>
                                Aucune commande en attente d'un livreur.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pendingOrders->hasPages())
            <div class="px-5 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
                <span>{{ $pendingOrders->firstItem() }}–{{ $pendingOrders->lastItem() }} sur {{ $pendingOrders->total() }}</span>
                <div class="flex gap-2">
                    @if(!$pendingOrders->onFirstPage())
                        <button wire:click="previousPage('page1')" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">←</button>
                    @endif
                    @if($pendingOrders->hasMorePages())
                        <button wire:click="nextPage('page1')" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">→</button>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- Commandes assignées / en cours / livrées --}}
    <div class="glass-card rounded-2xl overflow-hidden mt-6">
        <div class="p-4 md:p-5 border-b border-slate-200 dark:border-slate-800 flex flex-col md:flex-row items-center gap-3 md:gap-4">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white w-full md:w-auto">
                Commandes Assignées aux Livreurs
            </h3>
            <div class="w-full md:w-auto flex flex-col sm:flex-row gap-3 ml-auto">
                <div class="relative w-full sm:w-64 md:w-72">
                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
                    <input wire:model.live.debounce.300ms="search" type="text"
                        placeholder="Rechercher client, téléphone..."
                        class="w-full pl-9 pr-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
                </div>
                <select wire:model.live="agentFilter"
                    class="w-full sm:w-auto bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    <option value="">Tous les livreurs</option>
                    @foreach($deliveryAgents as $agent)
                        <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="overflow-hidden">
            {{-- VUE MOBILE : cartes --}}
            <div class="md:hidden divide-y divide-slate-200 dark:divide-slate-700">
                @forelse($assignedOrders as $order)
                    <div class="p-4 space-y-2 bg-white dark:bg-midnight-950 hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-indigo-400 font-bold text-xs">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full
                                {{ $order->status === 'Livrée' ? 'bg-emerald-500/20 text-emerald-400' : ($order->status === 'En livraison' ? 'bg-blue-500/20 text-blue-400' : 'bg-slate-200 dark:bg-slate-700 text-slate-500') }}">
                                {{ $order->status }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-md bg-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold text-[10px] shrink-0">
                                {{ strtoupper(substr($order->deliveryAgent?->name ?? '?', 0, 1)) }}
                            </div>
                            <span class="text-xs font-medium text-slate-800 dark:text-white">{{ $order->deliveryAgent?->name ?? '—' }}</span>
                        </div>
                        <div class="text-xs text-slate-600 dark:text-slate-400">
                            <strong>{{ $order->customer_name }}</strong> — {{ $order->customer_city }}
                        </div>
                        <div class="text-xs text-slate-500">
                            @foreach($order->items as $item){{ $item->quantity }}x {{ $item->product?->name }}{{ !$loop->last ? ', ' : '' }}@endforeach
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-12 text-center text-slate-500">
                        <i class="ti ti-truck-off text-4xl block mb-2 opacity-20"></i>
                        Aucune commande assignée
                    </div>
                @endforelse
            </div>

            {{-- VUE DESKTOP : tableau --}}
            <table class="hidden md:table w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100/50 dark:bg-slate-900/50">
                        <th class="px-5 py-3">Réf.</th>
                        <th class="px-5 py-3">Livreur</th>
                        <th class="px-5 py-3">Client</th>
                        <th class="px-5 py-3">Destinataire</th>
                        <th class="px-5 py-3">Produits</th>
                        <th class="px-5 py-3">Statut</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($assignedOrders as $order)
                        <tr class="hover:bg-slate-100/80 dark:hover:bg-slate-800/30 transition-colors">
                            <td class="px-5 py-3 font-mono text-indigo-400 font-bold">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-md bg-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold text-[10px]">
                                        {{ strtoupper(substr($order->deliveryAgent?->name ?? '?', 0, 1)) }}
                                    </div>
                                    <span class="text-slate-700 dark:text-slate-200 font-medium">{{ $order->deliveryAgent?->name ?? '—' }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-slate-500">{{ $order->client?->name }}</td>
                            <td class="px-5 py-3 font-medium text-slate-900 dark:text-white">
                                {{ $order->customer_name }}
                                <span class="text-slate-400 font-normal ml-1 text-[10px]">{{ $order->customer_city }}</span>
                            </td>
                            <td class="px-5 py-3 text-slate-500">
                                @foreach($order->items as $item)
                                    <span>{{ $item->quantity }}x {{ $item->product?->name }}</span>{{ !$loop->last ? ', ' : '' }}
                                @endforeach
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-[10px] font-bold
                                    {{ $order->status === 'Livrée' ? 'bg-emerald-500/20 text-emerald-400' : ($order->status === 'En livraison' ? 'bg-blue-500/20 text-blue-400' : 'bg-slate-200 dark:bg-slate-700 text-slate-500 dark:text-slate-400') }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-500">
                                <i class="ti ti-truck-off text-4xl block mb-2 opacity-20"></i>
                                Aucune commande assignée
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($assignedOrders->hasPages())
            <div class="px-5 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
                <span>{{ $assignedOrders->firstItem() }}–{{ $assignedOrders->lastItem() }} sur {{ $assignedOrders->total() }}</span>
                <div class="flex gap-2">
                    @if(!$assignedOrders->onFirstPage())
                        <button wire:click="previousPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">←</button>
                    @endif
                    @if($assignedOrders->hasMorePages())
                        <button wire:click="nextPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">→</button>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- Modal Affectation Commande --}}
    @if($showAssignOrderModal && $selectedOrder)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showAssignOrderModal', false)"></div>
            <div class="relative w-full max-w-md glass-card rounded-2xl p-6 shadow-2xl z-10">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Assigner un livreur</h2>
                    <button wire:click="$set('showAssignOrderModal', false)" class="p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <div class="bg-slate-100/50 dark:bg-slate-900/50 rounded-xl p-4 mb-5 border border-slate-200 dark:border-slate-800">
                    <p class="text-xs text-slate-500 mb-1">Commande</p>
                    <p class="font-mono text-indigo-400 font-bold">#{{ str_pad($selectedOrder->id, 5, '0', STR_PAD_LEFT) }}</p>
                    <p class="text-sm text-slate-900 dark:text-white mt-1">{{ $selectedOrder->customer_name }}</p>
                    <p class="text-xs text-slate-400">{{ $selectedOrder->customer_city }}</p>
                    <div class="mt-2 text-xs text-slate-400">
                        @foreach($selectedOrder->items as $item)
                            <div>{{ $item->quantity }}x {{ $item->product?->name }}</div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-4">
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Livreur *</label>
                    <select wire:model="orderForm.delivery_agent_id"
                        class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        <option value="">Sélectionner un livreur</option>
                        @foreach($deliveryAgents as $agent)
                            <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                        @endforeach
                    </select>
                    <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1.5">
                        <i class="ti ti-info-circle"></i> Le livreur viendra récupérer la commande préparée en entreprise.
                    </p>
                    @error('orderForm.delivery_agent_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3 mt-6">
                    <button wire:click="$set('showAssignOrderModal', false)"
                        class="flex-1 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 text-sm font-medium transition-all">
                        Annuler
                    </button>
                    <button wire:click="assignOrderToAgent"
                        class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition-all">
                        Assigner
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
