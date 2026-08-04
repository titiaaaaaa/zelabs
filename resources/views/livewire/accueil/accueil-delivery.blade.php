<div class="space-y-6" wire:poll.5s>

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-midnight-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-midnight-500/10 text-midnight-500 flex items-center justify-center text-2xl font-bold">
                <i class="ti ti-building-store"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white">Espace Accueil — Affectation & Remise Colis</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Affectez les livreurs aux commandes confirmées et remettez les colis préparés.</p>
            </div>
        </div>
        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Actualisation instantanée (5s)
        </span>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-sm flex items-center gap-3">
            <i class="ti ti-circle-check text-lg"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Section 1: Commandes préparées prêtes pour la remise au livreur --}}
    @if($preparedOrders->count() > 0)
        <div class="bg-amber-500/5 dark:bg-amber-500/10 border border-amber-500/20 rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-amber-900 dark:text-amber-300 flex items-center gap-2">
                    <i class="ti ti-bell-ringing text-xl animate-bounce"></i>
                    Commandes PRÉPARÉES en attente de remise au livreur ({{ $preparedOrders->total() }})
                </h2>
                <span class="text-xs text-amber-600 dark:text-amber-400 font-medium">Prêt pour expédition</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($preparedOrders as $po)
                    <div class="bg-white dark:bg-midnight-900 p-4 rounded-xl border border-amber-500/30 shadow-sm space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-xs font-bold text-indigo-500">#{{ str_pad($po->id, 5, '0', STR_PAD_LEFT) }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                                Préparée
                            </span>
                        </div>
                        <div>
                            <p class="font-bold text-sm text-slate-900 dark:text-white">{{ $po->customer_name }}</p>
                            <p class="text-xs text-slate-500">{{ $po->customer_phone }} — {{ $po->customer_city }}</p>
                        </div>
                        <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 text-xs space-y-1">
                            <div class="flex justify-between text-slate-600 dark:text-slate-400">
                                <span>Livreur assigné :</span>
                                <span class="font-semibold text-slate-900 dark:text-white">{{ $po->deliveryAgent->name ?? 'Non spécifié' }}</span>
                            </div>
                            <div class="flex justify-between text-slate-600 dark:text-slate-400">
                                <span>Total :</span>
                                <span class="font-bold text-slate-900 dark:text-white">{{ number_format($po->total, 0, ',', ' ') }} FCFA</span>
                            </div>
                        </div>
                        <button wire:click="handoverToDriver({{ $po->id }})"
                                class="w-full py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold rounded-xl transition-colors flex items-center justify-center gap-2">
                            <i class="ti ti-truck-delivery"></i>
                            <span>Remettre au livreur</span>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Section 2: Commandes confirmées en attente d'affectation de livreur --}}
    <div class="bg-white dark:bg-midnight-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-4 shadow-sm">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="ti ti-user-check text-indigo-500"></i>
                Commandes Confirmées à affecter ({{ $confirmedOrders->total() }})
            </h2>
            <span class="text-xs text-slate-400">Statut : Confirmée</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3 px-4">Réf</th>
                        <th class="py-3 px-4">Client / Destinataire</th>
                        <th class="py-3 px-4">Ville</th>
                        <th class="py-3 px-4">Marchand</th>
                        <th class="py-3 px-4">Montant</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs text-slate-700 dark:text-slate-300">
                    @forelse($confirmedOrders as $co)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="py-3 px-4 font-mono font-bold text-indigo-500">#{{ str_pad($co->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-3 px-4 font-medium text-slate-900 dark:text-white">
                                {{ $co->customer_name }}
                                <span class="block text-[10px] text-slate-400 font-normal">{{ $co->customer_phone }}</span>
                            </td>
                            <td class="py-3 px-4">{{ $co->customer_city }}</td>
                            <td class="py-3 px-4">{{ $co->client->name ?? '-' }}</td>
                            <td class="py-3 px-4 font-bold">{{ number_format($co->total, 0, ',', ' ') }} FCFA</td>
                            <td class="py-3 px-4 text-right">
                                <button wire:click="openOrderAssignModal({{ $co->id }})"
                                        class="px-3 py-1.5 bg-midnight-500 hover:bg-midnight-600 text-white rounded-lg font-medium text-xs transition-colors inline-flex items-center gap-1.5">
                                    <i class="ti ti-user-plus"></i> Affecter un livreur
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                Aucune commande confirmée en attente d'affectation.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $confirmedOrders->links() }}</div>
    </div>

    {{-- Section 3: Historique des livraisons en cours --}}
    <div class="bg-white dark:bg-midnight-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-4 shadow-sm">
        <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
            <i class="ti ti-history text-slate-400"></i>
            Livraisons en cours & effectuées ({{ $inDeliveryOrders->total() }})
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3 px-4">Réf</th>
                        <th class="py-3 px-4">Destinataire</th>
                        <th class="py-3 px-4">Livreur</th>
                        <th class="py-3 px-4">Statut</th>
                        <th class="py-3 px-4">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs text-slate-700 dark:text-slate-300">
                    @forelse($inDeliveryOrders as $ido)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="py-3 px-4 font-mono font-bold text-indigo-500">#{{ str_pad($ido->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-3 px-4">{{ $ido->customer_name }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900 dark:text-white">{{ $ido->deliveryAgent->name ?? '-' }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border bg-blue-500/10 text-blue-500 border-blue-500/20">
                                    {{ $ido->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-400">{{ $ido->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">Aucune livraison en cours.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $inDeliveryOrders->links() }}</div>
    </div>

    {{-- Modal d'affectation livreur --}}
    @if($showAssignOrderModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
            <div class="bg-white dark:bg-midnight-900 rounded-2xl max-w-md w-full p-6 border border-slate-200 dark:border-slate-800 shadow-xl space-y-4">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="ti ti-user-plus text-indigo-500"></i> Affecter un livreur
                </h3>
                <p class="text-xs text-slate-500">Choisissez le livreur qui prendra en charge la commande après sa préparation par le stock manager.</p>

                <form wire:submit.prevent="assignOrderToAgent" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Sélectionner un livreur</label>
                        <select wire:model="orderForm.delivery_agent_id"
                                class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 bg-white dark:bg-midnight-950 text-slate-900 dark:text-white rounded-xl text-sm focus:ring-2 focus:ring-midnight-500">
                            <option value="">-- Choisir un livreur --</option>
                            @foreach($deliveryAgents as $agent)
                                <option value="{{ $agent->id }}">{{ $agent->name }} ({{ $agent->phone ?? 'Pas de tél' }})</option>
                            @endforeach
                        </select>
                        @error('orderForm.delivery_agent_id') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="$set('showAssignOrderModal', false)" class="px-4 py-2 text-xs font-medium text-slate-500 hover:text-slate-700 dark:hover:text-slate-300">
                            Annuler
                        </button>
                        <button type="submit" class="px-4 py-2 bg-midnight-500 hover:bg-midnight-600 text-white text-xs font-bold rounded-xl transition-colors">
                            Valider l'affectation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
