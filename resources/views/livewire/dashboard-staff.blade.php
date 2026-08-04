<div class="space-y-6" wire:poll.30s.visible="refreshDashboard">
    {{-- Bienvenue --}}
    <div class="glass-card rounded-2xl p-6 flex items-center gap-5">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center text-slate-900 dark:text-white font-bold text-2xl shadow-lg shrink-0">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div>
            <h2 class="text-xl font-bold text-slate-900 dark:text-white">Bonjour, {{ auth()->user()->name }} 👋</h2>
            <p class="text-sm text-slate-400">
                @if(auth()->user()->isDeliveryAgent())
                    Agent de Livraison
                @elseif(auth()->user()->isClosingAgent())
                    Agent de Closing
                @endif
                 — Voici vos performances d'aujourd'hui
            </p>
        </div>
    </div>

    {{-- KPIs financiers et performances --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="glass-card p-5 rounded-2xl">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-slate-500 font-medium">Revenu Journalier</p>
                <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                    <i class="ti ti-currency-franc text-emerald-400 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($dailyRevenue ?? 0, 0, ',', ' ') }} F</p>
            <p class="text-[10px] text-slate-500 mt-1">Généré aujourd'hui</p>
        </div>

        <div class="glass-card p-5 rounded-2xl">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-slate-500 font-medium">Produits Livrés</p>
                <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center">
                    <i class="ti ti-check text-blue-400 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $deliveredToday ?? 0 }}</p>
            <p class="text-[10px] text-slate-500 mt-1">Aujourd'hui</p>
        </div>

        <div class="glass-card p-5 rounded-2xl">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-slate-500 font-medium">Taux de Réussite</p>
                <div class="w-8 h-8 rounded-lg bg-indigo-500/10 flex items-center justify-center">
                    <i class="ti ti-chart-pie text-indigo-400 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $successRate ?? 0 }}%</p>
            <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full mt-2">
                <div class="h-full bg-indigo-500 rounded-full" style="width: {{ $successRate ?? 0 }}%"></div>
            </div>
        </div>
        
        <div class="glass-card p-5 rounded-2xl">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-slate-500 font-medium">Total Assignées</p>
                <div class="w-8 h-8 rounded-lg bg-purple-500/10 flex items-center justify-center">
                    <i class="ti ti-shopping-cart text-purple-400 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $totalDeliveries ?? $totalAssigned ?? 0 }}</p>
            <p class="text-[10px] text-slate-500 mt-1">Depuis le début</p>
        </div>
    </div>

    {{-- Dernières Tâches --}}
    <div class="glass-card rounded-2xl overflow-hidden mt-6">
        <div class="p-5 border-b border-slate-200 dark:border-slate-800">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Vos dernières tâches</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100/50 dark:bg-slate-900/50">
                        <th class="px-5 py-3">Commande</th>
                        <th class="px-5 py-3">Client</th>
                        <th class="px-5 py-3">Destination</th>
                        @if(auth()->user()->isClosingAgent())
                            <th class="px-5 py-3">Livreur</th>
                        @endif
                        <th class="px-5 py-3 text-right">Statut</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($recentTasks ?? [] as $task)
                        @php
                            $statusColors = match(true) {
                                $task->status === 'Livrée' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                in_array($task->status, ['Expédiée','En livraison']) => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                in_array($task->status, ['Refusée','Annulée','Échec de livraison']) => 'bg-red-500/10 text-red-400 border-red-500/20',
                                default => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                            };
                        @endphp
                        <tr class="hover:bg-slate-100/80 dark:hover:bg-slate-800/30 transition-colors">
                            <td class="px-5 py-3 font-mono text-indigo-400 font-bold">#{{ str_pad($task->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-5 py-3 text-slate-900 dark:text-white font-medium">{{ $task->customer_name }}</td>
                            <td class="px-5 py-3 text-slate-400">{{ $task->customer_city }}</td>
                            @if(auth()->user()->isClosingAgent())
                                <td class="px-5 py-3 text-slate-400">
                                    {{ $task->deliveryAgent ? $task->deliveryAgent->name : 'Non assigné' }}
                                </td>
                            @endif
                            <td class="px-5 py-3 text-right">
                                <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold {{ $statusColors }}">
                                    {{ $task->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-slate-500">Aucune tâche récente</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
