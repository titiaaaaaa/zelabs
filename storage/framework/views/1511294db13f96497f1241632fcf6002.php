<aside class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-midnight-950 border-r border-slate-200 dark:border-slate-800 flex flex-col lg:static lg:inset-auto lg:z-auto transition-transform duration-300 ease-in-out lg:transition-all"
       :class="[
           mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
           sidebarCollapsed ? 'lg:w-20' : 'lg:w-64'
       ]">

    
    <div class="h-16 flex items-center justify-between border-b border-slate-200 dark:border-slate-800 shrink-0 transition-all duration-300"
         :class="sidebarCollapsed ? 'lg:px-2.5 px-4' : 'px-4'">
        <a href="<?php echo e(route('dashboard')); ?>" wire:navigate class="flex items-center gap-2 overflow-hidden py-2">
            
            <div :class="sidebarCollapsed ? 'lg:hidden' : 'flex'" class="items-center">
                <img src="<?php echo e(asset('images/zelabs_full_light.png')); ?>"
                     alt="Zelabs"
                     class="h-8 lg:h-9 w-auto object-contain dark:hidden">
                <img src="<?php echo e(asset('images/zelabs_full_dark.png')); ?>"
                     alt="Zelabs"
                     class="h-8 lg:h-9 w-auto object-contain hidden dark:block">
            </div>

            
            <div :class="sidebarCollapsed ? 'hidden lg:flex' : 'hidden'" class="items-center justify-center">
                <img src="<?php echo e(asset('images/zelabs_hat_light.png')); ?>"
                     alt="Zelabs"
                     class="h-8 w-8 object-contain dark:hidden">
                <img src="<?php echo e(asset('images/zelabs_hat_dark.png')); ?>"
                     alt="Zelabs"
                     class="h-8 w-8 object-contain hidden dark:block">
            </div>
        </a>

        <button @click="sidebarCollapsed = !sidebarCollapsed"
                class="hidden lg:flex p-1.5 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors shrink-0 ml-1"
                :title="sidebarCollapsed ? 'Étendre' : 'Réduire'">
            <i class="ti text-lg" :class="sidebarCollapsed ? 'ti-chevrons-right' : 'ti-chevrons-left'"></i>
        </button>

        
        <button @click.stop="mobileMenuOpen = false"
                class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors shrink-0">
            <i class="ti ti-x text-xl"></i>
        </button>
    </div>

    
    <nav class="flex-1 overflow-y-auto p-3 space-y-6">
        <?php
            $user = auth()->user();

            if ($user->isClient()) {
                $sections = [
                    'Principal' => [
                        ['dashboard', 'ti-layout-dashboard', 'Tableau de bord'],
                        ['community-chat', 'ti-messages', 'Chatbot & Communauté'],
                    ],
                    'Mon Espace' => [
                        ['orders', 'ti-shopping-cart', 'Mes Commandes'],
                        ['products', 'ti-package', 'Produits'],
                        ['stocks', 'ti-stack', 'Stocks'],
                        ['stores', 'ti-building-store', 'Boutiques'],
                        ['import', 'ti-file-upload', 'Import Shopify'],
                    ],
                    'Rapports' => [
                        ['reports', 'ti-chart-bar', 'Rapports'],
                    ],
                ];
            } elseif ($user->isAccueil()) {
                $sections = [
                    'Principal' => [
                        ['accueil-deliveries', 'ti-home', 'Accueil'],
                        ['closers-performance', 'ti-headset', 'Suivi Closeurs'],
                    ],
                    'Logistique' => [
                        ['deliveries', 'ti-truck-delivery', 'Livraisons'],
                    ],
                ];
            } elseif ($user->isStockManager()) {
                $sections = [
                    'Principal' => [
                        ['dashboard', 'ti-layout-dashboard', 'Tableau de bord'],
                        ['stock-preparation', 'ti-package-export', 'Préparation Colis'],
                    ],
                    'Inventaire' => [
                        ['products', 'ti-package', 'Produits'],
                        ['stocks', 'ti-stack', 'Stocks'],
                    ],
                ];
            } elseif ($user->isClosingAgent()) {
                $sections = [
                    'Principal' => [
                        ['dashboard', 'ti-layout-dashboard', 'Tableau de bord'],
                        ['orders', 'ti-shopping-cart', 'Commandes'],
                    ],
                    'Rapports' => [
                        ['reports', 'ti-chart-bar', 'Rapports'],
                    ],
                ];
            } else {
                // Admin
                $sections = [
                    'Principal' => [
                        ['dashboard', 'ti-layout-dashboard', 'Tableau de bord'],
                        ['community-chat', 'ti-messages', 'Chatbot Communauté'],
                    ],
                    'Opérations' => [
                        ['orders', 'ti-shopping-cart', 'Commandes'],
                        ['closing-deliveries', 'ti-phone-check', 'Closing'],
                        ['accueil-deliveries', 'ti-building-store', 'Accueil / Affectation'],
                        ['stock-preparation', 'ti-package-export', 'Préparation Stock'],
                        ['products', 'ti-package', 'Produits'],
                        ['stocks', 'ti-stack', 'Stocks'],
                    ],
                    'Administration' => [
                        ['clients', 'ti-users', 'Clients'],
                        ['stores', 'ti-building-store', 'Boutiques'],
                        ['users', 'ti-user-cog', 'Utilisateurs'],
                        ['import', 'ti-file-upload', 'Import'],
                        ['audit', 'ti-shield-check', 'Audit'],
                        ['settings.commissions', 'ti-settings', 'Commissions'],
                    ],
                    'Rapports' => [
                        ['reports', 'ti-chart-bar', 'Rapports'],
                    ],
                ];
            }
        ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div>
                <p class="hidden lg:block px-3 mb-2 text-[10px] font-bold text-slate-400 uppercase tracking-wider"
                   x-show="!sidebarCollapsed"
                   x-cloak>
                    <?php echo e($section); ?>

                </p>
                <div class="space-y-1">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$route, $icon, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $active = request()->routeIs($route); ?>
                        <a href="<?php echo e(route($route)); ?>" wire:navigate
                           @click="mobileMenuOpen = false"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors <?php echo e($active ? 'bg-midnight-500/10 text-midnight-500 dark:text-midnight-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white'); ?>"
                           :class="sidebarCollapsed ? 'lg:justify-center' : ''"
                           :title="sidebarCollapsed ? '<?php echo e($label); ?>' : ''">
                            <i class="ti <?php echo e($icon); ?> text-lg <?php echo e($active ? 'text-midnight-500 dark:text-midnight-400' : 'text-slate-400'); ?>"></i>
                            <span class="lg:hidden"><?php echo e($label); ?></span>
                            <span class="hidden lg:inline" x-show="!sidebarCollapsed" x-cloak><?php echo e($label); ?></span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </nav>

    
    <div class="p-3 border-t border-slate-200 dark:border-slate-800 shrink-0">
        <a href="<?php echo e(route('profile')); ?>" wire:navigate
           @click="mobileMenuOpen = false"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white transition-colors"
           :class="sidebarCollapsed ? 'lg:justify-center' : ''"
           :title="sidebarCollapsed ? 'Profil' : ''">
            <i class="ti ti-user text-lg text-slate-400"></i>
            <span class="lg:hidden">Profil</span>
            <span class="hidden lg:inline" x-show="!sidebarCollapsed" x-cloak>Profil</span>
        </a>
    </div>
</aside><?php /**PATH C:\laragon\www\Zelabs\resources\views\livewire/layout/navigation.blade.php ENDPATH**/ ?>