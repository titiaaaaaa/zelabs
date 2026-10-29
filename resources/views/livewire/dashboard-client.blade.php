<div class="space-y-6" wire:poll.30s.visible="refreshDashboard">

    {{-- Bienvenue --}}
    <div class="glass-card rounded-2xl p-6 flex items-center gap-5">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center text-slate-900 dark:text-white font-bold text-2xl shadow-lg shrink-0">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div>
            <h2 class="text-xl font-bold text-slate-900 dark:text-white">Bonjour, {{ auth()->user()->name }} 👋</h2>
            <p class="text-sm text-slate-400">{{ auth()->user()->client?->name }} — Voici l'état de votre activité</p>
        </div>
    </div>

    {{-- KPIs financiers --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="glass-card p-5 rounded-2xl">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-slate-500 font-medium">Chiffre d'affaires</p>
                <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                    <i class="ti ti-currency-dollar text-emerald-400 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($revenue, 0, ',', ' ') }}</p>
            <p class="text-[10px] text-slate-500 mt-1">Commandes livrées</p>
        </div>
        <div class="glass-card p-5 rounded-2xl">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-slate-500 font-medium">Net (après Zelabs)</p>
                <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center">
                    <i class="ti ti-wallet text-blue-400 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($netRevenue, 0, ',', ' ') }}</p>
            <p class="text-[10px] text-slate-500 mt-1">Net après {{ $zeLabsProducts }} produits × {{ number_format($commissionPerProduct, 0, ',', ' ') }} F</p>
        </div>
        <div class="glass-card p-5 rounded-2xl">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-slate-500 font-medium">Commission Zelabs ({{ $zeLabsProducts }} produits)</p>
                <div class="w-8 h-8 rounded-lg bg-purple-500/10 flex items-center justify-center">
                    <i class="ti ti-currency-franc text-purple-400 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-purple-400">{{ number_format($zeLabsFee, 0, ',', ' ') }}</p>
            <p class="text-[10px] text-slate-500 mt-1">{{ number_format($commissionPerProduct, 0, ',', ' ') }} F × {{ $zeLabsProducts }} produits</p>
        </div>
        <div class="glass-card p-5 rounded-2xl">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-slate-500 font-medium">Taux de livraison</p>
                <div class="w-8 h-8 rounded-lg bg-indigo-500/10 flex items-center justify-center">
                    <i class="ti ti-chart-pie text-indigo-400 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ $deliveryRate }}%</p>
            <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full mt-2">
                <div class="h-full bg-indigo-500 rounded-full" style="width: {{ $deliveryRate }}%"></div>
            </div>
        </div>
    </div>

    {{-- Stats commandes --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        @foreach([
            ['Total', $totalOrders, 'ti-inbox', 'text-slate-900 dark:text-white', 'bg-slate-500/10'],
            ['En cours', $inProgress, 'ti-loader', 'text-indigo-400', 'bg-indigo-500/10'],
            ['Livrées', $delivered, 'ti-circle-check', 'text-emerald-400', 'bg-emerald-500/10'],
            ['Refusées/Annulées', $refused, 'ti-circle-x', 'text-red-400', 'bg-red-500/10'],
            ['Retournées', $returned, 'ti-arrow-back-up', 'text-orange-400', 'bg-orange-500/10'],
        ] as [$label, $count, $icon, $textColor, $bgColor])
            <div class="glass-card p-4 rounded-2xl flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl {{ $bgColor }} flex items-center justify-center shrink-0">
                    <i class="ti {{ $icon }} text-lg {{ $textColor }}"></i>
                </div>
                <div>
                    <p class="text-[10px] text-slate-500 font-medium">{{ $label }}</p>
                    <p class="text-xl font-bold {{ $textColor }}">{{ $count }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Graphique évolution --}}
        <div class="lg:col-span-2 glass-card p-6 rounded-2xl flex flex-col">
            <div class="mb-4">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Évolution des commandes</h3>
                <p class="text-xs text-slate-500">30 derniers jours</p>
            </div>
            <div class="flex-1 min-h-[220px] relative">
                <canvas id="clientChart"
                    data-labels="{{ json_encode($cLabels) }}"
                    data-values="{{ json_encode($cValues) }}"></canvas>
            </div>
        </div>

        {{-- Répartition statuts + Stock --}}
        <div class="space-y-4">
            {{-- Répartition --}}
            <div class="glass-card p-5 rounded-2xl">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-4">Répartition des statuts</h3>
                <div class="space-y-2.5">
                    @foreach($statusBreakdown as $status => $count)
                        @php
                            $pct = $statusBreakdown->sum() > 0 ? round(($count / $statusBreakdown->sum()) * 100) : 0;
                            $color = match(true) {
                                $status === 'Livrée' => 'bg-emerald-500',
                                str_contains($status, 'cours') => 'bg-indigo-500',
                                in_array($status, ['Refusée','Annulée','Échec de livraison']) => 'bg-red-500',
                                in_array($status, ['Nouvelle','En attente']) => 'bg-amber-500',
                                default => 'bg-blue-500',
                            };
                        @endphp
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-slate-400 truncate text-[10px]">{{ $status }}</span>
                                <span class="text-slate-900 dark:text-white font-bold ml-2">{{ $count }}</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full">
                                <div class="h-full {{ $color }} rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Stock --}}
            <div class="glass-card p-5 rounded-2xl">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Votre Stock</h3>
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="bg-slate-100/50 dark:bg-slate-900/50 rounded-xl p-3 text-center">
                        <p class="text-xl font-bold text-slate-900 dark:text-white">{{ number_format($totalStock) }}</p>
                        <p class="text-[10px] text-slate-500">Unités totales</p>
                    </div>
                    <div class="bg-slate-100/50 dark:bg-slate-900/50 rounded-xl p-3 text-center">
                        <p class="text-xl font-bold {{ $lowStockCount > 0 ? 'text-orange-400' : 'text-emerald-400' }}">{{ $lowStockCount }}</p>
                        <p class="text-[10px] text-slate-500">Alertes stock</p>
                    </div>
                </div>
                @foreach($products->take(4) as $product)
                    @php $qty = $product->stock?->quantity ?? 0; @endphp
                    <div class="flex items-center justify-between text-xs py-1.5 border-b border-slate-200 dark:border-slate-800 last:border-0">
                        <span class="text-slate-300 truncate flex-1">{{ $product->name }}</span>
                        <span class="font-bold ml-3 {{ $qty <= ($product->stock?->alert_threshold ?? 5) ? 'text-orange-400' : 'text-slate-900 dark:text-white' }}">
                            {{ $qty }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Dernières commandes --}}
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-slate-200 dark:border-slate-800">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Mes dernières commandes</h3>
        </div>
        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100/50 dark:bg-slate-900/50">
                        <th class="px-5 py-3">Référence</th>
                        <th class="px-5 py-3">Destinataire</th>
                        <th class="px-5 py-3">Ville</th>
                        <th class="px-5 py-3">Date</th>
                        <th class="px-5 py-3">Total</th>
                        <th class="px-5 py-3 text-right">Statut</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($recentOrders as $order)
                        @php
                            $sc = match(true) {
                                $order->status === 'Livrée' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                in_array($order->status, ['Expédiée','En livraison']) => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                in_array($order->status, ['Refusée','Annulée','Échec de livraison']) => 'bg-red-500/10 text-red-400 border-red-500/20',
                                in_array($order->status, ['Nouvelle','En attente']) => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                                default => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20',
                            };
                        @endphp
                        <tr class="hover:bg-slate-100/80 dark:hover:bg-slate-800/30 transition-colors">
                            <td class="px-5 py-3 font-mono text-indigo-400 font-bold">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-5 py-3 text-slate-900 dark:text-white font-medium">{{ $order->customer_name }}</td>
                            <td class="px-5 py-3 text-slate-400">{{ $order->customer_city }}</td>
                            <td class="px-5 py-3 text-slate-500">{{ $order->created_at->format('d/m/Y') }}</td>
                            <td class="px-5 py-3">{{ number_format($order->total, 0, ',', ' ') }} F</td>
                            <td class="px-5 py-3 text-right">
                                <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold {{ $sc }}">{{ $order->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">Aucune commande</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="block md:hidden divide-y divide-slate-200 dark:divide-slate-800">
            @forelse($recentOrders as $order)
                @php
                    $sc = match(true) {
                        $order->status === 'Livrée' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                        in_array($order->status, ['Expédiée','En livraison']) => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                        in_array($order->status, ['Refusée','Annulée','Échec de livraison']) => 'bg-red-500/10 text-red-400 border-red-500/20',
                        in_array($order->status, ['Nouvelle','En attente']) => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                        default => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20',
                    };
                @endphp
                <div class="p-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-indigo-400 font-bold text-xs">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                        <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold {{ $sc }}">{{ $order->status }}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <div>
                            <p class="font-bold text-slate-900 dark:text-white">{{ $order->customer_name }}</p>
                            <p class="text-[10px] text-slate-400">{{ $order->customer_city }} · {{ $order->created_at->format('d/m/Y') }}</p>
                        </div>
                        <span class="font-bold text-slate-900 dark:text-white">{{ number_format($order->total, 0, ',', ' ') }} F</span>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-slate-500 text-xs">
                    Aucune commande récente
                </div>
            @endforelse
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', initClientChart);
        document.addEventListener('livewire:navigated', initClientChart);
        document.addEventListener('livewire:updated', initClientChart);

        function initClientChart() {
            const canvas = document.getElementById('clientChart');
            if (!canvas) return;
            const existing = Chart.getChart(canvas);
            if (existing) existing.destroy();

            const labels = JSON.parse(canvas.dataset.labels || '[]');
            const values = JSON.parse(canvas.dataset.values || '[]');
            const ctx = canvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 250);
            gradient.addColorStop(0, 'rgba(99,129,200,0.4)');
            gradient.addColorStop(1, 'rgba(99,129,200,0)');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        data: values,
                        backgroundColor: gradient,
                        borderColor: '#6381c8',
                        borderWidth: 1.5,
                        borderRadius: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1e293b', titleColor: '#94a3b8',
                            bodyColor: '#fff', borderColor: '#334155', borderWidth: 1,
                            padding: 10, displayColors: false,
                            callbacks: { label: ctx => ctx.parsed.y + ' commande(s)' }
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 9 }, maxTicksLimit: 10 } },
                        y: { beginAtZero: true, grid: { color: 'rgba(51,65,85,0.3)' },
                             ticks: { color: '#64748b', font: { size: 10 }, precision: 0 } }
                    }
                }
            });
        }
    </script>
    @endpush
</div>
