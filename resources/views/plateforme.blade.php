<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Plateforme Logistique SaaS - {{ config('app.name', 'Zelabs') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        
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
                 :class="scrolled ? 'top-2 md:top-6 w-[95%] md:w-[98%] max-w-[1600px]' : 'top-0 w-full'">
                <nav class="w-full mx-auto transition-all duration-300 flex items-center justify-between bg-[#0b132b]/80 backdrop-blur-xl border-white/10"
                     :class="scrolled ? 'rounded-full border border-blue-500/30 px-4 md:px-8 h-14 md:h-24 shadow-2xl shadow-blue-950/60' : 'border-b px-4 md:px-10 h-16 md:h-28'">
                    
                    <div class="flex items-center">
                        <a href="{{ url('/') }}" wire:navigate>
                            <img src="{{ asset('images/zelab_logo_white.png') }}" alt="Zelabs" class="object-contain transition-all duration-300 shrink-0" :class="scrolled ? 'h-16 sm:h-20 md:h-[180px]' : 'h-20 sm:h-28 md:h-[250px]'">
                        </a>
                    </div>
                    
                    <div class="hidden md:flex items-center gap-10 text-sm font-bold tracking-widest uppercase text-white/70">
                        <a href="{{ url('/') }}" class="hover:text-white transition-colors" wire:navigate>Accueil</a>
                        <a href="{{ route('plateforme') }}" class="text-white border-b-2 border-blue-500 pb-1 transition-colors" wire:navigate>Plateforme</a>
                        <a href="{{ route('services') }}" class="hover:text-white transition-colors" wire:navigate>Services</a>
                    </div>

                    <div class="flex items-center gap-4">
                        @if (Route::has('login'))
                            <livewire:welcome.navigation />
                        @endif
                    </div>
                </nav>
            </div>

            <!-- Dashboard Preview / Feature Showcase -->
            <section class="pt-24 pb-12 sm:pt-36 sm:pb-16 md:pt-48 bg-[#080d1a] relative border-b border-white/5">
                <div class="max-w-7xl mx-auto px-4 sm:px-6">
                    
                    <!-- Dashboard Mockup Header -->
                    <div class="rounded-3xl bg-[#0b1120] border border-white/10 p-4 sm:p-6 md:p-10 shadow-2xl relative overflow-hidden mb-12 sm:mb-20">
                

                    <!-- Core Modules Grid -->
                    <div class="text-center mb-10 sm:mb-16">
                        <h2 class="text-2xl sm:text-4xl md:text-6xl font-bold mb-4 sm:mb-6">Des fonctionnalités conçues pour performer.</h2>
                        <p class="text-xl text-white/60 max-w-3xl mx-auto">
                            Chaque brique logicielle a été pensée pour éliminer les erreurs humaines et maximiser votre marge nette.
                        </p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-8">
                        <div class="p-8 rounded-3xl bg-[#0b1120] border border-white/10 hover:border-blue-500/40 transition-all">
                            <div class="w-14 h-14 rounded-2xl bg-blue-500/10 flex items-center justify-center text-blue-400 text-3xl mb-6">
                                <i class="ti ti-arrows-diff"></i>
                            </div>
                            <h3 class="text-2xl font-bold mb-4">Synchronisation Shopify</h3>
                            <p class="text-lg text-white/60 leading-relaxed mb-6">
                                Connectez vos boutiques Shopify en quelques clics. Zelabs remonte automatiquement les commandes et ajuste les stocks instantanément.
                            </p>
                            <div class="flex flex-wrap gap-3">
                                <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-white/70 border border-white/10">Shopify App Sync</span>
                            </div>
                        </div>

                        <div class="p-8 rounded-3xl bg-[#0b1120] border border-white/10 hover:border-indigo-500/40 transition-all">
                            <div class="w-14 h-14 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-400 text-3xl mb-6">
                                <i class="ti ti-chart-dots"></i>
                            </div>
                            <h3 class="text-2xl font-bold mb-4">Prévision des ruptures</h3>
                            <p class="text-lg text-white/60 leading-relaxed mb-6">
                                Notre algorithme vous alerte exactement quand réapprovisionner vos produits avant de tomber en rupture.
                            </p>
                            <div class="flex flex-wrap gap-3">
                                <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-white/70 border border-white/10">Alertes Seuil Critique</span>
                            </div>
                        </div>

                        <div class="p-8 rounded-3xl bg-[#0b1120] border border-white/10 hover:border-purple-500/40 transition-all">
                            <div class="w-14 h-14 rounded-2xl bg-purple-500/10 flex items-center justify-center text-purple-400 text-3xl mb-6">
                                <i class="ti ti-truck-delivery"></i>
                            </div>
                            <h3 class="text-2xl font-bold mb-4">Multi-Transporteurs & Tracking en Direct</h3>
                            <p class="text-lg text-white/60 leading-relaxed mb-6">
                                Suivi en temps réel de vos commandes, livraison et alertes en cas de problème.
                            </p>
                            <div class="flex flex-wrap gap-3">
                                <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-white/70 border border-white/10">livreurs professionnels </span>
                                <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-white/70 border border-white/10">Tracking en temps réel</span>
                            </div>
                        </div>

                        <div class="p-8 rounded-3xl bg-[#0b1120] border border-white/10 hover:border-emerald-500/40 transition-all">
                            <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 text-3xl mb-6">
                                <i class="ti ti-rotate-clockwise-2"></i>
                            </div>
                            <h3 class="text-2xl font-bold mb-4">Portail de Gestion des Retours</h3>
                            <p class="text-lg text-white/60 leading-relaxed mb-6">
                                Transformez la gestion des retours en opportunité de fidélisation. un portail dédié permettant de discuter entre clients et partager vos experiences
                            </p>
                            <div class="flex flex-wrap gap-3">
                                <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-white/70 border border-white/10">Portail Client Branded</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Proof of Earnings & E-commerce Results Section -->
            <section class="py-24 bg-[#0b1120]">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="text-center mb-16">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm font-bold uppercase mb-4">
                            <i class="ti ti-trophy text-base"></i> Preuves & Résultats E-commerce
                        </div>
                        <h2 class="text-4xl md:text-6xl font-bold mb-6">Ce que nos marchands réalisent avec Zelabs.</h2>
                        <p class="text-xl text-white/60 max-w-3xl mx-auto">
                            Des volumes impressionnants d'expéditions gérés chaque mois sans accrocs. Découvrez les chiffres réels de nos boutiques partenaires.
                        </p>
                    </div>

                    <!-- Visual Proof Cards -->
                    <div class="grid md:grid-cols-3 gap-8 mb-16">
                        
                        <!-- Proof Card 1 -->
                        <div class="p-8 rounded-3xl bg-gradient-to-b from-[#10192d] to-[#0b1120] border border-emerald-500/30 relative overflow-hidden group hover:border-emerald-400 transition-all">
                            <div class="flex items-center justify-between mb-6">
                                <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-bold uppercase">Niche Cosmétique</span>
                                <span class="text-xs text-white/40">Résultats 30 Derniers Jours</span>
                            </div>
                            <div class="mb-6">
                                <p class="text-sm text-white/60 mb-1">Chiffre d'Affaires Expédié</p>
                                <h3 class="text-4xl font-extrabold text-emerald-400">142 850 €</h3>
                                <p class="text-xs text-emerald-300/80 mt-1"><i class="ti ti-check text-sm"></i> 3 240 commandes traitées sans aucun retard</p>
                            </div>
                            <div class="p-4 rounded-xl bg-black/40 border border-white/5 font-mono text-xs text-white/70 space-y-2">
                                <div class="flex justify-between"><span>Temps de prépa moyen :</span> <span class="text-white font-bold">42 min</span></div>
                                <div class="flex justify-between"><span>Taux d'erreur :</span> <span class="text-emerald-400 font-bold">0.00%</span></div>
                                <div class="flex justify-between"><span>Avis livraison 5/5 :</span> <span class="text-white font-bold">98.4%</span></div>
                            </div>
                        </div>

                        <!-- Proof Card 2 -->
                        <div class="p-8 rounded-3xl bg-gradient-to-b from-[#10192d] to-[#0b1120] border border-blue-500/30 relative overflow-hidden group hover:border-blue-400 transition-all">
                            <div class="flex items-center justify-between mb-6">
                                <span class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-xs font-bold uppercase">Marque de Mode & Textile</span>
                                <span class="text-xs text-white/40">Scaling Q4 Peak Season</span>
                            </div>
                            <div class="mb-6">
                                <p class="text-sm text-white/60 mb-1">Volume de Colis en 1 Mois</p>
                                <h3 class="text-4xl font-extrabold text-blue-400">12 400 Colis</h3>
                                <p class="text-xs text-blue-300/80 mt-1"><i class="ti ti-check text-sm"></i> Passage de 50 à 400 colis/jour sans embaucher</p>
                            </div>
                            <div class="p-4 rounded-xl bg-black/40 border border-white/5 font-mono text-xs text-white/70 space-y-2">
                                <div class="flex justify-between"><span>Économie de port :</span> <span class="text-blue-400 font-bold">-4 820 €</span></div>
                                <div class="flex justify-between"><span>Livraison J+1 :</span> <span class="text-white font-bold">96.8%</span></div>
                                <div class="flex justify-between"><span>Retours gérés :</span> <span class="text-white font-bold">100% auto</span></div>
                            </div>
                        </div>

                        <!-- Proof Card 3 -->
                        <div class="p-8 rounded-3xl bg-gradient-to-b from-[#10192d] to-[#0b1120] border border-purple-500/30 relative overflow-hidden group hover:border-purple-400 transition-all">
                            <div class="flex items-center justify-between mb-6">
                                <span class="px-3 py-1 rounded-full bg-purple-500/20 text-purple-300 text-xs font-bold uppercase">Produits High-Tech</span>
                                <span class="text-xs text-white/40">Boutique Shopify Plus</span>
                            </div>
                            <div class="mb-6">
                                <p class="text-sm text-white/60 mb-1">Valeur de Stock Gérée</p>
                                <h3 class="text-4xl font-extrabold text-purple-400">890 000 €</h3>
                                <p class="text-xs text-purple-300/80 mt-1"><i class="ti ti-check text-sm"></i> Sécurité maximale & inventaire certifié</p>
                            </div>
                            <div class="p-4 rounded-xl bg-black/40 border border-white/5 font-mono text-xs text-white/70 space-y-2">
                                <div class="flex justify-between"><span>Ruptures évitees :</span> <span class="text-purple-400 font-bold">14 alertes IA</span></div>
                                <div class="flex justify-between"><span>Synchronisation :</span> <span class="text-white font-bold">Instantanée</span></div>
                                <div class="flex justify-between"><span>Note globale marchands :</span> <span class="text-emerald-400 font-bold">4.9 / 5</span></div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <!-- Call to Action -->
            <section class="py-20 bg-gradient-to-b from-[#0b1120] to-[#080d1a] border-t border-white/10">
                <div class="max-w-5xl mx-auto px-6 text-center">
                    <h2 class="text-5xl md:text-7xl font-bold mb-8">Prêt à propulser votre E-commerce ?</h2>
                    <p class="text-xl text-white/60 mb-12 max-w-2xl mx-auto">
                        Inscrivez-vous en 2 minutes et découvrez la plateforme logistique choisie par les plus grandes marques indépendantes.
                    </p>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-3 px-10 py-5 bg-blue-600 rounded-full font-bold text-xl hover:bg-blue-500 transition-all shadow-2xl shadow-blue-600/30" wire:navigate>
                        Démarrer l'expérience Zelabs
                        <i class="ti ti-arrow-right text-2xl"></i>
                    </a>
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
                        <a href="{{ url('/') }}" class="hover:text-white transition-colors" wire:navigate>Accueil</a>
                        <a href="{{ route('plateforme') }}" class="hover:text-white transition-colors" wire:navigate>Plateforme</a>
                        <a href="{{ route('services') }}" class="hover:text-white transition-colors" wire:navigate>Services</a>
                    </div>
                </div>
            </footer>

        </div>
    </body>
</html>
