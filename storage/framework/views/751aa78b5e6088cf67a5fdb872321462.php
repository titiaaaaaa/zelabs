<div class="space-y-6">

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="glass-card rounded-xl px-4 py-3 flex items-center gap-3 border border-emerald-500/20">
            <i class="ti ti-circle-check text-emerald-400 text-xl"></i>
            <span class="text-sm text-emerald-400"><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div x-data="{ showMobileFilters: false }" class="space-y-3">
        <div class="glass-card rounded-2xl p-4 md:p-5 border border-slate-200 dark:border-slate-800 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3 md:gap-4">
            
            
            <div class="relative flex-1">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
                <input wire:model.live.debounce.300ms="search" type="text"
                    placeholder="Nom, téléphone, ID..."
                    class="w-full pl-9 pr-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
            </div>

            
            <div class="flex items-center gap-2 md:hidden">
                <button @click="showMobileFilters = true" type="button"
                    class="flex-1 py-2 px-3 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs font-bold text-slate-700 dark:text-slate-300 flex items-center justify-center gap-2 relative">
                    <i class="ti ti-adjustments-horizontal text-base text-indigo-500"></i>
                    <span>Filtres</span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statusFilter || $clientFilter): ?>
                        <span class="w-2 h-2 bg-indigo-500 rounded-full animate-ping"></span>
                        <span class="w-2 h-2 bg-indigo-500 rounded-full absolute top-2 right-2"></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </button>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->canEdit()): ?>
                    <button wire:click="openCreateModal"
                        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition-colors inline-flex items-center justify-center gap-1 shrink-0">
                        <i class="ti ti-plus"></i> Créer
                    </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div class="hidden md:flex items-center gap-3">
                <select wire:model.live="statusFilter"
                    class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    <option value="">Tous les statuts</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s); ?>"><?php echo e($s); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>

                <select wire:model.live="clientFilter"
                    class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    <option value="">Tous les clients</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </select>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->canEdit()): ?>
                    <button wire:click="openCreateModal"
                        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition-colors inline-flex items-center justify-center gap-2 shrink-0">
                        <i class="ti ti-plus"></i> Nouvelle commande
                    </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <div x-show="showMobileFilters"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-full"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-full"
             class="fixed inset-x-0 bottom-0 z-[200] md:hidden"
             style="display: none;">
            
            
            <div @click="showMobileFilters = false" class="fixed inset-0 bg-black/70 backdrop-blur-sm -z-10"></div>

            
            <div class="bg-white dark:bg-midnight-950 rounded-t-3xl p-6 pb-28 border-t border-slate-200 dark:border-slate-800 shadow-2xl space-y-5 max-h-[85vh] overflow-y-auto">
                <div class="w-12 h-1.5 bg-slate-300 dark:bg-slate-700 rounded-full mx-auto mb-2"></div>

                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <i class="ti ti-adjustments-horizontal text-indigo-500"></i>
                        Filtres & Tri des Commandes
                    </h3>
                    <button @click="showMobileFilters = false" class="p-1.5 rounded-lg text-slate-400 hover:text-white">
                        <i class="ti ti-x text-xl"></i>
                    </button>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 block">Statut de la commande</label>
                        <select wire:model.live="statusFilter"
                            class="w-full bg-slate-100 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-semibold rounded-xl p-3 focus:ring-2 focus:ring-indigo-500">
                            <option value="">Tous les statuts</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($s); ?>"><?php echo e($s); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 block">Client marchand</label>
                        <select wire:model.live="clientFilter"
                            class="w-full bg-slate-100 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-semibold rounded-xl p-3 focus:ring-2 focus:ring-indigo-500">
                            <option value="">Tous les clients</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button wire:click="$set('statusFilter', ''); $set('clientFilter', '')" @click="showMobileFilters = false"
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
    </div>

    
    <div class="glass-card rounded-2xl overflow-hidden">

        
        <div class="block md:hidden divide-y divide-slate-200 dark:divide-slate-800">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="p-4 space-y-3 hover:bg-slate-100/50 dark:hover:bg-slate-800/20 transition-colors">
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-indigo-500 dark:text-indigo-400 font-bold text-sm">#<?php echo e(str_pad($order->id, 5, '0', STR_PAD_LEFT)); ?></span>
                            <span class="text-[11px] text-slate-400">• <?php echo e($order->created_at->format('d/m/Y')); ?></span>
                        </div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full border text-[10px] font-bold <?php echo e($this->getStatusColor($order->status)); ?>">
                            <?php echo e($order->status); ?>

                        </span>
                    </div>

                    
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="font-bold text-slate-900 dark:text-white text-sm leading-tight"><?php echo e($order->customer_name); ?></h4>
                            <p class="text-slate-500 text-xs mt-0.5"><i class="ti ti-map-pin text-slate-400"></i> <?php echo e($order->customer_address); ?></p>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->customer_phone): ?>
                            <a href="tel:<?php echo e($order->customer_phone); ?>" class="flex items-center gap-1 text-xs px-2.5 py-1 rounded-lg bg-emerald-500/10 text-emerald-500 border border-emerald-500/20 font-medium shrink-0">
                                <i class="ti ti-phone text-sm"></i>
                                Appeler
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    
                    <div class="p-2.5 rounded-xl bg-slate-100/70 dark:bg-slate-900/60 border border-slate-200/50 dark:border-slate-800/50 text-xs flex justify-between items-center">
                        <div class="space-y-0.5 flex-1 pr-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_2 = true; $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <div class="text-slate-700 dark:text-slate-300 font-medium">
                                    <?php echo e($item->product?->name ?? 'Produit'); ?> <span class="text-indigo-500 font-bold">(x<?php echo e($item->quantity); ?>)</span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                <span class="text-slate-400 italic text-[11px]">Aucun article</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="font-bold text-slate-900 dark:text-white text-sm shrink-0">
                            <?php echo e(number_format($order->total, 0, ',', ' ')); ?> FCFA
                        </div>
                    </div>

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->canEditNotes()): ?>
                        <div class="flex items-center gap-1.5 pt-1">
                            <input type="text" wire:model.defer="orderNotes.<?php echo e($order->id); ?>"
                                class="flex-1 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-xs rounded-lg px-2.5 py-1.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none"
                                placeholder="Note closing...">
                            <button wire:click="saveNotes(<?php echo e($order->id); ?>)" type="button"
                                class="px-2.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold transition-colors">
                                OK
                            </button>
                        </div>
                    <?php elseif($order->notes): ?>
                        <div class="text-[11px] text-slate-500 bg-slate-100/50 dark:bg-slate-900/40 p-2 rounded-lg italic">
                            <i class="ti ti-notes text-slate-400"></i> <?php echo e($order->notes); ?>

                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->canEdit()): ?>
                        <div class="flex items-center justify-end gap-2 pt-1 border-t border-slate-200/50 dark:border-slate-800/50">
                            <button wire:click="viewOrder(<?php echo e($order->id); ?>)" class="px-3 py-1.5 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-lg text-xs font-medium flex items-center gap-1">
                                <i class="ti ti-eye"></i> Voir
                            </button>
                            <button wire:click="editOrder(<?php echo e($order->id); ?>)" class="px-3 py-1.5 bg-indigo-500/10 text-indigo-500 rounded-lg text-xs font-medium flex items-center gap-1">
                                <i class="ti ti-pencil"></i> Modifier
                            </button>
                            <button wire:click="deleteOrder(<?php echo e($order->id); ?>)" wire:confirm="Supprimer cette commande ?" class="px-3 py-1.5 bg-red-500/10 text-red-500 rounded-lg text-xs font-medium flex items-center gap-1">
                                <i class="ti ti-trash"></i> Supprimer
                            </button>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-8 text-center text-slate-500">
                    <i class="ti ti-inbox text-3xl block mb-2 opacity-30"></i>
                    Aucune commande trouvée
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100/50 dark:bg-slate-900/50">
                        <th class="px-5 py-3">Référence</th>
                        <th class="px-5 py-3">Date</th>
                        <th class="px-5 py-3">Destinataire</th>
                        <th class="px-5 py-3">Produits</th>
                        <th class="px-5 py-3">Téléphone</th>
                        <th class="px-5 py-3">Commentaire</th>
                        <th class="px-5 py-3">Total</th>
                        <th class="px-5 py-3">Statut</th>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->canEdit()): ?>
                            <th class="px-5 py-3 text-right">Actions</th>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tr>
                </thead>
                <tbody class="text-xs text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-100/80 dark:hover:bg-slate-800/30 transition-colors">
                            <td class="px-5 py-3 font-mono text-indigo-400 font-bold">#<?php echo e(str_pad($order->id, 5, '0', STR_PAD_LEFT)); ?></td>
                            <td class="px-5 py-3 text-slate-500"><?php echo e($order->created_at->format('d/m/Y')); ?></td>
                            <td class="px-5 py-3">
                                <div class="font-medium text-slate-900 dark:text-white"><?php echo e($order->customer_name); ?></div>
                                <div class="text-slate-500 text-[10px]"><?php echo e($order->customer_address); ?></div>
                            </td>
                            
                            <td class="px-5 py-3">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_2 = true; $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                    <div class="font-medium text-slate-900 dark:text-white text-xs leading-tight">
                                        <?php echo e($item->product?->name ?? 'Produit'); ?>

                                        <span class="text-indigo-400 font-bold text-[11px]">(x<?php echo e($item->quantity); ?>)</span>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                    <span class="text-slate-400 italic text-[11px]">-</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="px-5 py-3 text-slate-500"><?php echo e($order->customer_phone); ?></td>
                             <td class="px-5 py-3">
                                 <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->canEditNotes()): ?>
                                     <div class="flex items-start gap-1">
                                         <textarea wire:model.defer="orderNotes.<?php echo e($order->id); ?>" rows="2"
                                             class="flex-1 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-[10px] rounded-lg px-2 py-1.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none resize-none leading-tight"
                                             placeholder="Saisir les infos de closing..."></textarea>
                                         <button wire:click="saveNotes(<?php echo e($order->id); ?>)" type="button"
                                             class="mt-0.5 p-1.5 bg-indigo-500 hover:bg-indigo-600 text-white rounded text-[10px] transition-colors"
                                             title="Enregistrer le commentaire">
                                             <i class="ti ti-check text-xs"></i>
                                         </button>
                                     </div>
                                 <?php else: ?>
                                     <span class="text-slate-600 dark:text-slate-400 text-[10px] leading-tight block max-w-[200px]" title="<?php echo e($order->notes ?? ''); ?>">
                                         <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->notes): ?>
                                             <span class="line-clamp-2"><?php echo e($order->notes); ?></span>
                                         <?php else: ?>
                                             <span class="text-slate-400 italic">-</span>
                                         <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                     </span>
                                 <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                             </td>
                            <td class="px-5 py-3 text-slate-900 dark:text-white font-semibold whitespace-nowrap"><?php echo e(number_format($order->total, 0, ',', ' ')); ?> FCFA</td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full border text-[10px] font-bold whitespace-nowrap <?php echo e($this->getStatusColor($order->status)); ?>">
                                    <?php echo e($order->status); ?>

                                </span>
                            </td>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->canEdit()): ?>
                                <td class="px-5 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button wire:click="viewOrder(<?php echo e($order->id); ?>)"
                                            class="p-1.5 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all" title="Voir">
                                            <i class="ti ti-eye text-sm"></i>
                                        </button>
                                        <button wire:click="editOrder(<?php echo e($order->id); ?>)"
                                            class="p-1.5 text-slate-400 hover:text-indigo-400 hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all" title="Modifier">
                                            <i class="ti ti-pencil text-sm"></i>
                                        </button>
                                        <button wire:click="deleteOrder(<?php echo e($order->id); ?>)"
                                            wire:confirm="Supprimer cette commande ?"
                                            class="p-1.5 text-slate-400 hover:text-red-400 hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all" title="Supprimer">
                                            <i class="ti ti-trash text-sm"></i>
                                        </button>
                                    </div>
                                </td>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="<?php echo e($this->canEdit() ? 9 : 8); ?>" class="px-5 py-12 text-center text-slate-500">
                                <i class="ti ti-inbox text-4xl block mb-2 opacity-30"></i>
                                Aucune commande trouvée
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($orders->hasPages()): ?>
            <div class="px-5 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
                <span><?php echo e($orders->firstItem()); ?>&ndash;<?php echo e($orders->lastItem()); ?> sur <?php echo e($orders->total()); ?></span>
                <div class="flex gap-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($orders->onFirstPage()): ?>
                        <span class="px-3 py-1.5 rounded-lg bg-slate-200/50 dark:bg-slate-800/50 text-slate-600 cursor-not-allowed">←</span>
                    <?php else: ?>
                        <button wire:click="previousPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">←</button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($orders->hasMorePages()): ?>
                        <button wire:click="nextPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">→</button>
                    <?php else: ?>
                        <span class="px-3 py-1.5 rounded-lg bg-slate-200/50 dark:bg-slate-800/50 text-slate-600 cursor-not-allowed">→</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showModal && $this->canEdit()): ?>
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-3 sm:p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showModal', false)"></div>
            <div class="relative w-full max-w-xl sm:max-w-2xl glass-card rounded-2xl p-4 sm:p-6 shadow-2xl z-10 max-h-[85vh] sm:max-h-[90vh] overflow-y-auto my-auto">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                        <?php echo e($selectedOrderId ? 'Modifier la commande' : 'Nouvelle commande'); ?>

                    </h2>
                    <button wire:click="$set('showModal', false)" class="p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <div class="col-span-1 sm:col-span-2">
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Client marchand *</label>
                        <select wire:model="form.client_id"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            <option value="">Sélectionner un client</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.client_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-400 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Nom du destinataire *</label>
                        <input wire:model="form.customer_name" type="text"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-400 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Téléphone *</label>
                        <input wire:model="form.customer_phone" type="text"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.customer_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-400 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Ville *</label>
                        <input wire:model="form.customer_city" type="text"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.customer_city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-400 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Pays *</label>
                        <input wire:model="form.customer_country" type="text"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.customer_country'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-400 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="col-span-1 sm:col-span-2">
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Adresse</label>
                        <input wire:model="form.customer_address" type="text"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Statut</label>
                        <select wire:model="form.status"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($s); ?>"><?php echo e($s); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </div>

                    <div class="col-span-1 sm:col-span-2">
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Commentaire</label>
                        <textarea wire:model="form.notes" rows="2"
                            class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none resize-none"></textarea>
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button wire:click="$set('showModal', false)"
                        class="flex-1 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 text-sm font-medium transition-all">
                        Annuler
                    </button>
                    <button wire:click="saveOrder"
                        class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition-all">
                        <?php echo e($selectedOrderId ? 'Mettre à jour' : 'Créer la commande'); ?>

                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showDetailModal && $selectedOrder): ?>
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-3 sm:p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showDetailModal', false)"></div>
            <div class="relative w-full max-w-xl sm:max-w-2xl glass-card rounded-2xl p-4 sm:p-6 shadow-2xl z-10 max-h-[85vh] sm:max-h-[90vh] overflow-y-auto my-auto">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Commande #<?php echo e(str_pad($selectedOrder->id, 5, '0', STR_PAD_LEFT)); ?></h2>
                        <p class="text-xs text-slate-500"><?php echo e($selectedOrder->created_at->format('d/m/Y à H:i')); ?></p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full border text-xs font-bold <?php echo e($this->getStatusColor($selectedOrder->status)); ?>">
                        <?php echo e($selectedOrder->status); ?>

                    </span>
                    <button wire:click="$set('showDetailModal', false)" class="ml-2 p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 mb-6">
                    <div class="bg-slate-100/50 dark:bg-slate-900/50 rounded-xl p-4">
                        <p class="text-[10px] text-slate-500 uppercase font-bold mb-2">Destinataire</p>
                        <p class="text-sm font-semibold text-slate-900 dark:text-white"><?php echo e($selectedOrder->customer_name); ?></p>
                        <p class="text-xs text-slate-400"><?php echo e($selectedOrder->customer_phone); ?></p>
                        <p class="text-xs text-slate-400"><?php echo e($selectedOrder->customer_address); ?></p>
                        <p class="text-xs text-slate-400"><?php echo e($selectedOrder->customer_city); ?>, <?php echo e($selectedOrder->customer_country); ?></p>
                    </div>
                    <div class="bg-slate-100/50 dark:bg-slate-900/50 rounded-xl p-4">
                        <p class="text-[10px] text-slate-500 uppercase font-bold mb-2">Client marchand</p>
                        <p class="text-sm font-semibold text-slate-900 dark:text-white"><?php echo e($selectedOrder->client?->name); ?></p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedOrder->notes): ?>
                            <p class="text-[10px] text-slate-500 uppercase font-bold mt-3 mb-1">Commentaire</p>
                            <p class="text-xs text-slate-400"><?php echo e($selectedOrder->notes); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedOrder->items->count()): ?>
                    <div class="mb-6">
                        <p class="text-[10px] text-slate-500 uppercase font-bold mb-3">Articles commandés</p>
                        <div class="space-y-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $selectedOrder->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-center justify-between bg-slate-100/50 dark:bg-slate-900/50 rounded-xl px-4 py-3">
                                    <div>
                                        <p class="text-sm font-medium text-slate-900 dark:text-white"><?php echo e($item->product?->name ?? 'Produit supprimé'); ?></p>
                                        <p class="text-xs text-slate-500">SKU: <?php echo e($item->product?->sku ?? 'N/A'); ?></p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-bold text-slate-900 dark:text-white">×<?php echo e($item->quantity); ?></p>
                                        <p class="text-xs text-slate-400"><?php echo e(number_format($item->price, 0, ',', ' ')); ?> FCFA</p>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->canEdit()): ?>
                    <div class="mb-6">
                        <p class="text-[10px] text-slate-500 uppercase font-bold mb-2">Changer le statut</p>
                        <div class="flex flex-wrap gap-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button wire:click="updateStatus(<?php echo e($selectedOrder->id); ?>, '<?php echo e($s); ?>')"
                                    class="px-3 py-1 rounded-full border text-[10px] font-bold transition-all
                                        <?php echo e($selectedOrder->status === $s ? $this->getStatusColor($s) : 'border-slate-700 text-slate-500 hover:border-slate-600 hover:text-slate-300'); ?>">
                                    <?php echo e($s); ?>

                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <button wire:click="$set('showDetailModal', false)"
                    class="w-full py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 text-sm font-medium transition-all">
                    Fermer
                </button>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

</div>
<?php /**PATH C:\laragon\www\Zelabs\resources\views/livewire/orders/order-list.blade.php ENDPATH**/ ?>