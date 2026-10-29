<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ darkMode: localStorage.getItem('darkMode') !== 'false', mobileMenuOpen: false, sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true' }"
      :class="{ 'dark': darkMode }"
      x-init="$watch('sidebarCollapsed', v => localStorage.setItem('sidebarCollapsed', v))">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#0b1120">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <link rel="manifest" href="{{ asset('manifest.json') }}">

        <title>{{ config('app.name', 'Zelabs') }}</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
        <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @livewireStyles
    </head>
    <body class="font-sans antialiased text-slate-800 dark:text-slate-200 bg-slate-50 dark:bg-midnight-950 transition-colors duration-300"
          x-on:livewire:navigating.window="mobileMenuOpen = false">

        <div class="flex h-screen overflow-hidden relative">

            <livewire:layout.navigation />

            <!-- Mobile Overlay -->
            <div x-show="mobileMenuOpen"
                 @click="mobileMenuOpen = false"
                 class="lg:hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-[45]"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 style="display:none;">
            </div>

            <!-- Main Content wrapper -->
            <div class="flex-1 flex flex-col overflow-hidden min-w-0">

                <!-- Topbar -->
                <header class="h-14 lg:h-16 border-b border-slate-200 dark:border-slate-800 px-4 lg:px-8 flex items-center justify-between sticky top-0 bg-white/90 dark:bg-midnight-950/90 backdrop-blur-md z-40 transition-colors shrink-0">
                    <div class="flex items-center gap-3">
                        <!-- Mobile hamburger -->
                        <button @click.stop="mobileMenuOpen = !mobileMenuOpen"
                                class="lg:hidden p-2 rounded-lg text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                                aria-label="Menu Mobile">
                            <i :class="mobileMenuOpen ? 'ti ti-x' : 'ti ti-menu-2'" class="text-xl"></i>
                        </button>

                        <!-- Fast Search (Desktop only) -->
                        <div class="hidden md:flex relative group">
                            <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 group-focus-within:text-indigo-500 transition-colors text-sm"></i>
                            <input type="text" placeholder="Recherche rapide (CMD + K)" class="w-64 lg:w-80 bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg pl-9 pr-4 py-1.5 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                        </div>
                    </div>

                    <div class="flex items-center gap-2 lg:gap-4">
                        <!-- Theme Toggle -->
                        <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)"
                                class="p-2 text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-all"
                                title="Changer de thème">
                            <i :class="darkMode ? 'ti ti-sun' : 'ti ti-moon'" class="text-lg lg:text-xl"></i>
                        </button>

                        <livewire:notification-bell />

                        <div class="h-6 w-[1px] bg-slate-200 dark:bg-slate-700 mx-1 hidden sm:block"></div>

                        @auth
                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button class="flex items-center gap-2 p-1 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                                        <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-midnight-500 to-indigo-600 flex items-center justify-center text-white font-bold text-xs shadow-lg shrink-0">
                                            {{ substr(auth()->user()->name, 0, 1) }}
                                        </div>
                                        <div class="hidden lg:block text-left max-w-[120px]">
                                            <p class="text-xs font-semibold text-slate-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                                            <p class="text-[10px] text-slate-500 truncate">{{ auth()->user()->email }}</p>
                                        </div>
                                        <i class="ti ti-chevron-down text-slate-500 text-xs hidden lg:block"></i>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    <x-dropdown-link :href="route('profile')" wire:navigate>
                                        {{ __('Profil') }}
                                    </x-dropdown-link>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                            {{ __('Se déconnecter') }}
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        @endauth
                    </div>
                </header>

                <!-- Page title -->
                @if(isset($header))
                    <div class="px-4 lg:px-8 pt-4 lg:pt-6 pb-0">
                        <h1 class="text-lg lg:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">{{ $header }}</h1>
                    </div>
                @elseif(isset($title))
                    <div class="px-4 lg:px-8 pt-4 lg:pt-6 pb-0">
                        <h1 class="text-lg lg:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">{{ $title }}</h1>
                    </div>
                @endif

                <!-- Main Content -->
                <main class="flex-1 overflow-x-hidden overflow-y-auto p-4 lg:p-8 relative pb-20 lg:pb-8">
                    <div class="animate-fade-in">
                        {{ $slot }}
                    </div>
                </main>

                <!-- Mobile Bottom Navigation Bar -->
                <x-layouts.bottom-navigation />

            </div>
        </div>

        @livewireScripts

        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js').catch(err => console.warn('SW reg failed: ', err));
                });
            }

            // Gestion automatique de la fermeture de session après 1 heure (60 min) d'inactivité
            (function() {
                const SESSION_LIFETIME = 60 * 60 * 1000; // 60 minutes
                let logoutTimer;

                function resetSessionTimer() {
                    clearTimeout(logoutTimer);
                    logoutTimer = setTimeout(() => {
                        alert('Votre session a expiré après 1 heure d\'inactivité. Veuillez vous re-connecter.');
                        window.location.href = '/login';
                    }, SESSION_LIFETIME);
                }

                ['click', 'mousemove', 'keydown', 'scroll', 'touchstart'].forEach(evt => {
                    window.addEventListener(evt, resetSessionTimer, { passive: true });
                });

                resetSessionTimer();
            })();
        </script>

        @stack('scripts')
    </body>
</html>
