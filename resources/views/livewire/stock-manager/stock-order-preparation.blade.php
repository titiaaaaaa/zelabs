<div class="space-y-6" wire:poll.5s>

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-midnight-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-midnight-500/10 text-midnight-500 flex items-center justify-center text-2xl font-bold">
                <i class="ti ti-boxes"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Gestionnaire de Stock — Préparation des Commandes</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Préparez les colis attribués aux livreurs et validez leur préparation.</p>
            </div>
        </div>
        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-500/20">
            <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span> Mode direct
        </span>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-sm flex items-center gap-3">
            <i class="ti ti-circle-check text-lg"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Search --}}
    <div class="relative w-full sm:w-72">
        <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Rechercher par ID, client..."
               class="w-full pl-9 pr-4 py-2 bg-white dark:bg-midnight-900 border border-slate-200 dark:border-slate-800 rounded-xl text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-midnight-500">
    </div>

    {{-- Section 1: Commandes affectées à préparer --}}
    <div class="bg-white dark:bg-midnight-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-4 shadow-sm">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="ti ti-clock text-amber-500"></i>
                Commandes à préparer ({{ $pendingPreparation->total() }})
            </h2>
            <span class="text-xs text-slate-400">Livreur affecté</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($pendingPreparation as $order)
                <div class="bg-slate-50 dark:bg-slate-800/60 p-5 rounded-2xl border border-slate-200 dark:border-slate-700/60 space-y-4 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-xs font-bold text-indigo-500">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">
                            En attente prépa
                        </span>
                    </div>

                    <div>
                        <p class="font-bold text-sm text-slate-900 dark:text-white">{{ $order->customer_name }}</p>
                        <p class="text-xs text-slate-500">{{ $order->customer_phone }} — {{ $order->customer_city }}</p>
                    </div>

                    {{-- Dynamic Items list --}}
                    <div class="p-3 rounded-xl bg-white dark:bg-midnight-900 border border-slate-200 dark:border-slate-800 space-y-2">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Articles à emballer :</p>
                        <ul class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                            @forelse($order->items as $item)
                                <li class="py-1.5 flex justify-between items-center text-slate-700 dark:text-slate-300">
                                    <span>{{ $item->product->name ?? 'Produit' }}</span>
                                    <span class="font-bold px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-white">x{{ $item->quantity }}</span>
                                </li>
                            @empty
                                <li class="py-1 text-slate-400 italic">Aucun détail produit</li>
                            @endforelse
                        </ul>
                    </div>

                    <div class="flex items-center justify-between text-xs pt-1 border-t border-slate-200/50 dark:border-slate-700/50">
                        <span class="text-slate-500">Livreur désigné :</span>
                        <span class="font-bold text-indigo-500">{{ $order->deliveryAgent->name ?? '-' }}</span>
                    </div>

                    <button wire:click="markAsPrepared({{ $order->id }})"
                            class="w-full py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl text-xs transition-colors flex items-center justify-center gap-2 shadow-sm">
                        <i class="ti ti-check text-base"></i>
                        <span>Marquer comme préparée</span>
                    </button>
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-slate-400">
                    <i class="ti ti-package-off text-4xl block mb-2 opacity-30"></i>
                    Aucune commande en attente de préparation pour le moment.
                </div>
            @endforelse
        </div>
        <div>{{ $pendingPreparation->links() }}</div>
    </div>

    {{-- Section 2: Commandes déjà préparées --}}
    <div class="bg-white dark:bg-midnight-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-4 shadow-sm">
        <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
            <i class="ti ti-circle-check text-emerald-500"></i>
            Historique des commandes préparées ({{ $preparedOrders->total() }})
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3 px-4">Réf</th>
                        <th class="py-3 px-4">Destinataire</th>
                        <th class="py-3 px-4">Livreur</th>
                        <th class="py-3 px-4">Statut</th>
                        <th class="py-3 px-4">Date Préparation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs text-slate-700 dark:text-slate-300">
                    @forelse($preparedOrders as $po)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="py-3 px-4 font-mono font-bold text-indigo-500">#{{ str_pad($po->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-3 px-4">{{ $po->customer_name }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900 dark:text-white">{{ $po->deliveryAgent->name ?? '-' }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                                    Préparée
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-400">{{ $po->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">Aucune commande récemment préparée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $preparedOrders->links() }}</div>
    </div>

</div>
