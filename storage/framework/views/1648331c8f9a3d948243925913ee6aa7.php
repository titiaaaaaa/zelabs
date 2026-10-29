<div class="space-y-6" wire:poll.10s.visible>

    
    <div class="glass-card rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-midnight-500/10 flex items-center justify-center shrink-0">
                <i class="ti ti-package-export text-xl text-midnight-400"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">Préparez les colis attribués aux livreurs et validez leur préparation.</p>
            </div>
        </div>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="glass-card rounded-xl px-4 py-3 flex items-center gap-3 border border-emerald-500/20">
            <i class="ti ti-circle-check text-emerald-400 text-xl"></i>
            <span class="text-sm text-emerald-400"><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="relative w-full sm:w-72">
        <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Rechercher par ID, client..."
               class="w-full pl-9 pr-4 py-2 bg-white dark:bg-midnight-900 border border-slate-200 dark:border-slate-800 rounded-xl text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-midnight-500">
    </div>

    
    <div class="glass-card rounded-2xl p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i class="ti ti-clock text-amber-500"></i>
                Commandes à préparer (<?php echo e($pendingPreparation->total()); ?>)
            </h2>
            <span class="text-xs text-slate-400 dark:text-slate-500">Livreur affecté</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pendingPreparation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="bg-white dark:bg-slate-800/60 p-5 rounded-2xl border border-slate-200 dark:border-slate-700/60 space-y-4 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-xs font-bold text-indigo-500 dark:text-indigo-400">#<?php echo e(str_pad($order->id, 5, '0', STR_PAD_LEFT)); ?></span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">
                            En attente prépa
                        </span>
                    </div>

                    <div>
                        <p class="font-bold text-sm text-slate-900 dark:text-white"><?php echo e($order->customer_name); ?></p>
                        <p class="text-xs text-slate-500 dark:text-slate-400"><?php echo e($order->customer_phone); ?> - <?php echo e($order->customer_city); ?></p>
                    </div>

                    
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-700/50 space-y-2">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Articles à emballer :</p>
                        <ul class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_2 = true; $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <li class="py-1.5 flex justify-between items-center text-slate-700 dark:text-slate-300">
                                    <span><?php echo e($item->product->name ?? 'Produit'); ?></span>
                                    <span class="font-bold px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-white">x<?php echo e($item->quantity); ?></span>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                <li class="py-1 text-slate-400 dark:text-slate-500 italic">Aucun détail produit</li>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </ul>
                    </div>

                    <div class="flex items-center justify-between text-xs pt-1 border-t border-slate-200/50 dark:border-slate-700/50">
                        <span class="text-slate-500 dark:text-slate-400">Livreur désigné :</span>
                        <span class="font-bold text-indigo-500 dark:text-indigo-400"><?php echo e($order->deliveryAgent->name ?? '-'); ?></span>
                    </div>

                    <button wire:click="markAsPrepared(<?php echo e($order->id); ?>)"
                            class="w-full py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl text-xs transition-colors flex items-center justify-center gap-2 shadow-sm">
                        <i class="ti ti-check text-base"></i>
                        <span>Marquer comme préparée</span>
                    </button>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-span-full py-12 text-center text-slate-400 dark:text-slate-500">
                    <i class="ti ti-package-off text-4xl block mb-2 opacity-30"></i>
                    Aucune commande en attente de préparation pour le moment.
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div><?php echo e($pendingPreparation->links()); ?></div>
    </div>

    
    <div class="glass-card rounded-2xl p-6 space-y-4">
        <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
            <i class="ti ti-circle-check text-emerald-500"></i>
            Historique des commandes préparées (<?php echo e($preparedOrders->total()); ?>)
        </h2>

        
        <div class="block md:hidden divide-y divide-slate-200 dark:divide-slate-800">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $preparedOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $po): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="py-3.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-mono font-bold text-indigo-500 text-xs">#<?php echo e(str_pad($po->id, 5, '0', STR_PAD_LEFT)); ?></span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Préparée</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 dark:text-white text-sm"><?php echo e($po->customer_name); ?></h4>
                        <p class="text-xs text-slate-400 mt-0.5">Livreur: <span class="font-semibold text-slate-300"><?php echo e($po->deliveryAgent->name ?? '-'); ?></span></p>
                    </div>
                    <div class="p-2 rounded-xl bg-slate-100/70 dark:bg-slate-900/60 border border-slate-200/50 dark:border-slate-800/50 text-xs flex justify-between items-center">
                        <div class="space-y-0.5">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_2 = true; $__currentLoopData = $po->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <div class="text-slate-800 dark:text-slate-200 font-medium">
                                    <?php echo e($item->product?->name ?? 'Produit'); ?> <span class="text-indigo-400 font-bold">(x<?php echo e($item->quantity); ?>)</span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                <span class="text-slate-400 italic text-[11px]">-</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <span class="text-[10px] text-slate-400"><?php echo e($po->updated_at->format('d/m/Y H:i')); ?></span>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="py-6 text-center text-xs text-slate-500">Aucune commande récemment préparée.</div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200 dark:border-slate-800">
                        <th class="py-3 px-4">Réf</th>
                        <th class="py-3 px-4">Destinataire</th>
                        <th class="py-3 px-4">Produits</th>
                        <th class="py-3 px-4">Livreur</th>
                        <th class="py-3 px-4">Statut</th>
                        <th class="py-3 px-4">Date Préparation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs text-slate-700 dark:text-slate-300">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $preparedOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $po): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-indigo-500 dark:text-indigo-400">#<?php echo e(str_pad($po->id, 5, '0', STR_PAD_LEFT)); ?></td>
                            <td class="py-3 px-4"><?php echo e($po->customer_name); ?></td>
                            <td class="py-3 px-4">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_2 = true; $__currentLoopData = $po->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                    <div class="font-medium text-slate-900 dark:text-white text-xs">
                                        <?php echo e($item->product?->name ?? 'Produit'); ?>

                                        <span class="text-indigo-400 font-bold text-[11px]">(x<?php echo e($item->quantity); ?>)</span>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                    <span class="text-slate-400 italic text-[11px]">-</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-900 dark:text-white"><?php echo e($po->deliveryAgent->name ?? '-'); ?></td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                                    Préparée
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-400 dark:text-slate-500"><?php echo e($po->updated_at->format('d/m/Y H:i')); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400 dark:text-slate-500">Aucune commande récemment préparée.</td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <div><?php echo e($preparedOrders->links()); ?></div>
    </div>

</div>
<?php /**PATH C:\laragon\www\Zelabs\resources\views/livewire/stock-manager/stock-order-preparation.blade.php ENDPATH**/ ?>