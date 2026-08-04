<div class="space-y-6">

    {{-- Sélecteur de période --}}
    <div class="glass-card rounded-2xl p-5">
        <div class="flex flex-wrap items-center gap-3 mb-5">
            <h2 class="text-base font-bold text-slate-900 dark:text-white mr-2">Période :</h2>
            @foreach(['today' => "Aujourd'hui", 'week' => 'Cette semaine', 'month' => 'Ce mois', 'custom' => 'Personnalisée'] as $key => $label)
                <button wire:click="setPeriod('{{ $key }}')"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all
                        {{ $period === $key ? 'bg-indigo-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-400 hover:text-white' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <div class="flex flex-wrap items-end gap-4">
            <div>
                <label class="text-xs text-slate-400 mb-1 block">Du</label>
                <input wire:model="dateFrom" type="date"
                    class="bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                @error('dateFrom') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-xs text-slate-400 mb-1 block">Au</label>
                <input wire:model="dateTo" type="date"
                    class="bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                @error('dateTo') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            @if(auth()->user()->isAdmin())
                <div>
                    <label class="text-xs text-slate-400 mb-1 block">Client</label>
                    <select wire:model="clientId"
                        class="bg-white dark:bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        <option value="0">Tous les clients</option>
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <button wire:click="generate" wire:loading.attr="disabled"
                class="flex items-center gap-2 px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-all">
                <span wire:loading.remove wire:target="generate"><i class="ti ti-chart-bar"></i> Générer</span>
                <span wire:loading wire:target="generate" class="flex items-center gap-2">
                    <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    Calcul...
                </span>
            </button>
        </div>
    </div>

    @if($loaded && !empty($data))

        {{-- Boutons export --}}
        <div class="flex flex-wrap gap-3">
            <button wire:click="exportCsv"
                class="flex items-center gap-2 px-4 py-2 bg-emerald-600/10 hover:bg-emerald-600/20 border border-emerald-500/20 text-emerald-400 text-sm font-medium rounded-lg transition-all">
                <i class="ti ti-file-type-csv"></i> Export CSV
            </button>
            <button wire:click="exportExcel"
                class="flex items-center gap-2 px-4 py-2 bg-blue-600/10 hover:bg-blue-600/20 border border-blue-500/20 text-blue-400 text-sm font-medium rounded-lg transition-all">
                <i class="ti ti-file-spreadsheet"></i> Export Excel
            </button>
            <a href="{{ route('reports.print', ['from' => $dateFrom, 'to' => $dateTo, 'client_id' => $clientId ?: '']) }}"
                target="_blank"
                class="flex items-center gap-2 px-4 py-2 bg-red-600/10 hover:bg-red-600/20 border border-red-500/20 text-red-400 text-sm font-medium rounded-lg transition-all">
                <i class="ti ti-printer"></i> Imprimer / PDF
            </a>
        </div>

        {{-- KPIs --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach([
                ['Total Commandes', $data['totalOrders'], 'ti-inbox', 'text-slate-900 dark:text-white', 'bg-slate-500/10'],
                ['Livrées', $data['delivered'], 'ti-circle-check', 'text-emerald-400', 'bg-emerald-500/10'],
                ['Refusées/Annulées', $data['refused'], 'ti-circle-x', 'text-red-400', 'bg-red-500/10'],
                ['Retournées', $data['returned'], 'ti-arrow-back-up', 'text-orange-400', 'bg-orange-500/10'],
            ] as [$label, $count, $icon, $text, $bg])
                <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl {{ $bg }} flex items-center justify-center shrink-0">
                        <i class="ti {{ $icon }} text-xl {{ $text }}"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">{{ $label }}</p>
                        <p class="text-2xl font-bold {{ $text }}">{{ $count }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="glass-card p-4 rounded-2xl text-center">
                <p class="text-2xl font-bold text-indigo-400">{{ $data['deliveryRate'] }}%</p>
                <p class="text-xs text-slate-500 mt-1">Taux de livraison</p>
            </div>
            <div class="glass-card p-4 rounded-2xl text-center">
                <p class="text-xl font-bold text-slate-900 dark:text-white">{{ number_format($data['revenue'], 0, ',', ' ') }}</p>
                <p class="text-xs text-slate-500 mt-1">Chiffre d'affaires</p>
            </div>
            <div class="glass-card p-4 rounded-2xl text-center">
                <p class="text-2xl font-bold text-emerald-400">+{{ number_format($data['stockIn']) }}</p>
                <p class="text-xs text-slate-500 mt-1">Entrées stock</p>
            </div>
            <div class="glass-card p-4 rounded-2xl text-center">
                <p class="text-2xl font-bold text-red-400">-{{ number_format($data['stockOut']) }}</p>
                <p class="text-xs text-slate-500 mt-1">Sorties stock</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Graphique --}}
            <div class="lg:col-span-2 glass-card p-6 rounded-2xl flex flex-col">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-4">Évolution des commandes</h3>
                <div class="flex-1 min-h-[240px] relative">
                    <canvas id="reportChart"
                        data-labels="{{ json_encode($data['days']->keys()->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m'))->values()) }}"
                        data-values="{{ json_encode($data['days']->values()) }}"></canvas>
                </div>
            </div>

            {{-- Répartition statuts + Top pays --}}
            <div class="space-y-4">
                <div class="glass-card p-5 rounded-2xl">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Par statut</h3>
                    @foreach($data['byStatus'] as $status => $count)
                        @php $pct = $data['totalOrders'] > 0 ? round(($count / $data['totalOrders']) * 100) : 0; @endphp
                        <div class="mb-2">
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-slate-400 truncate">{{ $status }}</span>
                                <span class="text-slate-900 dark:text-white font-bold ml-2">{{ $count }}</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full">
                                <div class="h-full bg-indigo-500 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="glass-card p-5 rounded-2xl">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Top Pays</h3>
                    @foreach($data['byCountry'] as $row)
                        <div class="flex justify-between text-xs py-1.5 border-b border-slate-200 dark:border-slate-800 last:border-0">
                            <span class="text-slate-300">{{ $row->customer_country ?: 'Inconnu' }}</span>
                            <span class="text-slate-900 dark:text-white font-bold">{{ $row->total }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Tableau détail --}}
        <div class="glass-card rounded-2xl overflow-hidden">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Détail des commandes ({{ $data['totalOrders'] }})</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100/50 dark:bg-slate-900/50">
                            <th class="px-5 py-3">Réf.</th>
                            <th class="px-5 py-3">Client</th>
                            <th class="px-5 py-3">Destinataire</th>
                            <th class="px-5 py-3">Pays</th>
                            <th class="px-5 py-3">Total</th>
                            <th class="px-5 py-3">Date</th>
                            <th class="px-5 py-3 text-right">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800">
                        @forelse($data['orders']->take(50) as $order)
                            @php
                                $sc = match(true) {
                                    $order->status === 'Livrée' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                    in_array($order->status, ['Refusée','Annulée','Échec de livraison']) => 'bg-red-500/10 text-red-400 border-red-500/20',
                                    in_array($order->status, ['Nouvelle','En attente']) => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                                    default => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20',
                                };
                            @endphp
                            <tr class="hover:bg-slate-100/80 dark:hover:bg-slate-800/30 transition-colors">
                                <td class="px-5 py-2.5 font-mono text-indigo-400 font-bold">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-5 py-2.5 text-slate-400">{{ $order->client?->name ?? '—' }}</td>
                                <td class="px-5 py-2.5 text-slate-900 dark:text-white">{{ $order->customer_name }}</td>
                                <td class="px-5 py-2.5 text-slate-400">{{ $order->customer_country }}</td>
                                <td class="px-5 py-2.5">{{ number_format($order->total, 0, ',', ' ') }}</td>
                                <td class="px-5 py-2.5 text-slate-500">{{ $order->created_at->format('d/m/Y') }}</td>
                                <td class="px-5 py-2.5 text-right">
                                    <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold {{ $sc }}">{{ $order->status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-5 py-8 text-center text-slate-500">Aucune commande sur cette période</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if($data['orders']->count() > 50)
                    <p class="px-5 py-3 text-xs text-slate-500 border-t border-slate-200 dark:border-slate-800">
                        Affichage des 50 premières commandes. Utilisez l'export CSV pour la liste complète.
                    </p>
                @endif
            </div>
        </div>

    @elseif(!$loaded)
        <div class="glass-card rounded-2xl p-16 text-center">
            <i class="ti ti-chart-bar text-5xl text-slate-700 block mb-4"></i>
            <p class="text-slate-500">Sélectionnez une période et cliquez sur <strong class="text-slate-300">Générer</strong></p>
        </div>
    @endif

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('livewire:updated', initReportChart);
        function initReportChart() {
            const canvas = document.getElementById('reportChart');
            if (!canvas) return;
            const existing = Chart.getChart(canvas);
            if (existing) existing.destroy();
            const labels = JSON.parse(canvas.dataset.labels || '[]');
            const values = JSON.parse(canvas.dataset.values || '[]');
            if (!labels.length) return;
            const ctx = canvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 260);
            gradient.addColorStop(0, 'rgba(78,101,182,0.4)');
            gradient.addColorStop(1, 'rgba(78,101,182,0)');
            new Chart(ctx, {
                type: 'line',
                data: { labels, datasets: [{ data: values, borderColor: '#4e65b6', borderWidth: 2, backgroundColor: gradient, fill: true, tension: 0.4, pointRadius: 2, pointHoverRadius: 5 }] },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1e293b', titleColor: '#94a3b8', bodyColor: '#fff', borderColor: '#334155', borderWidth: 1 } },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 9 }, maxTicksLimit: 12 } },
                        y: { beginAtZero: true, grid: { color: 'rgba(51,65,85,0.3)' }, ticks: { color: '#64748b', font: { size: 10 }, precision: 0 } }
                    }
                }
            });
        }
    </script>
    @endpush
</div>
