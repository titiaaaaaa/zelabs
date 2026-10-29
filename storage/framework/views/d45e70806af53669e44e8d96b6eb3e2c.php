<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
<?php
    $user = auth()->user();
    $currentRoute = request()->route()?->getName();

    if ($user->isClient()) {
        $navItems = [
            ['route' => 'dashboard', 'icon' => 'ti-layout-dashboard', 'label' => 'Accueil'],
            ['route' => 'orders', 'icon' => 'ti-shopping-cart', 'label' => 'Commandes'],
            ['route' => 'products', 'icon' => 'ti-package', 'label' => 'Produits'],
            ['route' => 'community-chat', 'icon' => 'ti-messages', 'label' => 'Chat'],
            ['route' => 'profile', 'icon' => 'ti-user', 'label' => 'Profil'],
        ];
    } elseif ($user->isAccueil()) {
        $navItems = [
            ['route' => 'accueil-deliveries', 'icon' => 'ti-home', 'label' => 'Accueil'],
            ['route' => 'closers-performance', 'icon' => 'ti-headset', 'label' => 'Closeurs'],
            ['route' => 'deliveries', 'icon' => 'ti-truck-delivery', 'label' => 'Livraisons'],
            ['route' => 'profile', 'icon' => 'ti-user', 'label' => 'Profil'],
        ];
    } elseif ($user->isStockManager()) {
        $navItems = [
            ['route' => 'dashboard', 'icon' => 'ti-layout-dashboard', 'label' => 'Accueil'],
            ['route' => 'stock-preparation', 'icon' => 'ti-package-export', 'label' => 'Prépa'],
            ['route' => 'products', 'icon' => 'ti-package', 'label' => 'Produits'],
            ['route' => 'stocks', 'icon' => 'ti-stack', 'label' => 'Stocks'],
            ['route' => 'profile', 'icon' => 'ti-user', 'label' => 'Profil'],
        ];
    } elseif ($user->isClosingAgent()) {
        $navItems = [
            ['route' => 'dashboard', 'icon' => 'ti-layout-dashboard', 'label' => 'Accueil'],
            ['route' => 'orders', 'icon' => 'ti-shopping-cart', 'label' => 'Commandes'],
            ['route' => 'closing-deliveries', 'icon' => 'ti-phone-check', 'label' => 'Closing'],
            ['route' => 'reports', 'icon' => 'ti-chart-bar', 'label' => 'Rapports'],
            ['route' => 'profile', 'icon' => 'ti-user', 'label' => 'Profil'],
        ];
    } elseif ($user->isDeliveryAgent()) {
        $navItems = [
            ['route' => 'deliveries', 'icon' => 'ti-truck-delivery', 'label' => 'Livraisons'],
            ['route' => 'profile', 'icon' => 'ti-user', 'label' => 'Profil'],
        ];
    } else {
        // Admin
        $navItems = [
            ['route' => 'dashboard', 'icon' => 'ti-layout-dashboard', 'label' => 'Accueil'],
            ['route' => 'orders', 'icon' => 'ti-shopping-cart', 'label' => 'Commandes'],
            ['route' => 'stock-preparation', 'icon' => 'ti-package-export', 'label' => 'Prépa'],
            ['route' => 'community-chat', 'icon' => 'ti-messages', 'label' => 'Chat'],
            ['route' => 'profile', 'icon' => 'ti-user', 'label' => 'Profil'],
        ];
    }
?>

<nav class="lg:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 dark:bg-midnight-950/95 backdrop-blur-lg border-t border-slate-200 dark:border-slate-800 px-2 py-1.5 flex items-center justify-around shadow-2xl transition-all">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $active = $currentRoute === $item['route'] || request()->routeIs($item['route']);
        ?>
        <a href="<?php echo e(route($item['route'])); ?>" wire:navigate
           class="flex flex-col items-center justify-center py-1 px-3 rounded-xl transition-all duration-200 min-w-[56px] <?php echo e($active ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200'); ?>">
            <div class="relative flex items-center justify-center">
                <i class="ti <?php echo e($item['icon']); ?> text-xl <?php echo e($active ? 'scale-110' : ''); ?> transition-transform"></i>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($active): ?>
                    <span class="absolute -bottom-1 w-1 h-1 bg-indigo-600 dark:bg-indigo-400 rounded-full"></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <span class="text-[10px] mt-0.5 tracking-tight leading-none"><?php echo e($item['label']); ?></span>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</nav>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\laragon\www\Zelabs\resources\views/components/layouts/bottom-navigation.blade.php ENDPATH**/ ?>