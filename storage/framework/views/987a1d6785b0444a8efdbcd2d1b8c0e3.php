<div class="space-y-6" wire:poll.30s.visible="refreshDashboard">

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-midnight-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-truck-delivery text-2xl text-midnight-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Expéditions Actives</p>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white"><?php echo e(number_format($stats['active_shipments'])); ?></h3>
            </div>
        </div>
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-clipboard-check text-2xl text-emerald-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Livrées aujourd'hui</p>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white"><?php echo e(number_format($stats['delivered_today'])); ?></h3>
            </div>
        </div>
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-orange-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-alert-triangle text-2xl text-orange-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Stock Faible</p>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white"><?php echo e(number_format($stats['low_stock'])); ?></h3>
            </div>
        </div>
        <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-users text-2xl text-blue-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Nouveaux Clients (mois)</p>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white"><?php echo e(number_format($stats['new_clients'])); ?></h3>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        
        <div class="lg:col-span-2 glass-card p-6 rounded-2xl flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Flux des Commandes</h2>
                    <p class="text-xs text-slate-500">Volume de commandes reçues</p>
                </div>
                <div class="flex gap-2">
                    <button wire:click="setChartPeriod('24h')"
                        class="px-3 py-1 rounded-lg text-[10px] font-bold transition-all <?php echo e($chartPeriod === '24h' ? 'bg-slate-700 text-slate-900 dark:text-white' : 'text-slate-500 hover:bg-slate-200 dark:hover:bg-slate-800'); ?>">24H</button>
                    <button wire:click="setChartPeriod('7j')"
                        class="px-3 py-1 rounded-lg text-[10px] font-bold transition-all <?php echo e($chartPeriod === '7j' ? 'bg-slate-700 text-slate-900 dark:text-white' : 'text-slate-500 hover:bg-slate-200 dark:hover:bg-slate-800'); ?>">7J</button>
                </div>
            </div>
            <div class="flex-1 min-h-[260px] relative">
                <canvas id="ordersChart"
                    data-labels="<?php echo e(json_encode($chartLabels)); ?>"
                    data-values="<?php echo e(json_encode($chartValues)); ?>"></canvas>
            </div>
        </div>

        
        <div class="glass-card p-6 rounded-2xl">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-4">Répartition des statuts</h3>
            <div class="space-y-3">
                <?php
                    $total = $statusStats->sum();
                    $statusColors = [
                        'Livrée' => 'bg-emerald-500', 'Nouvelle' => 'bg-blue-500',
                        'En cours de closing' => 'bg-indigo-500', 'Confirmée' => 'bg-purple-500',
                        'Refusée' => 'bg-red-500', 'Expédiée' => 'bg-cyan-500',
                    ];
                ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $statusStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php $pct = $total > 0 ? round(($count / $total) * 100) : 0; ?>
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-slate-400 truncate"><?php echo e($status); ?></span>
                            <span class="text-slate-900 dark:text-white font-bold ml-2"><?php echo e($count); ?></span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                            <div class="h-full rounded-full <?php echo e($statusColors[$status] ?? 'bg-slate-500'); ?>"
                                style="width: <?php echo e($pct); ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-xs text-slate-500 text-center py-4">Aucune commande</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        
        <div class="glass-card p-6 rounded-2xl">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                <i class="ti ti-world text-slate-400"></i> Top Pays
            </h3>
            <div class="space-y-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $byCountry; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php $pct = $byCountry->sum('total') > 0 ? round(($row->total / $byCountry->sum('total')) * 100) : 0; ?>
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-bold text-slate-500 w-4"><?php echo e($idx + 1); ?></span>
                        <div class="flex-1">
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-slate-300"><?php echo e($row->customer_country); ?></span>
                                <span class="text-slate-900 dark:text-white font-bold"><?php echo e($row->total); ?></span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full">
                                <div class="h-full bg-indigo-500 rounded-full" style="width: <?php echo e($pct); ?>%"></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-xs text-slate-500 text-center py-4">Aucune donnée</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <div class="glass-card p-6 rounded-2xl">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                <i class="ti ti-phone text-slate-400"></i> Agents Closing
            </h3>
            <div class="space-y-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $closerPerf; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-indigo-500 to-blue-500 flex items-center justify-center text-slate-900 dark:text-white font-bold text-xs shrink-0">
                            <?php echo e(strtoupper(substr($agent->name, 0, 1))); ?>

                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between text-xs">
                                <span class="text-slate-300 truncate"><?php echo e($agent->name); ?></span>
                                <span class="text-indigo-400 font-bold ml-1"><?php echo e($agent->delivered_today); ?> livrées</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full mt-1">
                                <div class="h-full bg-indigo-500 rounded-full" style="width: <?php echo e($agent->delivered_today > 0 ? min(($agent->delivered_today / max($agent->total_orders, 1)) * 100, 100) : 0); ?>%"></div>
                            </div>
                            <p class="text-[10px] text-slate-500 mt-0.5"><?php echo e($agent->total_orders); ?> cmd · <?php echo e($agent->confirmed_orders); ?> conf.</p>
                            <p class="text-[10px] font-bold text-emerald-400">+<?php echo e(number_format($agent->daily_revenue, 0, ',', ' ')); ?> F today</p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-xs text-slate-500 text-center py-4">Aucun agent</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <div class="glass-card p-6 rounded-2xl">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                <i class="ti ti-truck text-slate-400"></i> Agents Livraison
            </h3>
            <div class="space-y-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $driverPerf; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-emerald-500 to-teal-500 flex items-center justify-center text-slate-900 dark:text-white font-bold text-xs shrink-0">
                            <?php echo e(strtoupper(substr($driver->name, 0, 1))); ?>

                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between text-xs">
                                <span class="text-slate-300 truncate"><?php echo e($driver->name); ?></span>
                                <span class="text-emerald-400 font-bold ml-1"><?php echo e($driver->delivered_today); ?> livrées</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full mt-1">
                                <div class="h-full bg-emerald-500 rounded-full" style="width: <?php echo e($driver->delivered_today > 0 ? min(($driver->delivered_today / max($driver->total_deliveries, 1)) * 100, 100) : 0); ?>%"></div>
                            </div>
                            <p class="text-[10px] text-slate-500 mt-0.5"><?php echo e($driver->total_deliveries); ?> livr. · <?php echo e($driver->delivered); ?> livrées</p>
                            <p class="text-[10px] font-bold text-emerald-400">+<?php echo e(number_format($driver->daily_revenue, 0, ',', ' ')); ?> F today</p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-xs text-slate-500 text-center py-4">Aucun livreur</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Dernières Commandes</h2>
            <a href="<?php echo e(route('orders')); ?>" wire:navigate class="text-xs text-indigo-400 hover:text-indigo-300 transition-colors">
                Voir tout →
            </a>
        </div>
        
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100/50 dark:bg-slate-900/50">
                        <th class="px-5 py-3">Référence</th>
                        <th class="px-5 py-3">Client Marchand</th>
                        <th class="px-5 py-3">Destinataire</th>
                        <th class="px-5 py-3">Pays</th>
                        <th class="px-5 py-3">Total</th>
                        <th class="px-5 py-3 text-right">Statut</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $sc = match(true) {
                                $order->status === 'Livrée'  => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                in_array($order->status, ['Expédiée','En livraison']) => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                in_array($order->status, ['Refusée','Annulée','Échec de livraison']) => 'bg-red-500/10 text-red-400 border-red-500/20',
                                in_array($order->status, ['Nouvelle','En attente']) => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                                default => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20',
                            };
                        ?>
                        <tr class="hover:bg-slate-100/80 dark:hover:bg-slate-800/30 transition-colors">
                            <td class="px-5 py-3 font-mono text-indigo-400 font-bold">#<?php echo e(str_pad($order->id, 5, '0', STR_PAD_LEFT)); ?></td>
                            <td class="px-5 py-3 text-slate-400"><?php echo e($order->client?->name ?? '—'); ?></td>
                            <td class="px-5 py-3 text-slate-900 dark:text-white font-medium"><?php echo e($order->customer_name); ?></td>
                            <td class="px-5 py-3 text-slate-400"><?php echo e($order->customer_country); ?></td>
                            <td class="px-5 py-3 text-slate-700 dark:text-slate-300"><?php echo e(number_format($order->total, 0, ',', ' ')); ?> F</td>
                            <td class="px-5 py-3 text-right">
                                <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold <?php echo e($sc); ?>"><?php echo e($order->status); ?></span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">Aucune commande</td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <div class="block md:hidden divide-y divide-slate-200 dark:divide-slate-800">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $sc = match(true) {
                        $order->status === 'Livrée'  => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                        in_array($order->status, ['Expédiée','En livraison']) => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                        in_array($order->status, ['Refusée','Annulée','Échec de livraison']) => 'bg-red-500/10 text-red-400 border-red-500/20',
                        in_array($order->status, ['Nouvelle','En attente']) => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                        default => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20',
                    };
                ?>
                <div class="p-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-indigo-400 font-bold text-xs">#<?php echo e(str_pad($order->id, 5, '0', STR_PAD_LEFT)); ?></span>
                        <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold <?php echo e($sc); ?>"><?php echo e($order->status); ?></span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <div>
                            <p class="font-bold text-slate-900 dark:text-white"><?php echo e($order->customer_name); ?></p>
                            <p class="text-[10px] text-slate-400"><?php echo e($order->client?->name ?? 'Client Direct'); ?> · <?php echo e($order->customer_country); ?></p>
                        </div>
                        <span class="font-bold text-slate-900 dark:text-white"><?php echo e(number_format($order->total, 0, ',', ' ')); ?> F</span>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-6 text-center text-slate-500 text-xs">
                    Aucune commande récente
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', initChart);
        document.addEventListener('livewire:navigated', initChart);
        document.addEventListener('livewire:updated', initChart);

        function initChart() {
            const canvas = document.getElementById('ordersChart');
            if (!canvas) return;

            const labels = JSON.parse(canvas.dataset.labels || '[]');
            const values = JSON.parse(canvas.dataset.values || '[]');

            // Détruire l'instance précédente si elle existe
            const existing = Chart.getChart(canvas);
            if (existing) existing.destroy();

            const ctx = canvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(78,101,182,0.4)');
            gradient.addColorStop(1, 'rgba(78,101,182,0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        data: values,
                        borderColor: '#4e65b6',
                        borderWidth: 2.5,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 0,
                        pointHoverRadius: 5,
                        pointHoverBackgroundColor: '#4e65b6',
                        pointHoverBorderColor: '#fff',
                        pointHoverBorderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            mode: 'index', intersect: false,
                            backgroundColor: '#1e293b',
                            titleColor: '#94a3b8', bodyColor: '#fff',
                            borderColor: '#334155', borderWidth: 1,
                            padding: 10, displayColors: false,
                            callbacks: { label: ctx => ctx.parsed.y + ' commande(s)' }
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 10 } } },
                        y: { beginAtZero: true, grid: { color: 'rgba(51,65,85,0.3)' },
                             ticks: { color: '#64748b', font: { size: 10 }, precision: 0 } }
                    }
                }
            });
        }
    </script>
    <?php $__env->stopPush(); ?>
</div>
<?php /**PATH C:\laragon\www\Zelabs\resources\views/livewire/dashboard-admin.blade.php ENDPATH**/ ?>