<div class="relative" x-data="{ open: <?php if ((object) ('open') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('open'->value()); ?>')<?php echo e('open'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('open'); ?>')<?php endif; ?> }">

    
    <button wire:click="toggle"
        class="p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-200 dark:hover:bg-slate-800 rounded-lg transition-all relative">
        <i class="ti ti-bell text-xl"></i>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadCount > 0): ?>
            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full border-2 border-midnight-950 animate-pulse"></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </button>

    
    <div x-show="open"
        @click.away="open = false; $wire.open = false"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 translate-y-1"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute right-0 top-12 w-96 glass-card rounded-2xl shadow-2xl shadow-black/50 z-[200] overflow-hidden border border-slate-300 dark:border-slate-700/50"
        style="display:none;">

        
        <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Notifications</h3>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadCount > 0): ?>
                    <span class="px-1.5 py-0.5 bg-red-500/20 text-red-400 text-[10px] font-bold rounded-full"><?php echo e($unreadCount); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadCount > 0): ?>
                <button wire:click="markAllRead" class="text-[10px] text-indigo-400 hover:text-indigo-300 transition-colors">
                    Tout marquer lu
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="max-h-[420px] overflow-y-auto divide-y divide-slate-200 dark:divide-slate-800">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $data  = $notif->data;
                    $read  = !is_null($notif->read_at);
                    $color = $data['color'] ?? 'blue';
                    $icon  = $data['icon'] ?? 'ti-bell';
                ?>
                <div class="px-5 py-4 flex items-start gap-3 <?php echo e($read ? 'opacity-60' : 'bg-slate-800/20'); ?> hover:bg-slate-200 dark:hover:bg-slate-800/30 transition-colors group">
                    <div class="w-9 h-9 rounded-xl bg-<?php echo e($color); ?>-500/10 flex items-center justify-center shrink-0 mt-0.5">
                        <i class="ti <?php echo e($icon); ?> text-<?php echo e($color); ?>-400 text-base"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-slate-900 dark:text-white leading-snug">
                            <?php echo e($data['order_ref'] ?? ''); ?> - <?php echo e($data['customer_name'] ?? ''); ?>

                        </p>
                        <p class="text-[10px] text-slate-400 mt-0.5">
                            <span class="line-through text-slate-600"><?php echo e($data['old_status'] ?? ''); ?></span>
                            <i class="ti ti-arrow-right text-[9px] mx-1"></i>
                            <span class="text-<?php echo e($color); ?>-400 font-medium"><?php echo e($data['new_status'] ?? ''); ?></span>
                        </p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($data['changed_by'])): ?>
                            <p class="text-[10px] text-slate-600 mt-0.5">par <?php echo e($data['changed_by']); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <p class="text-[10px] text-slate-600 mt-1"><?php echo e($notif->created_at->diffForHumans()); ?></p>
                    </div>
                    <div class="flex flex-col gap-1 opacity-0 group-hover:opacity-100 transition-opacity shrink-0">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$read): ?>
                            <button wire:click="markRead('<?php echo e($notif->id); ?>')"
                                class="p-1 text-slate-500 hover:text-indigo-400 rounded" title="Marquer lu">
                                <i class="ti ti-check text-xs"></i>
                            </button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <button wire:click="deleteNotification('<?php echo e($notif->id); ?>')"
                            class="p-1 text-slate-500 hover:text-red-400 rounded" title="Supprimer">
                            <i class="ti ti-x text-xs"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="px-5 py-12 text-center">
                    <i class="ti ti-bell-off text-3xl text-slate-700 block mb-2"></i>
                    <p class="text-xs text-slate-500">Aucune notification</p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notifications->count() > 0): ?>
            <div class="px-5 py-3 border-t border-slate-200 dark:border-slate-800 text-center">
                <p class="text-[10px] text-slate-600"><?php echo e($notifications->count()); ?> notification(s) affichée(s)</p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH C:\laragon\www\Zelabs\resources\views/livewire/notification-bell.blade.php ENDPATH**/ ?>