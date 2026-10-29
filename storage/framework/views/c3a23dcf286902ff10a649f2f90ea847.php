<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title><?php echo e(config('app.name', 'Zelabs')); ?> - Solution Logistique Inteligente</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

        <!-- Styles -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="antialiased font-sans">
        <div class="min-h-screen bg-[#0b1120] text-white overflow-hidden selection:bg-blue-600/30">
            
            <!-- Fixed Navigation Bar -->
            <div x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)" 
                 class="fixed z-50 left-1/2 -translate-x-1/2 transition-all duration-300"
                 :class="scrolled ? 'top-2 md:top-6 w-[95%] md:w-[98%] max-w-[1600px]' : 'top-0 w-full'">
                <nav class="w-full mx-auto transition-all duration-300 flex items-center justify-between bg-[#0b132b]/80 backdrop-blur-xl border-white/10"
                     :class="scrolled ? 'rounded-full border border-blue-500/30 px-4 md:px-8 h-14 md:h-24 shadow-2xl shadow-blue-950/60' : 'border-b px-4 md:px-10 h-16 md:h-28'">
                    
                    <div class="flex items-center">
                        <img src="<?php echo e(asset('images/zelab_logo_white.png')); ?>" alt="Zelabs" class="object-contain transition-all duration-300 shrink-0" :class="scrolled ? 'h-16 sm:h-20 md:h-[180px]' : 'h-20 sm:h-28 md:h-[250px]'">
                    </div>
                    
                    <div class="hidden md:flex items-center gap-10 text-sm font-bold tracking-widest uppercase text-white/70">
                        <a href="#features" class="hover:text-white transition-colors">Solutions</a>
                        <a href="<?php echo e(route('plateforme')); ?>" class="hover:text-white transition-colors" wire:navigate>Plateforme</a>
                        <a href="<?php echo e(route('services')); ?>" class="hover:text-white transition-colors" wire:navigate>Services</a>
                    </div>

                    <div class="flex items-center gap-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('login')): ?>
                            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('welcome.navigation', []);

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2512765157-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </nav>
            </div>

            <!-- Hero Section -->
            <section class="relative pt-24 pb-14 sm:pt-32 sm:pb-20 md:pt-48 md:pb-40 overflow-hidden">
                
                <div class="absolute inset-0 z-0">
                    <img src="<?php echo e(asset('images/zelab_background.png')); ?>" alt="Zelabs background" class="w-full h-full object-cover opacity-30" decoding="async" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#0b1120]/80 via-[#0b1120] to-[#0b1120]"></div>
                </div>

                <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 text-center">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs sm:text-sm md:text-base font-bold tracking-wider uppercase mb-6 md:mb-8">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-blue-500"></span>
                        </span>
                        Plateforme de gestion Logistique
                    </div>
                    
                    <h1 class="text-3xl sm:text-5xl md:text-7xl lg:text-8xl font-bold tracking-tight mb-6 md:mb-8 max-w-6xl mx-auto leading-[1.15]">
                        Toutes vos <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-300">performances réunies</span> sur une seule plateforme.
                    </h1>
                    
                    <p class="text-sm sm:text-lg md:text-xl lg:text-2xl text-white/60 mb-8 md:mb-12 max-w-3xl mx-auto leading-relaxed">
                        Zelabs centralise vos clients, stocks et commandes sur une plateforme unique, intuitive et ultra-performante. Optimisez vos flux en temps réel.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4 sm:gap-5">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                            <a href="<?php echo e(url('/dashboard')); ?>" class="w-full sm:w-auto px-6 py-3.5 sm:px-8 sm:py-4 md:px-10 md:py-5 bg-blue-600 rounded-full font-bold text-sm sm:text-lg md:text-2xl hover:bg-blue-500 transition-all shadow-2xl shadow-blue-600/20 flex items-center justify-center gap-2 sm:gap-3" wire:navigate>
                                Accéder au tableau de bord
                                <i class="ti ti-arrow-right text-lg sm:text-2xl"></i>
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('register')); ?>" class="w-full sm:w-auto px-6 py-3.5 sm:px-8 sm:py-4 md:px-10 md:py-5 bg-blue-600 rounded-full font-bold text-sm sm:text-lg md:text-2xl hover:bg-blue-500 transition-all shadow-2xl shadow-blue-600/20 flex items-center justify-center gap-2 sm:gap-3" wire:navigate>
                                Commencer maintenant
                                <i class="ti ti-arrow-right text-lg sm:text-2xl"></i>
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>


                </div>
                
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] sm:w-[500px] md:w-[800px] h-[300px] sm:h-[500px] md:h-[800px] bg-blue-600/10 blur-[100px] md:blur-[150px] rounded-full pointer-events-none"></div>
            </section>

            <!-- Features Section -->
            <section id="features" class="py-12 sm:py-20 md:py-24 bg-[#080d1a]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6">
                    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6 md:gap-8">
                        
                        <!-- Client Mgmt -->
                        <div class="p-6 sm:p-8 rounded-3xl bg-[#0b1120] border border-white/5 hover:border-blue-500/30 transition-all group">
                            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-blue-500/10 flex items-center justify-center text-blue-500 mb-5 sm:mb-6 group-hover:scale-110 transition-transform">
                                <i class="ti ti-users text-2xl sm:text-3xl"></i>
                            </div>
                            <h3 class="text-xl sm:text-2xl font-bold mb-3 sm:mb-4">Gestion Clients</h3>
                            <p class="text-sm sm:text-base md:text-lg text-white/50 leading-relaxed">
                                Un CRM intégré conçu spécifiquement pour les besoins logistiques. Suivez chaque interaction et chaque contrat.
                            </p>
                        </div>

                        <!-- Stock Tracker -->
                        <div class="p-6 sm:p-8 rounded-3xl bg-[#0b1120] border border-white/5 hover:border-blue-500/30 transition-all group">
                            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-500 mb-5 sm:mb-6 group-hover:scale-110 transition-transform">
                                <i class="ti ti-box text-2xl sm:text-3xl"></i>
                            </div>
                            <h3 class="text-xl sm:text-2xl font-bold mb-3 sm:mb-4">Suivi des Stocks</h3>
                            <p class="text-sm sm:text-base md:text-lg text-white/50 leading-relaxed">
                                Inventaire en temps réel avec alertes de seuil critique. Visualisez vos mouvements de marchandises instantanément.
                            </p>
                        </div>

                        <!-- Orders -->
                        <div class="p-6 sm:p-8 rounded-3xl bg-[#0b1120] border border-white/5 hover:border-blue-500/30 transition-all group sm:col-span-2 md:col-span-1">
                            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-purple-500/10 flex items-center justify-center text-purple-500 mb-5 sm:mb-6 group-hover:scale-110 transition-transform">
                                <i class="ti ti-shopping-cart text-2xl sm:text-3xl"></i>
                            </div>
                            <h3 class="text-xl sm:text-2xl font-bold mb-3 sm:mb-4">Commandes & Flux</h3>
                            <p class="text-sm sm:text-base md:text-lg text-white/50 leading-relaxed">
                                Automatisez le traitement de vos commandes. De la réception à l'expédition, gardez un contrôle total sur vos flux.
                            </p>
                        </div>

                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer class="py-8 sm:py-12 border-t border-white/5 bg-[#080d1a]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row items-center justify-between gap-4 sm:gap-6">
                    <div class="flex items-center opacity-50 hover:opacity-100 transition-opacity">
                        <img src="<?php echo e(asset('images/zelab_logo_white.png')); ?>" alt="Zelabs" class="h-20 sm:h-24 md:h-[120px] object-contain">
                    </div>
                    <p class="text-white/20 text-xs sm:text-base">© <?php echo e(date('Y')); ?> Zelabs. Tous droits réservés.</p>
                    <div class="flex items-center gap-4 sm:gap-6 text-white/30 text-xs sm:text-base font-medium">
                        <a href="#" class="hover:text-white transition-colors">Confidentialité</a>
                        <a href="#" class="hover:text-white transition-colors">Conditions</a>
                    </div>
                </div>
            </footer>

        </div>
    </body>
</html>
<?php /**PATH C:\laragon\www\Zelabs\resources\views/welcome.blade.php ENDPATH**/ ?>