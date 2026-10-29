<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Services Logistiques & Fulfillment - {{ config('app.name', 'Zelabs') }}</title>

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
                        <a href="{{ route('plateforme') }}" class="hover:text-white transition-colors" wire:navigate>Plateforme</a>
                        <a href="{{ route('services') }}" class="text-white border-b-2 border-blue-500 pb-1 transition-colors" wire:navigate>Services</a>
                    </div>

                    <div class="flex items-center gap-4">
                        @if (Route::has('login'))
                            <livewire:welcome.navigation />
                        @endif
                    </div>
                </nav>
            </div>

            <!-- Services Grid Section -->
            <section class="pt-24 pb-14 sm:pt-36 sm:pb-24 md:pt-48 bg-[#080d1a] border-t border-white/5">
                <div class="max-w-7xl mx-auto px-4 sm:px-6">
                    <div class="text-center mb-12 sm:mb-20">
                        <h2 class="text-2xl sm:text-4xl md:text-6xl font-bold mb-4 sm:mb-6">Nos 4 Piliers Logistiques</h2>
                        <p class="text-sm sm:text-lg md:text-xl text-white/60 max-w-3xl mx-auto">
                            Une chaîne d'approvisionnement optimisée pour garantir une satisfaction client irréprochable et des avis 5 étoiles.
                        </p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-10">
                        
                        <!-- Service 1 -->
                        <div class="p-10 rounded-3xl bg-[#0b1120] border border-white/10 hover:border-indigo-500/50 transition-all relative overflow-hidden group">
                            <div class="w-16 h-16 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-400 text-3xl mb-8 group-hover:scale-110 transition-transform">
                                <i class="ti ti-building-warehouse"></i>
                            </div>
                            <h3 class="text-3xl font-bold mb-4">1. Entreposage & Stockage Sécurisé</h3>
                            <p class="text-lg text-white/60 leading-relaxed mb-6">
                                Vos produits sont stockés dans nos entrepôts ultra-sécurisés avec surveillance 24/7. Chaque emplacement est scanné pour un suivi parfait de l'inventaire.
                            </p>
                            <ul class="space-y-3 text-white/80 text-base">
                                <li class="flex items-center gap-3"><i class="ti ti-circle-check text-indigo-400"></i> Contrôle qualité dès la réception des cartons</li>
                                <li class="flex items-center gap-3"><i class="ti ti-circle-check text-indigo-400"></i> Zones tempérées pour produits cosmétiques & sensibles</li>
                                <li class="flex items-center gap-3"><i class="ti ti-circle-check text-indigo-400"></i> Zéro frais de stockage caché</li>
                            </ul>
                        </div>

                        <!-- Service 2 -->
                        <div class="p-10 rounded-3xl bg-[#0b1120] border border-white/10 hover:border-purple-500/50 transition-all relative overflow-hidden group">
                            <div class="w-16 h-16 rounded-2xl bg-purple-500/10 flex items-center justify-center text-purple-400 text-3xl mb-8 group-hover:scale-110 transition-transform">
                                <i class="ti ti-box-seam"></i>
                            </div>
                            <h3 class="text-3xl font-bold mb-4">2. Pick & Pack en moins de 2 Heures</h3>
                            <p class="text-lg text-white/60 leading-relaxed mb-6">
                                Dès qu'une commande tombe sur votre site, nos préparateurs reçoivent l'itinéraire optimisé sur terminal mobile pour scanner et emballer votre produit immédiatement.
                            </p>
                            <ul class="space-y-3 text-white/80 text-base">
                                <li class="flex items-center gap-3"><i class="ti ti-circle-check text-purple-400"></i> Expédition le jour même pour les commandes avant 14h</li>
                                <li class="flex items-center gap-3"><i class="ti ti-circle-check text-purple-400"></i> Emballages éco-responsables et renforcés</li>
                            </ul>
                        </div>

                        <!-- Service 3 -->
                        <div class="p-10 rounded-3xl bg-[#0b1120] border border-white/10 hover:border-blue-500/50 transition-all relative overflow-hidden group">
                            <div class="w-16 h-16 rounded-2xl bg-blue-500/10 flex items-center justify-center text-blue-400 text-3xl mb-8 group-hover:scale-110 transition-transform">
                                <i class="ti ti-truck font-bold"></i>
                            </div>
                            <h3 class="text-3xl font-bold mb-4">3. Livraison Express par la Flotte Zelabs</h3>
                            <p class="text-lg text-white/60 leading-relaxed mb-6">
                                Toutes les livraisons sont directement gérées par nos propres livreurs Zelabs, sans passer par des agences externes. De plus, les frais de livraison sont prélevés dans le pourcentage Zelabs et ne sont pas à payer séparément par le client.
                            </p>
                            <ul class="space-y-3 text-white/80 text-base">
                                <li class="flex items-center gap-3"><i class="ti ti-circle-check text-blue-400"></i> Livraison 100% gérée par l'équipe et les livreurs Zelabs</li>
                                <li class="flex items-center gap-3"><i class="ti ti-circle-check text-blue-400"></i> Frais de livraison prélevés sur le pourcentage Zelabs (zéro frais supplémentaire client)</li>
                                <li class="flex items-center gap-3"><i class="ti ti-circle-check text-blue-400"></i> Suivi en temps réel </li>
                            </ul>
                        </div>

                        <!-- Service 4 -->
                        <div class="p-10 rounded-3xl bg-[#0b1120] border border-white/10 hover:border-pink-500/50 transition-all relative overflow-hidden group">
                            <div class="w-16 h-16 rounded-2xl bg-pink-500/10 flex items-center justify-center text-pink-400 text-3xl mb-8 group-hover:scale-110 transition-transform">
                                <i class="ti ti-gift"></i>
                            </div>
                            <h3 class="text-3xl font-bold mb-4">4. Unboxing & Branding Sur-Mesure</h3>
                            <p class="text-lg text-white/60 leading-relaxed mb-6">
                                Offrez une expérience mémorable à vos clients. Nous personnalisons chaque colis selon vos directives exactes.
                            </p>
                            <ul class="space-y-3 text-white/80 text-base">
                                <li class="flex items-center gap-3"><i class="ti ti-circle-check text-pink-400"></i> Cartons imprimés aux couleurs de votre marque</li>
                                <li class="flex items-center gap-3"><i class="ti ti-circle-check text-pink-400"></i> Ajout de flyers d'offres, échantillons ou cartes personnalisées</li>
                                <li class="flex items-center gap-3"><i class="ti ti-circle-check text-pink-400"></i> Papier de soie, parfums d'ambiance et adhésifs personnalisés</li>
                            </ul>
                        </div>

                    </div>
                </div>
            </section>

            <!-- Testimonials & Reviews Section -->
            <section class="py-24 bg-[#0b1120]">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="text-center mb-16">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-yellow-500/10 border border-yellow-500/20 text-yellow-400 text-sm font-bold uppercase mb-4">
                            <i class="ti ti-star-filled text-base"></i> Avis Clients & Témoignages
                        </div>
                        <h2 class="text-4xl md:text-6xl font-bold mb-6">Ils ont fait le choix de la sérénité.</h2>
                        <p class="text-xl text-white/60 max-w-3xl mx-auto">
                            Découvrez comment nos marchands partenaires ont accéléré leur croissance grâce à Zelabs.
                        </p>
                    </div>

                    <!-- Reviews Cards Grid -->
                    <div class="grid md:grid-cols-3 gap-8">
                        
                        <!-- Testimonial 1 -->
                        <div class="p-8 rounded-3xl bg-[#080d1a] border border-white/10 relative flex flex-col justify-between hover:border-yellow-500/30 transition-all">
                            <div>
                                <div class="flex items-center gap-1 text-yellow-400 mb-6 text-lg">
                                    <i class="ti ti-star-filled"></i>
                                    <i class="ti ti-star-filled"></i>
                                    <i class="ti ti-star-filled"></i>
                                    <i class="ti ti-star-filled"></i>
                                    <i class="ti ti-star-filled"></i>
                                </div>
                                <p class="text-lg text-white/80 italic leading-relaxed mb-8">
                                    « Passer chez Zelabs a été le meilleur choix pour ma marque. En période de Black Friday, nous avons géré 8 000 commandes sans une seule erreur d'expédition. Mon équipe a pu se concentrer à 100% sur le marketing ! »
                                </p>
                            </div>
                            <div class="flex items-center gap-4 pt-6 border-t border-white/10">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-blue-500 to-indigo-500 flex items-center justify-center font-bold text-lg text-white">
                                    AM
                                </div>
                                <div>
                                    <h4 class="font-bold text-white text-base">Alexandre Moreau</h4>
                                    <p class="text-xs text-white/40">Fondateur de <span class="text-indigo-400 font-semibold">LumièreSkin (Cosmétique)</span></p>
                                    <span class="text-[11px] text-emerald-400 font-semibold">CA : 1.2M€/an avec Zelabs</span>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial 2 -->
                        <div class="p-8 rounded-3xl bg-[#080d1a] border border-white/10 relative flex flex-col justify-between hover:border-yellow-500/30 transition-all">
                            <div>
                                <div class="flex items-center gap-1 text-yellow-400 mb-6 text-lg">
                                    <i class="ti ti-star-filled"></i>
                                    <i class="ti ti-star-filled"></i>
                                    <i class="ti ti-star-filled"></i>
                                    <i class="ti ti-star-filled"></i>
                                    <i class="ti ti-star-filled"></i>
                                </div>
                                <p class="text-lg text-white/80 italic leading-relaxed mb-8">
                                    « Le packaging personnalisé Zelabs fait toute la différence. Nos clients adorent l'expérience d'ouverture du colis. Résultat : notre taux de réachat a bondi de 35% en seulement 4 mois. »
                                </p>
                            </div>
                            <div class="flex items-center gap-4 pt-6 border-t border-white/10">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-purple-500 to-pink-500 flex items-center justify-center font-bold text-lg text-white">
                                    SL
                                </div>
                                <div>
                                    <h4 class="font-bold text-white text-base">Sarah Laurent</h4>
                                    <p class="text-xs text-white/40">Directrice Logistique chez <span class="text-pink-400 font-semibold">UrbanWear</span></p>
                                    <span class="text-[11px] text-emerald-400 font-semibold">+35% de fidélisation client</span>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial 3 -->
                        <div class="p-8 rounded-3xl bg-[#080d1a] border border-white/10 relative flex flex-col justify-between hover:border-yellow-500/30 transition-all">
                            <div>
                                <div class="flex items-center gap-1 text-yellow-400 mb-6 text-lg">
                                    <i class="ti ti-star-filled"></i>
                                    <i class="ti ti-star-filled"></i>
                                    <i class="ti ti-star-filled"></i>
                                    <i class="ti ti-star-filled"></i>
                                    <i class="ti ti-star-filled"></i>
                                </div>
                                <p class="text-lg text-white/80 italic leading-relaxed mb-8">
                                    « La transparence des coûts et la réactivité de l'équipe Zelabs sont inégalées. Le suivi en temps réel des stocks nous a évité 3 ruptures critiques cette année. Un partenaire indispensable ! »
                                </p>
                            </div>
                            <div class="flex items-center gap-4 pt-6 border-t border-white/10">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-emerald-500 to-teal-500 flex items-center justify-center font-bold text-lg text-white">
                                    TD
                                </div>
                                <div>
                                    <h4 class="font-bold text-white text-base">Thomas Dubois</h4>
                                    <p class="text-xs text-white/40">CEO de <span class="text-emerald-400 font-semibold">TechFit Accessories</span></p>
                                    <span class="text-[11px] text-emerald-400 font-semibold">Économie de port : -28%</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <!-- Call to Action -->
            <section class="py-20 bg-gradient-to-b from-[#0b1120] to-[#080d1a] border-t border-white/10">
                <div class="max-w-5xl mx-auto px-6 text-center">
                    <h2 class="text-5xl md:text-7xl font-bold mb-8">Confiez-nous votre logistique dès aujourd'hui.</h2>
                    <p class="text-xl text-white/60 mb-12 max-w-2xl mx-auto">
                        Obtenez une étude tarifaire gratuite et personnalisée selon votre volume mensuel de commandes.
                    </p>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-3 px-10 py-5 bg-indigo-600 rounded-full font-bold text-xl hover:bg-indigo-500 transition-all shadow-2xl shadow-indigo-600/30" wire:navigate>
                        Demander un Devis Logistique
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
