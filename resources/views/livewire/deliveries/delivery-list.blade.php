<div class="space-y-6">

    @if(session('success'))
        <div class="glass-card rounded-xl px-4 py-3 flex items-center gap-3 border border-emerald-500/20">
            <i class="ti ti-circle-check text-emerald-400 text-xl"></i>
            <span class="text-sm text-emerald-400">{{ session('success') }}</span>
        </div>
    @endif

    {{-- KPIs --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach([
            ['En attente', $stats['pending'], 'ti-clock', 'bg-amber-500/10', 'text-amber-400'],
            ['En cours', $stats['in_progress'], 'ti-truck', 'bg-blue-500/10', 'text-blue-400'],
            ['Livrées', $stats['delivered'], 'ti-circle-check', 'bg-emerald-500/10', 'text-emerald-400'],
            ['Échouées/Retournées', $stats['failed'], 'ti-arrow-back-up', 'bg-red-500/10', 'text-red-400'],
        ] as [$label, $count, $icon, $bg, $text])
            <div class="glass-card p-4 rounded-2xl flex items-center gap-4 border border-slate-200 dark:border-slate-800 bg-white dark:bg-midnight-950">
                <div class="w-11 h-11 rounded-xl {{ $bg }} flex items-center justify-center shrink-0">
                    <i class="ti {{ $icon }} text-xl {{ $text }}"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium">{{ $label }}</p>
                    <p class="text-xl font-bold text-slate-900 dark:text-white">{{ $count }}</p>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Commandes en attente d'affectation (admin/closingAgent/accueil) --}}
    @if($pendingAssignment && $pendingAssignment->count())
        <div class="glass-card rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-800 bg-white dark:bg-midnight-950">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex items-center gap-3">
                <span class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></span>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Commandes à affecter ({{ $pendingAssignment->count() }})</h3>
                <span class="text-xs text-slate-500">Confirmées ou préparées, sans livreur assigné</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-800">
                            <th class="px-5 py-3">Référence</th>
                            <th class="px-5 py-3">Client Marchand</th>
                            <th class="px-5 py-3">Destinataire</th>
                            <th class="px-5 py-3">Ville / Pays</th>
                            <th class="px-5 py-3">Statut</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach($pendingAssignment as $order)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
                                <td class="px-5 py-3 font-mono text-indigo-500 dark:text-indigo-400 font-bold">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-5 py-3 text-slate-500 dark:text-slate-400">{{ $order->client?->name }}</td>
                                <td class="px-5 py-3 text-slate-900 dark:text-white font-medium">{{ $order->customer_name }}</td>
                                <td class="px-5 py-3 text-slate-500 dark:text-slate-400">{{ $order->customer_city }}, {{ $order->customer_country }}</td>
                                <td class="px-5 py-3">
                                    <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold bg-indigo-500/10 text-indigo-500 dark:text-indigo-400 border-indigo-500/20">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    @if(auth()->user()->isAdmin() || auth()->user()->isAccueil())
                                        <button wire:click="openAssignModal({{ $order->id }})"
                                            class="flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition-all ml-auto">
                                            <i class="ti ti-truck text-xs"></i> Affecter
                                        </button>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Réservé à l'accueil</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif


    {{-- Tableau livraisons --}}
    <div x-data="{ showMobileFilters: false }" class="glass-card rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-800 bg-white dark:bg-midnight-950">
        <div class="p-4 md:p-5 border-b border-slate-200 dark:border-slate-800 flex flex-col md:flex-row items-stretch md:items-center gap-3">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Toutes les Livraisons</h3>
                {{-- Bouton Filtres Mobile (< md) --}}
                <button @click="showMobileFilters = true" type="button"
                    class="md:hidden py-1.5 px-3 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs font-bold text-slate-700 dark:text-slate-300 flex items-center gap-1.5 relative">
                    <i class="ti ti-adjustments-horizontal text-sm text-indigo-500"></i>
                    <span>Filtres</span>
                    @if($statusFilter || $agentFilter)
                        <span class="w-2 h-2 bg-indigo-500 rounded-full animate-ping"></span>
                        <span class="w-2 h-2 bg-indigo-500 rounded-full absolute top-1 right-1"></span>
                    @endif
                </button>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch gap-2 sm:ml-auto w-full md:w-auto">
                <div class="relative w-full md:w-72">
                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
                    <input wire:model.live.debounce.300ms="search" type="text"
                        placeholder="Nom ou téléphone..."
                        class="w-full pl-9 pr-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
                </div>

                {{-- Filtres Desktop (≥ md) --}}
                <div class="hidden md:flex items-center gap-2">
                    <select wire:model.live="statusFilter"
                        class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        <option value="">Tous les statuts</option>
                        @foreach($statuses as $s)
                            <option value="{{ $s }}">{{ $s }}</option>
                        @endforeach
                    </select>
                    <select wire:model.live="agentFilter"
                        class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        <option value="">Tous les livreurs</option>
                        @foreach($agents as $agent)
                            <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                        @endforeach
                    </select>
                </div>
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
                        Filtres des Livraisons
                    </h3>
                    <button @click="showMobileFilters = false" class="p-1.5 rounded-lg text-slate-400 hover:text-white">
                        <i class="ti ti-x text-xl"></i>
                    </button>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 block">Statut de la livraison</label>
                        <select wire:model.live="statusFilter"
                            class="w-full bg-slate-100 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-semibold rounded-xl p-3 focus:ring-2 focus:ring-indigo-500">
                            <option value="">Tous les statuts</option>
                            @foreach($statuses as $s)
                                <option value="{{ $s }}">{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 block">Livreur assigné</label>
                        <select wire:model.live="agentFilter"
                            class="w-full bg-slate-100 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-semibold rounded-xl p-3 focus:ring-2 focus:ring-indigo-500">
                            <option value="">Tous les livreurs</option>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button wire:click="$set('statusFilter', ''); $set('agentFilter', '')" @click="showMobileFilters = false"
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

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-800">
                        <th class="px-5 py-3">Commande</th>
                        <th class="px-5 py-3">Destinataire</th>
                        <th class="px-5 py-3">Livreur</th>
                        <th class="px-5 py-3">Frais envoi</th>
                        <th class="px-5 py-3">Statut</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($deliveries as $delivery)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
                            <td class="px-5 py-3">
                                <p class="font-mono text-indigo-500 dark:text-indigo-400 font-bold">#{{ str_pad($delivery->order->id, 5, '0', STR_PAD_LEFT) }}</p>
                                <p class="text-slate-500 text-[10px]">{{ $delivery->order->client?->name }}</p>
                            </td>
                            <td class="px-5 py-3">
                                <p class="font-medium text-slate-900 dark:text-white">{{ $delivery->order->customer_name }}</p>
                                <p class="text-slate-500 text-[10px]">{{ $delivery->order->customer_city }}</p>
                            </td>
                            <td class="px-5 py-3">
                                @if($delivery->agent && $delivery->agent->name !== 'Agent non assigné')
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-md bg-emerald-500/20 flex items-center justify-center text-emerald-400 font-bold text-[10px]">
                                                {{ strtoupper(substr($delivery->agent->name, 0, 1)) }}
                                            </div>
                                            <span class="text-slate-700 dark:text-slate-300">{{ $delivery->agent->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-slate-500 italic">Non assigné</span>
                                    @endif
                                </td>
                            <td class="px-5 py-3 text-slate-700 dark:text-slate-300">{{ number_format($delivery->shipping_fee, 0, ',', ' ') }}</td>
                            <td class="px-5 py-3">
                                <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold {{ $this->getStatusColor($delivery->status) }}">
                                    {{ $delivery->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <button wire:click="openDetail({{ $delivery->id }})"
                                    class="p-1.5 text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-all">
                                    <i class="ti ti-edit text-sm"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-500">
                                <i class="ti ti-truck text-4xl block mb-2 opacity-20"></i>
                                Aucune livraison trouvée
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($deliveries->hasPages())
            <div class="px-5 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
                <span>{{ $deliveries->firstItem() }}–{{ $deliveries->lastItem() }} sur {{ $deliveries->total() }}</span>
                <div class="flex gap-2">
                    @if(!$deliveries->onFirstPage())
                        <button wire:click="previousPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">←</button>
                    @endif
                    @if($deliveries->hasMorePages())
                        <button wire:click="nextPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">→</button>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- Modal Affectation --}}
    @if($showAssignModal && $selectedOrder)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-3 sm:p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showAssignModal', false)"></div>
            <div class="relative w-full max-w-md glass-card rounded-2xl p-4 sm:p-6 shadow-2xl z-10 bg-white dark:bg-midnight-950 border border-slate-200 dark:border-slate-800 my-auto">
                <div class="flex items-center justify-between mb-5 border-b border-slate-200 dark:border-slate-800 pb-3">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Affecter un livreur</h2>
                    <button wire:click="$set('showAssignModal', false)" class="p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <div class="bg-slate-50 dark:bg-slate-900/50 rounded-xl p-4 mb-5 border border-slate-200 dark:border-slate-800">
                    <p class="text-xs text-slate-500 mb-1">Commande</p>
                    <p class="font-mono text-indigo-500 dark:text-indigo-400 font-bold">#{{ str_pad($selectedOrder->id, 5, '0', STR_PAD_LEFT) }}</p>
                    <p class="text-sm text-slate-900 dark:text-white mt-1">{{ $selectedOrder->customer_name }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $selectedOrder->customer_city }}, {{ $selectedOrder->customer_country }}</p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-medium text-slate-500 dark:text-slate-400 mb-1.5 block">Agent de livraison *</label>
                        <select wire:model="assignForm.delivery_agent_id"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            <option value="">Sélectionner un livreur</option>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                            @endforeach
                        </select>
                        @error('assignForm.delivery_agent_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-500 dark:text-slate-400 mb-1.5 block">Frais de livraison</label>
                        <input wire:model="assignForm.shipping_fee" type="number" step="100" placeholder="0"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button wire:click="$set('showAssignModal', false)"
                        class="flex-1 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm font-medium transition-all">
                        Annuler
                    </button>
                    <button wire:click="assignDelivery"
                        class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition-all">
                        Affecter et expédier
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Détail / Mise à jour --}}
    @if($showDetailModal && $selectedDelivery)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-3 sm:p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showDetailModal', false)"></div>
            <div class="relative w-full max-w-lg glass-card rounded-2xl p-4 sm:p-6 shadow-2xl z-10 bg-white dark:bg-midnight-950 border border-slate-200 dark:border-slate-800 max-h-[85vh] sm:max-h-[90vh] overflow-y-auto my-auto">
                <div class="flex items-center justify-between mb-5 border-b border-slate-200 dark:border-slate-800 pb-3">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Mise à jour livraison</h2>
                    <button wire:click="$set('showDetailModal', false)" class="p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5">
                    <div class="bg-slate-50 dark:bg-slate-900/50 rounded-xl p-4 border border-slate-200 dark:border-slate-800">
                        <p class="text-[10px] text-slate-500 uppercase font-bold mb-1">Commande</p>
                        <p class="font-mono text-indigo-500 dark:text-indigo-400 font-bold">#{{ str_pad($selectedDelivery->order->id, 5, '0', STR_PAD_LEFT) }}</p>
                        <p class="text-sm text-slate-900 dark:text-white">{{ $selectedDelivery->order->customer_name }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $selectedDelivery->order->customer_city }}</p>
                    </div>
                    <div class="bg-slate-50 dark:bg-slate-900/50 rounded-xl p-4 border border-slate-200 dark:border-slate-800">
                        <p class="text-[10px] text-slate-500 uppercase font-bold mb-1">Livreur</p>
                        <p class="text-sm text-slate-900 dark:text-white">{{ $selectedDelivery->agent->name }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Frais: {{ number_format($selectedDelivery->shipping_fee, 0, ',', ' ') }}</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-medium text-slate-500 dark:text-slate-400 mb-1.5 block">Nouveau statut *</label>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($statuses as $s)
                                @php
                                    $active = $updateForm['status'] === $s;
                                    $color = match($s) {
                                        'En attente' => 'amber', 'En cours' => 'blue',
                                        'Livrée' => 'emerald', 'Retournée' => 'orange', 'Échouée' => 'red',
                                        default => 'slate'
                                    };
                                @endphp
                                <button wire:click="$set('updateForm.status', '{{ $s }}')"
                                    class="p-2.5 rounded-xl border text-xs font-semibold transition-all text-center
                                        {{ $active
                                            ? "bg-{$color}-500/10 border-{$color}-500/30 text-{$color}-500 dark:text-{$color}-400"
                                            : 'border-slate-300 dark:border-slate-700 text-slate-500 hover:border-slate-400 dark:hover:border-slate-600' }}">
                                    {{ $s }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-medium text-slate-500 dark:text-slate-400 mb-1.5 block">Montant COD collecté</label>
                        <input wire:model="updateForm.cod_amount_collected" type="number" step="100" placeholder="0"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    @if(in_array($updateForm['status'], ['Échouée', 'Retournée']))
                        <div>
                            <label class="text-xs font-medium text-slate-500 dark:text-slate-400 mb-1.5 block">Raison de l'échec</label>
                            <textarea wire:model="updateForm.failed_reason" rows="2"
                                placeholder="Décrivez la raison..."
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none resize-none"></textarea>
                        </div>
                    @endif
                </div>

                <div class="flex gap-3 mt-6">
                    <button wire:click="$set('showDetailModal', false)"
                        class="flex-1 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm font-medium transition-all">
                        Annuler
                    </button>
                    <button wire:click="updateDeliveryStatus"
                        class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition-all">
                        Enregistrer
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
