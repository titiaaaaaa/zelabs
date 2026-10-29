<div class="space-y-6" wire:poll.30s.visible="refreshDashboard">

    
    <div class="glass-card rounded-2xl p-6 flex items-center gap-5">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center text-slate-900 dark:text-white font-bold text-2xl shadow-lg shrink-0">
            <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

        </div>
        <div>
            <h2 class="text-xl font-bold text-slate-900 dark:text-white">Bonjour, <?php echo e(auth()->user()->name); ?> 👋</h2>
            <p class="text-sm text-slate-400"><?php echo e(auth()->user()->client?->name); ?> — Voici l'état de votre activité</p>
        </div>
    </div>

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="glass-card p-5 rounded-2xl">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-slate-500 font-medium">Chiffre d'affaires</p>
                <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                    <i class="ti ti-currency-dollar text-emerald-400 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 dark:text-white"><?php echo e(number_format($revenue, 0, ',', ' ')); ?></p>
            <p class="text-[10px] text-slate-500 mt-1">Commandes livrées</p>
        </div>
        <div class="glass-card p-5 rounded-2xl">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-slate-500 font-medium">Net (après Zelabs)</p>
                <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center">
                    <i class="ti ti-wallet text-blue-400 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 dark:text-white"><?php echo e(number_format($netRevenue, 0, ',', ' ')); ?></p>
            <p class="text-[10px] text-slate-500 mt-1">Net après <?php echo e($zeLabsProducts); ?> produits × <?php echo e(number_format($commissionPerProduct, 0, ',', ' ')); ?> F</p>
        </div>
        <div class="glass-card p-5 rounded-2xl">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-slate-500 font-medium">Commission Zelabs (<?php echo e($zeLabsProducts); ?> produits)</p>
                <div class="w-8 h-8 rounded-lg bg-purple-500/10 flex items-center justify-center">
                    <i class="ti ti-currency-franc text-purple-400 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-purple-400"><?php echo e(number_format($zeLabsFee, 0, ',', ' ')); ?></p>
            <p class="text-[10px] text-slate-500 mt-1"><?php echo e(number_format($commissionPerProduct, 0, ',', ' ')); ?> F × <?php echo e($zeLabsProducts); ?> produits</p>
        </div>
        <div class="glass-card p-5 rounded-2xl">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-slate-500 font-medium">Taux de livraison</p>
                <div class="w-8 h-8 rounded-lg bg-indigo-500/10 flex items-center justify-center">
                    <i class="ti ti-chart-pie text-indigo-400 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 dark:text-white"><?php echo e($deliveryRate); ?>%</p>
            <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full mt-2">
                <div class="h-full bg-indigo-500 rounded-full" style="width: <?php echo e($deliveryRate); ?>%"></div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
            ['Total', $totalOrders, 'ti-inbox', 'text-slate-900 dark:text-white', 'bg-slate-500/10'],
            ['En cours', $inProgress, 'ti-loader', 'text-indigo-400', 'bg-indigo-500/10'],
            ['Livrées', $delivered, 'ti-circle-check', 'text-emerald-400', 'bg-emerald-500/10'],
            ['Refusées/Annulées', $refused, 'ti-circle-x', 'text-red-400', 'bg-red-500/10'],
            ['Retournées', $returned, 'ti-arrow-back-up', 'text-orange-400', 'bg-orange-500/10'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $count, $icon, $textColor, $bgColor]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="glass-card p-4 rounded-2xl flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl <?php echo e($bgColor); ?> flex items-center justify-center shrink-0">
                    <i class="ti <?php echo e($icon); ?> text-lg <?php echo e($textColor); ?>"></i>
                </div>
                <div>
                    <p class="text-[10px] text-slate-500 font-medium"><?php echo e($label); ?></p>
                    <p class="text-xl font-bold <?php echo e($textColor); ?>"><?php echo e($count); ?></p>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        
        <div class="lg:col-span-2 glass-card p-6 rounded-2xl flex flex-col">
            <div class="mb-4">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Évolution des commandes</h3>
                <p class="text-xs text-slate-500">30 derniers jours</p>
            </div>
            <div class="flex-1 min-h-[220px] relative">
                <canvas id="clientChart"
                    data-labels="<?php echo e(json_encode($cLabels)); ?>"
                    data-values="<?php echo e(json_encode($cValues)); ?>"></canvas>
            </div>
        </div>

        
        <div class="space-y-4">
            
            <div class="glass-card p-5 rounded-2xl">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-4">Répartition des statuts</h3>
                <div class="space-y-2.5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $statusBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $pct = $statusBreakdown->sum() > 0 ? round(($count / $statusBreakdown->sum()) * 100) : 0;
                            $color = match(true) {
                                $status === 'Livrée' => 'bg-emerald-500',
                                str_contains($status, 'cours') => 'bg-indigo-500',
                                in_array($status, ['Refusée','Annulée','Échec de livraison']) => 'bg-red-500',
                                in_array($status, ['Nouvelle','En attente']) => 'bg-amber-500',
                                default => 'bg-blue-500',
                            };
                        ?>
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-slate-400 truncate text-[10px]"><?php echo e($status); ?></span>
                                <span class="text-slate-900 dark:text-white font-bold ml-2"><?php echo e($count); ?></span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full">
                                <div class="h-full <?php echo e($color); ?> rounded-full" style="width: <?php echo e($pct); ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            
            <div class="glass-card p-5 rounded-2xl">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Votre Stock</h3>
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="bg-slate-100/50 dark:bg-slate-900/50 rounded-xl p-3 text-center">
                        <p class="text-xl font-bold text-slate-900 dark:text-white"><?php echo e(number_format($totalStock)); ?></p>
                        <p class="text-[10px] text-slate-500">Unités totales</p>
                    </div>
                    <div class="bg-slate-100/50 dark:bg-slate-900/50 rounded-xl p-3 text-center">
                        <p class="text-xl font-bold <?php echo e($lowStockCount > 0 ? 'text-orange-400' : 'text-emerald-400'); ?>"><?php echo e($lowStockCount); ?></p>
                        <p class="text-[10px] text-slate-500">Alertes stock</p>
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $products->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $qty = $product->stock?->quantity ?? 0; ?>
                    <div class="flex items-center justify-between text-xs py-1.5 border-b border-slate-200 dark:border-slate-800 last:border-0">
                        <span class="text-slate-300 truncate flex-1"><?php echo e($product->name); ?></span>
                        <span class="font-bold ml-3 <?php echo e($qty <= ($product->stock?->alert_threshold ?? 5) ? 'text-orange-400' : 'text-slate-900 dark:text-white'); ?>">
                            <?php echo e($qty); ?>

                        </span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-slate-200 dark:border-slate-800">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Mes dernières commandes</h3>
        </div>
        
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
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $sc = match(true) {
                                $order->status === 'Livrée' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                in_array($order->status, ['Expédiée','En livraison']) => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                in_array($order->status, ['Refusée','Annulée','Échec de livraison']) => 'bg-red-500/10 text-red-400 border-red-500/20',
                                in_array($order->status, ['Nouvelle','En attente']) => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                                default => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20',
                            };
                        ?>
                        <tr class="hover:bg-slate-100/80 dark:hover:bg-slate-800/30 transition-colors">
                            <td class="px-5 py-3 font-mono text-indigo-400 font-bold">#<?php echo e(str_pad($order->id, 5, '0', STR_PAD_LEFT)); ?></td>
                            <td class="px-5 py-3 text-slate-900 dark:text-white font-medium"><?php echo e($order->customer_name); ?></td>
                            <td class="px-5 py-3 text-slate-400"><?php echo e($order->customer_city); ?></td>
                            <td class="px-5 py-3 text-slate-500"><?php echo e($order->created_at->format('d/m/Y')); ?></td>
                            <td class="px-5 py-3"><?php echo e(number_format($order->total, 0, ',', ' ')); ?> F</td>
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
                        $order->status === 'Livrée' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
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
                            <p class="text-[10px] text-slate-400"><?php echo e($order->customer_city); ?> · <?php echo e($order->created_at->format('d/m/Y')); ?></p>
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
    <?php $__env->stopPush(); ?>
</div>
<?php /**PATH C:\laragon\www\Zelabs\resources\views/livewire/dashboard-client.blade.php ENDPATH**/ ?>