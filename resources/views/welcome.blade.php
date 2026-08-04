<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Zelabs') }} - Solution Logistique Inteligente</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased font-sans">
        <div class="min-h-screen bg-[#0b1120] text-white overflow-hidden selection:bg-blue-600/30">
            
            <!-- Fixed Navigation Bar -->
            <div x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)" 
                 class="fixed z-50 left-1/2 -translate-x-1/2 transition-all duration-300"
                 :class="scrolled ? 'top-6 w-[98%] max-w-[1600px]' : 'top-0 w-full'">
                <nav class="w-full mx-auto transition-all duration-300 flex items-center justify-between bg-[#0b132b]/80 backdrop-blur-xl border-white/10"
                     :class="scrolled ? 'rounded-full border border-blue-500/30 px-8 h-20 md:h-24 shadow-2xl shadow-blue-950/60' : 'border-b px-6 md:px-10 h-24 md:h-28'">
                    
                    <div class="flex items-center">
                        <img src="{{ asset('images/zelab_logo_white.png') }}" alt="Zelabs" class="object-contain transition-all duration-300" :class="scrolled ? 'h-[140px] md:h-[180px]' : 'h-[180px] md:h-[250px]'">
                    </div>
                    
                    <div class="hidden md:flex items-center gap-10 text-sm font-bold tracking-widest uppercase text-white/70">
                        <a href="#features" class="hover:text-white transition-colors">Solutions</a>
                        <a href="{{ route('plateforme') }}" class="hover:text-white transition-colors" wire:navigate>Plateforme</a>
                        <a href="{{ route('services') }}" class="hover:text-white transition-colors" wire:navigate>Services</a>
                    </div>

                    <div class="flex items-center gap-4">
                        @if (Route::has('login'))
                            <livewire:welcome.navigation />
                        @endif
                    </div>
                </nav>
            </div>

            <!-- Hero Section -->
            <section class="relative pt-32 pb-24 md:pt-48 md:pb-40 overflow-hidden">
                
                <div class="absolute inset-0 z-0">
                    <img src="{{ asset('images/zelab_background.png') }}" alt="Zelabs background" class="w-full h-full object-cover opacity-30" decoding="async" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#0b1120]/80 via-[#0b1120] to-[#0b1120]"></div>
                </div>

                <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-400 text-sm md:text-base font-bold tracking-wider uppercase mb-8">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-blue-500"></span>
                        </span>
                        Plateforme de gestion Logistique
                    </div>
                    
                    <h1 class="text-7xl md:text-8xl font-bold tracking-tight mb-8 max-w-6xl mx-auto leading-[1.1]">
                        Toutes vos <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-300">performances réunies</span> sur une seule plateforme.
                    </h1>
                    
                    <p class="text-xl md:text-2xl text-white/60 mb-12 max-w-3xl mx-auto leading-relaxed">
                        Zelabs centralise vos clients, stocks et commandes sur une plateforme unique, intuitive et ultra-performante. Optimisez vos flux en temps réel.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-5">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="w-full sm:w-auto px-10 py-5 bg-blue-600 rounded-full font-bold text-xl md:text-2xl hover:bg-blue-500 transition-all shadow-2xl shadow-blue-600/20 flex items-center justify-center gap-3" wire:navigate>
                                Accéder au tableau de bord
                                <i class="ti ti-arrow-right text-2xl"></i>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="w-full sm:w-auto px-10 py-5 bg-blue-600 rounded-full font-bold text-xl md:text-2xl hover:bg-blue-500 transition-all shadow-2xl shadow-blue-600/20 flex items-center justify-center gap-3" wire:navigate>
                                Commencer maintenant
                                <i class="ti ti-arrow-right text-2xl"></i>
                            </a>
                        @endauth
                    </div>


                </div>
                
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-blue-600/10 blur-[150px] rounded-full pointer-events-none"></div>
            </section>

            <!-- Features Section -->
            <section id="features" class="py-24 bg-[#080d1a]">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="grid md:grid-cols-3 gap-8">
                        
                        <!-- Client Mgmt -->
                        <div class="p-8 rounded-3xl bg-[#0b1120] border border-white/5 hover:border-blue-500/30 transition-all group">
                            <div class="w-14 h-14 rounded-2xl bg-blue-500/10 flex items-center justify-center text-blue-500 mb-6 group-hover:scale-110 transition-transform">
                                <i class="ti ti-users text-3xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold mb-4">Gestion Clients</h3>
                            <p class="text-lg text-white/50 leading-relaxed">
                                Un CRM intégré conçu spécifiquement pour les besoins logistiques. Suivez chaque interaction et chaque contrat.
                            </p>
                        </div>

                        <!-- Stock Tracker -->
                        <div class="p-8 rounded-3xl bg-[#0b1120] border border-white/5 hover:border-blue-500/30 transition-all group">
                            <div class="w-14 h-14 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-500 mb-6 group-hover:scale-110 transition-transform">
                                <i class="ti ti-box text-3xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold mb-4">Suivi des Stocks</h3>
                            <p class="text-lg text-white/50 leading-relaxed">
                                Inventaire en temps réel avec alertes de seuil critique. Visualisez vos mouvements de marchandises instantanément.
                            </p>
                        </div>

                        <!-- Orders -->
                        <div class="p-8 rounded-3xl bg-[#0b1120] border border-white/5 hover:border-blue-500/30 transition-all group">
                            <div class="w-14 h-14 rounded-2xl bg-purple-500/10 flex items-center justify-center text-purple-500 mb-6 group-hover:scale-110 transition-transform">
                                <i class="ti ti-shopping-cart text-3xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold mb-4">Commandes & Flux</h3>
                            <p class="text-lg text-white/50 leading-relaxed">
                                Automatisez le traitement de vos commandes. De la réception à l'expédition, gardez un contrôle total sur vos flux.
                            </p>
                        </div>

                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer class="py-12 border-t border-white/5 bg-[#080d1a]">
                <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="flex items-center opacity-50 hover:opacity-100 transition-opacity">
                        <img src="{{ asset('images/zelab_logo_white.png') }}" alt="Zelabs" class="h-[120px] object-contain">
                    </div>
                    <p class="text-white/20 text-base">© {{ date('Y') }} Zelabs. Tous droits réservés.</p>
                    <div class="flex items-center gap-6 text-white/30 text-base font-medium">
                        <a href="#" class="hover:text-white transition-colors">Confidentialité</a>
                        <a href="#" class="hover:text-white transition-colors">Conditions</a>
                    </div>
                </div>
            </footer>

        </div>
    </body>
</html>
