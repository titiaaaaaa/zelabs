<aside class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-midnight-950 border-r border-slate-200 dark:border-slate-800 flex flex-col lg:static lg:inset-auto lg:z-auto transition-transform duration-300 ease-in-out lg:transition-all"
       :class="[
           mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
           sidebarCollapsed ? 'lg:w-20' : 'lg:w-64'
       ]">

    {{-- Logo + collapse --}}
    <div class="h-16 flex items-center justify-between border-b border-slate-200 dark:border-slate-800 shrink-0 transition-all duration-300"
         :class="sidebarCollapsed ? 'lg:px-2.5 px-4' : 'px-4'">
        <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2 overflow-hidden py-2">
            {{-- Mode étendu : Logo complet bien cadré (Clair: zelabs_full_light.png / Sombre: zelabs_full_dark.png) --}}
            <div :class="sidebarCollapsed ? 'lg:hidden' : 'flex'" class="items-center">
                <img src="{{ asset('images/zelabs_full_light.png') }}"
                     alt="Zelabs"
                     class="h-8 lg:h-9 w-auto object-contain dark:hidden">
                <img src="{{ asset('images/zelabs_full_dark.png') }}"
                     alt="Zelabs"
                     class="h-8 lg:h-9 w-auto object-contain hidden dark:block">
            </div>

            {{-- Mode réduit (Desktop) : Icône Chapeau seule (Clair: zelabs_hat_light.png / Sombre: zelabs_hat_dark.png) --}}
            <div :class="sidebarCollapsed ? 'hidden lg:flex' : 'hidden'" class="items-center justify-center">
                <img src="{{ asset('images/zelabs_hat_light.png') }}"
                     alt="Zelabs"
                     class="h-8 w-8 object-contain dark:hidden">
                <img src="{{ asset('images/zelabs_hat_dark.png') }}"
                     alt="Zelabs"
                     class="h-8 w-8 object-contain hidden dark:block">
            </div>
        </a>

        <button @click="sidebarCollapsed = !sidebarCollapsed"
                class="hidden lg:flex p-1.5 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors shrink-0 ml-1"
                :title="sidebarCollapsed ? 'Étendre' : 'Réduire'">
            <i class="ti text-lg" :class="sidebarCollapsed ? 'ti-chevrons-right' : 'ti-chevrons-left'"></i>
        </button>

        {{-- Bouton fermer sur mobile --}}
        <button @click.stop="mobileMenuOpen = false"
                class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors shrink-0">
            <i class="ti ti-x text-xl"></i>
        </button>
    </div>

    {{-- Menu --}}
    <nav class="flex-1 overflow-y-auto p-3 space-y-6">
        @php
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
                        ['import', 'ti-file-upload', 'Import Shopify/CSV'],
                    ],
                    'Rapports' => [
                        ['reports', 'ti-chart-bar', 'Rapports'],
                    ],
                ];
            } elseif ($user->isAccueil()) {
                $sections = [
                    'Principal' => [
                        ['dashboard', 'ti-layout-dashboard', 'Tableau de bord'],
                        ['accueil-deliveries', 'ti-building-store', 'Accueil & Affectation'],
                    ],
                    'Logistique' => [
                        ['deliveries', 'ti-truck-delivery', 'Livraisons'],
                        ['orders', 'ti-shopping-cart', 'Commandes'],
                        ['community-chat', 'ti-messages', 'Communauté'],
                    ],
                ];
            } elseif ($user->isStockManager()) {
                $sections = [
                    'Principal' => [
                        ['dashboard', 'ti-layout-dashboard', 'Tableau de bord'],
                        ['stock-preparation', 'ti-boxes', 'Préparation Colis'],
                    ],
                    'Inventaire' => [
                        ['products', 'ti-package', 'Produits'],
                        ['stocks', 'ti-stack', 'Stocks'],
                        ['orders', 'ti-shopping-cart', 'Commandes'],
                        ['community-chat', 'ti-messages', 'Communauté'],
                    ],
                ];
            } elseif ($user->isDeliveryAgent()) {
                $sections = [
                    'Principal' => [
                        ['dashboard', 'ti-layout-dashboard', 'Tableau de bord'],
                        ['deliveries', 'ti-truck-delivery', 'Livraisons'],
                    ],
                ];
            } elseif ($user->isClosingAgent()) {
                $sections = [
                    'Principal' => [
                        ['dashboard', 'ti-layout-dashboard', 'Tableau de bord'],
                    ],
                    'Closing & Leads' => [
                        ['closing-deliveries', 'ti-phone-check', 'Closing'],
                        ['orders', 'ti-shopping-cart', 'Commandes'],
                        ['community-chat', 'ti-messages', 'Communauté'],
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
                        ['stock-preparation', 'ti-boxes', 'Préparation Stock'],
                        ['deliveries', 'ti-truck-delivery', 'Livraisons'],
                        ['products', 'ti-package', 'Produits'],
                        ['stocks', 'ti-stack', 'Stocks'],
                    ],
                    'Administration' => [
                        ['clients', 'ti-users', 'Clients'],
                        ['stores', 'ti-building-store', 'Boutiques'],
                        ['users', 'ti-user-cog', 'Utilisateurs'],
                        ['import', 'ti-file-upload', 'Import'],
                        ['audit', 'ti-shield-check', 'Audit'],
                    ],
                    'Rapports' => [
                        ['reports', 'ti-chart-bar', 'Rapports'],
                    ],
                ];
            }
        @endphp

        @foreach($sections as $section => $items)
            <div>
                <p class="hidden lg:block px-3 mb-2 text-[10px] font-bold text-slate-400 uppercase tracking-wider"
                   x-show="!sidebarCollapsed"
                   x-cloak>
                    {{ $section }}
                </p>
                <div class="space-y-1">
                    @foreach($items as [$route, $icon, $label])
                        @php $active = request()->routeIs($route); @endphp
                        <a href="{{ route($route) }}" wire:navigate
                           @click="mobileMenuOpen = false"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ $active ? 'bg-midnight-500/10 text-midnight-500 dark:text-midnight-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}"
                           :class="sidebarCollapsed ? 'lg:justify-center' : ''"
                           :title="sidebarCollapsed ? '{{ $label }}' : ''">
                            <i class="ti {{ $icon }} text-lg {{ $active ? 'text-midnight-500 dark:text-midnight-400' : 'text-slate-400' }}"></i>
                            <span class="lg:hidden">{{ $label }}</span>
                            <span class="hidden lg:inline" x-show="!sidebarCollapsed" x-cloak>{{ $label }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    {{-- Footer --}}
    <div class="p-3 border-t border-slate-200 dark:border-slate-800 shrink-0">
        <a href="{{ route('profile') }}" wire:navigate
           @click="mobileMenuOpen = false"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white transition-colors"
           :class="sidebarCollapsed ? 'lg:justify-center' : ''"
           :title="sidebarCollapsed ? 'Profil' : ''">
            <i class="ti ti-user text-lg text-slate-400"></i>
            <span class="lg:hidden">Profil</span>
            <span class="hidden lg:inline" x-show="!sidebarCollapsed" x-cloak>Profil</span>
        </a>
    </div>
</aside>
