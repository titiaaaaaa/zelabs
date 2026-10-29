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

    {{-- Toolbar --}}
    <div class="glass-card rounded-2xl p-4 md:p-5 border border-slate-200 dark:border-slate-800 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
        <div class="relative w-full md:w-80">
            <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
            <input wire:model.live.debounce.300ms="search" type="text"
                placeholder="Nom, téléphone, ID..."
                class="w-full pl-9 pr-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
        </div>

        <div class="flex items-center gap-3 w-full md:w-auto">
            <select wire:model.live="statusFilter"
                class="w-full md:w-auto bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                <option value="">Tous les statuts</option>
                @foreach($statuses as $s)
                    <option value="{{ $s }}">{{ $s }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Tableau des Commandes en Closing --}}
    <div class="glass-card rounded-2xl overflow-hidden">
        {{-- Vue Mobile : Cartes Closing --}}
        <div class="block md:hidden divide-y divide-slate-200 dark:divide-slate-800">
            @forelse($orders as $order)
                <div class="p-4 space-y-3 hover:bg-slate-100/50 dark:hover:bg-slate-800/20 transition-colors">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-indigo-400 font-bold text-xs">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                        <select wire:change="updateStatus({{ $order->id }}, $event.target.value)"
                            class="bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-xs font-bold rounded-lg px-2.5 py-1 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            @foreach($statuses as $s)
                                <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>
                                    {{ $s }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <h4 class="font-bold text-slate-900 dark:text-white text-sm">{{ $order->customer_name }}</h4>
                        <div class="text-xs text-slate-500 flex items-center justify-between mt-0.5">
                            <span><i class="ti ti-phone text-slate-400"></i> {{ $order->customer_phone }}</span>
                            <span>{{ $order->customer_city }}</span>
                        </div>
                    </div>

                    <div class="p-2 rounded-xl bg-slate-100/70 dark:bg-slate-900/60 border border-slate-200/50 dark:border-slate-800/50 text-xs">
                        <div class="text-[10px] text-slate-400 font-bold uppercase mb-0.5">Produits :</div>
                        @foreach($order->items as $item)
                            <div class="text-slate-800 dark:text-slate-200 font-medium">{{ $item->quantity }}x {{ $item->product?->name }}</div>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="text"
                            wire:model.defer="orderNotes.{{ $order->id }}"
                            placeholder="Note de closing..."
                            class="flex-1 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-xs rounded-lg px-2.5 py-1.5 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        <button wire:click="saveNotes({{ $order->id }})"
                            class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold transition-all shrink-0">
                            Sauvegarder
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-slate-500 text-xs">
                    <i class="ti ti-phone-off text-3xl block mb-2 opacity-30"></i>
                    Aucune commande trouvée dans votre espace closing.
                </div>
            @endforelse
        </div>

        {{-- Vue Desktop : Table Closing --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100/50 dark:bg-slate-900/50">
                        <th class="px-5 py-3">Réf.</th>
                        <th class="px-5 py-3">Client</th>
                        <th class="px-5 py-3">Destinataire</th>
                        <th class="px-5 py-3">Produits</th>
                        <th class="px-5 py-3">Commentaire Closing</th>
                        <th class="px-5 py-3 text-right">Statut</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-100/80 dark:hover:bg-slate-800/30 transition-colors">
                            <td class="px-5 py-3 font-mono text-indigo-400 font-bold">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-5 py-3 text-slate-500 dark:text-slate-400">{{ $order->client?->name ?? '-' }}</td>
                            <td class="px-5 py-3 text-slate-900 dark:text-white font-medium">
                                <div class="font-medium text-slate-900 dark:text-white">{{ $order->customer_name }}</div>
                                <div class="text-[10px] text-slate-500">{{ $order->customer_phone }} - {{ $order->customer_city }}</div>
                            </td>
                            <td class="px-5 py-3 text-slate-500">
                                @foreach($order->items as $item)
                                    <div>{{ $item->quantity }}x {{ $item->product?->name }}</div>
                                @endforeach
                            </td>
                            <td class="px-5 py-3 min-w-[220px]">
                                <div class="flex items-center gap-2">
                                    <input type="text"
                                        wire:model.defer="orderNotes.{{ $order->id }}"
                                        placeholder="Note..."
                                        class="w-full bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs rounded-lg px-2.5 py-1 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                    <button wire:click="saveNotes({{ $order->id }})"
                                        class="p-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs transition-all shrink-0"
                                        title="Enregistrer la note">
                                        <i class="ti ti-check"></i>
                                    </button>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <select wire:change="updateStatus({{ $order->id }}, $event.target.value)"
                                    class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs font-semibold rounded-lg px-2.5 py-1.5 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                    @foreach($statuses as $s)
                                        <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>
                                            {{ $s }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-500">
                                <i class="ti ti-phone-off text-3xl block mb-2 opacity-30"></i>
                                Aucune commande trouvée dans votre espace closing.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="px-5 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
                <span>{{ $orders->firstItem() }}–{{ $orders->lastItem() }} sur {{ $orders->total() }}</span>
                <div class="flex gap-2">
                    @if(!$orders->onFirstPage())
                        <button wire:click="previousPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">←</button>
                    @endif
                    @if($orders->hasMorePages())
                        <button wire:click="nextPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">→</button>
                    @endif
                </div>
            </div>
        @endif
    </div>

</div>
