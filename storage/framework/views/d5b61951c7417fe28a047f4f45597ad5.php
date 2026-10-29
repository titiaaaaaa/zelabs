<nav class="flex items-center gap-3">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
        <a
            href="<?php echo e(url('/dashboard')); ?>"
            class="rounded-full px-6 py-2.5 border border-white/20 bg-transparent text-xs md:text-sm font-bold tracking-wider uppercase text-white transition-all hover:bg-white/10 focus:outline-none"
        >
            Dashboard
        </a>
    <?php else: ?>
        <a
            href="<?php echo e(route('login')); ?>"
            class="rounded-full px-6 py-2.5 border border-white/20 bg-transparent text-xs md:text-sm font-bold tracking-wider uppercase text-white transition-all hover:bg-white/10 focus:outline-none"
        >
            Se Connecter
        </a>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('register')): ?>
            <a
                href="<?php echo e(route('register')); ?>"
                class="rounded-full px-6 py-2.5 bg-white text-xs md:text-sm font-bold tracking-wider uppercase text-black transition-all hover:bg-gray-200 focus:outline-none"
            >
                S'inscrire
            </a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</nav><?php /**PATH C:\laragon\www\Zelabs\resources\views\livewire/welcome/navigation.blade.php ENDPATH**/ ?>