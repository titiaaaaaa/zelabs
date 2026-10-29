<div class="space-y-6">

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="glass-card rounded-xl px-4 py-3 flex items-center gap-3 border border-emerald-500/20">
            <i class="ti ti-circle-check text-emerald-400 text-xl"></i>
            <span class="text-sm text-emerald-400"><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
        <div class="glass-card rounded-xl px-4 py-3 flex items-center gap-3 border border-red-500/20">
            <i class="ti ti-alert-circle text-red-400 text-xl"></i>
            <span class="text-sm text-red-400"><?php echo e(session('error')); ?></span>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
            ['Total', $stats['total'], 'ti-users', 'bg-indigo-500/10', 'text-indigo-400'],
            ['Équipe Zelabs', $stats['team'], 'ti-building', 'bg-blue-500/10', 'text-blue-400'],
            ['Actifs', $stats['active'], 'ti-circle-check', 'bg-emerald-500/10', 'text-emerald-400'],
            ['Comptes Client', $stats['clients'], 'ti-user-circle', 'bg-purple-500/10', 'text-purple-400'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $count, $icon, $bg, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="glass-card p-4 rounded-2xl flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl <?php echo e($bg); ?> flex items-center justify-center shrink-0">
                    <i class="ti <?php echo e($icon); ?> text-xl <?php echo e($text); ?>"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-medium"><?php echo e($label); ?></p>
                    <p class="text-xl font-bold text-slate-900 dark:text-white"><?php echo e($count); ?></p>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex flex-col md:flex-row items-stretch md:items-center gap-4">
            <div class="relative w-full md:w-72">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
                <input wire:model.live.debounce.300ms="search" type="text"
                    placeholder="Nom ou email..."
                    class="w-full pl-9 pr-4 py-2 bg-white dark:bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
            </div>
            <select wire:model.live="roleFilter"
                class="w-full md:w-auto bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                <option value="">Tous les rôles</option>
                <option value="admin">Administrateur</option>
                <option value="accueil">Agent Accueil</option>
                <option value="closing_agent">Agent Closing</option>
                <option value="stock_manager">Gestionnaire de Stock</option>
                <option value="delivery_agent">Agent Livraison</option>
                <option value="client">Client</option>
            </select>
            <select wire:model.live="statusFilter"
                class="w-full md:w-auto bg-white dark:bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 text-sm rounded-lg px-3 py-2 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                <option value="">Tous les statuts</option>
                <option value="active">Actif</option>
                <option value="inactive">Inactif</option>
            </select>
            <button wire:click="openCreateModal"
                class="w-full md:w-auto md:ml-auto flex items-center justify-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-all shrink-0">
                <i class="ti ti-plus"></i> Nouvel Utilisateur
            </button>
        </div>

        
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-100/50 dark:bg-slate-900/50">
                        <th class="px-5 py-3">Utilisateur</th>
                        <th class="px-5 py-3">Rôle</th>
                        <th class="px-5 py-3">Client associé</th>
                        <th class="px-5 py-3">Téléphone</th>
                        <th class="px-5 py-3">Statut</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-slate-700 dark:text-slate-300 divide-y divide-slate-200 dark:divide-slate-800">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-100/80 dark:hover:bg-slate-800/30 transition-colors">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-midnight-500 to-indigo-600 flex items-center justify-center text-slate-900 dark:text-white font-bold text-xs shrink-0">
                                        <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                                    </div>
                                    <div>
                                        <p class="font-medium text-slate-900 dark:text-white"><?php echo e($user->name); ?>

                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->id === auth()->id()): ?>
                                                <span class="text-[9px] text-indigo-400 ml-1">(vous)</span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </p>
                                        <p class="text-slate-500 text-[10px]"><?php echo e($user->email); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3">
                                <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold <?php echo e($this->getRoleColor($user->role)); ?>">
                                    <?php echo e($this->getRoleLabel($user->role)); ?>

                                </span>
                            </td>
                            <td class="px-5 py-3 text-slate-400"><?php echo e($user->client?->name ?? '-'); ?></td>
                            <td class="px-5 py-3 text-slate-400"><?php echo e($user->phone ?? '-'); ?></td>
                            <td class="px-5 py-3">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?php echo e($user->status === 'active' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-red-500/10 text-red-400'); ?>">
                                    <?php echo e($user->status === 'active' ? 'Actif' : 'Inactif'); ?>

                                </span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button wire:click="editUser(<?php echo e($user->id); ?>)"
                                        class="p-1.5 text-slate-400 hover:text-indigo-400 hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all">
                                        <i class="ti ti-pencil text-sm"></i>
                                    </button>
                                    <button wire:click="toggleStatus(<?php echo e($user->id); ?>)"
                                        class="p-1.5 text-slate-400 hover:text-amber-400 hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all"
                                        title="<?php echo e($user->status === 'active' ? 'Désactiver' : 'Activer'); ?>">
                                        <i class="ti ti-<?php echo e($user->status === 'active' ? 'toggle-right' : 'toggle-left'); ?> text-sm"></i>
                                    </button>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->id !== auth()->id()): ?>
                                        <button wire:click="deleteUser(<?php echo e($user->id); ?>)"
                                            wire:confirm="Supprimer cet utilisateur ?"
                                            class="p-1.5 text-slate-400 hover:text-red-400 hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all">
                                            <i class="ti ti-trash text-sm"></i>
                                        </button>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-500">
                                <i class="ti ti-users text-4xl block mb-2 opacity-20"></i>
                                Aucun utilisateur trouvé
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <div class="block md:hidden divide-y divide-slate-200 dark:divide-slate-800">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-600 flex items-center justify-center text-white font-bold text-sm shrink-0 shadow-sm">
                                <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 dark:text-white text-sm flex items-center gap-1">
                                    <?php echo e($user->name); ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->id === auth()->id()): ?>
                                        <span class="text-[9px] text-indigo-400">(vous)</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </h4>
                                <p class="text-xs text-slate-400"><?php echo e($user->email); ?></p>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?php echo e($user->status === 'active' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20'); ?>">
                            <?php echo e($user->status === 'active' ? 'Actif' : 'Inactif'); ?>

                        </span>
                    </div>

                    <div class="flex items-center justify-between text-xs pt-1">
                        <span class="px-2 py-0.5 rounded-full border font-semibold <?php echo e($this->getRoleColor($user->role)); ?>">
                            <?php echo e($this->getRoleLabel($user->role)); ?>

                        </span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->phone): ?>
                            <a href="tel:<?php echo e($user->phone); ?>" class="text-slate-400 hover:text-indigo-400 flex items-center gap-1">
                                <i class="ti ti-phone text-indigo-400"></i> <?php echo e($user->phone); ?>

                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->client): ?>
                        <div class="text-xs text-slate-400 flex items-center gap-1 bg-slate-100 dark:bg-slate-900/60 p-2 rounded-lg">
                            <i class="ti ti-building text-slate-500"></i>
                            <span>Client : <strong class="text-slate-300"><?php echo e($user->client->name); ?></strong></span>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div class="flex items-center justify-end gap-2 pt-1 border-t border-slate-100 dark:border-slate-800/60">
                        <button wire:click="editUser(<?php echo e($user->id); ?>)"
                            class="flex-1 py-2 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-xl text-xs font-medium flex items-center justify-center gap-1">
                            <i class="ti ti-pencil"></i> Modifier
                        </button>
                        <button wire:click="toggleStatus(<?php echo e($user->id); ?>)"
                            class="py-2 px-3 bg-amber-500/10 text-amber-400 rounded-xl text-xs font-medium flex items-center justify-center gap-1">
                            <i class="ti ti-<?php echo e($user->status === 'active' ? 'toggle-right' : 'toggle-left'); ?>"></i>
                            <?php echo e($user->status === 'active' ? 'Désactiver' : 'Activer'); ?>

                        </button>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->id !== auth()->id()): ?>
                            <button wire:click="deleteUser(<?php echo e($user->id); ?>)"
                                wire:confirm="Supprimer cet utilisateur ?"
                                class="py-2 px-3 bg-red-500/10 text-red-400 rounded-xl text-xs font-medium flex items-center justify-center gap-1">
                                <i class="ti ti-trash"></i>
                            </button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-8 text-center text-slate-500">
                    <i class="ti ti-users text-4xl block mb-2 opacity-20"></i>
                    Aucun utilisateur trouvé
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($users->hasPages()): ?>
            <div class="px-5 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
                <span><?php echo e($users->firstItem()); ?>–<?php echo e($users->lastItem()); ?> sur <?php echo e($users->total()); ?></span>
                <div class="flex gap-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$users->onFirstPage()): ?>
                        <button wire:click="previousPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">←</button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($users->hasMorePages()): ?>
                        <button wire:click="nextPage" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-all">→</button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showModal): ?>
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-3 sm:p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" wire:click="$set('showModal', false)"></div>
            <div class="relative w-full max-w-lg glass-card rounded-2xl p-4 sm:p-6 shadow-2xl z-10 max-h-[85vh] sm:max-h-[90vh] overflow-y-auto my-auto">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white"><?php echo e($selectedUserId ? 'Modifier' : 'Nouvel utilisateur'); ?></h2>
                    <button wire:click="$set('showModal', false)" class="p-2 text-slate-400 hover:text-slate-900 dark:text-white hover:bg-slate-300 dark:hover:bg-slate-700 rounded-lg transition-all">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <div class="col-span-1 sm:col-span-2">
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Nom complet *</label>
                            <input wire:model="form.name" type="text"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-400 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Email *</label>
                            <input wire:model="form.email" type="email"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-400 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">
                                Mot de passe <?php echo e($selectedUserId ? '(laisser vide = inchangé)' : '*'); ?>

                            </label>
                            <input wire:model="form.password" type="password"
                                placeholder="<?php echo e($selectedUserId ? '••••••••' : 'Min. 8 caractères'); ?>"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-400 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Rôle *</label>
                            <select wire:model.live="form.role"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                <option value="admin">Administrateur</option>
                                <option value="accueil">Agent Accueil</option>
                                <option value="closing_agent">Agent Closing</option>
                                <option value="stock_manager">Gestionnaire de Stock</option>
                                <option value="delivery_agent">Agent Livraison (Livreur)</option>
                                <option value="client">Client</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Téléphone</label>
                            <input wire:model="form.phone" type="text"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($form['role'] === 'client'): ?>
                            <div class="col-span-1 sm:col-span-2">
                                <label class="text-xs font-medium text-slate-400 mb-1.5 block">Client marchand associé</label>
                                <select wire:model="form.client_id"
                                    class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                    <option value="">Sélectionner un client</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </select>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <div class="col-span-1 sm:col-span-2">
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Statut</label>
                            <select wire:model="form.status"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-lg px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                                <option value="active">Actif</option>
                                <option value="inactive">Inactif</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button wire:click="$set('showModal', false)"
                        class="flex-1 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 text-sm font-medium transition-all">
                        Annuler
                    </button>
                    <button wire:click="saveUser"
                        class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition-all">
                        <?php echo e($selectedUserId ? 'Mettre à jour' : 'Créer'); ?>

                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\Zelabs\resources\views/livewire/users/user-list.blade.php ENDPATH**/ ?>