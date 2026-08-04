<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') !== 'false' }" :class="{ 'dark': darkMode }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Zelabs') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800 dark:text-slate-200 bg-slate-50 dark:bg-midnight-950 transition-colors duration-300">
        
        <div class="flex h-screen overflow-hidden" x-data="{ sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true', mobileMenuOpen: false }" x-init="$watch('sidebarCollapsed', value => localStorage.setItem('sidebarCollapsed', value))">
            
            <livewire:layout.navigation />

            <!-- Main Content wrapper -->
            <div class="flex-1 flex flex-col overflow-hidden">
                
                <!-- Topbar -->
                <header class="h-16 border-b border-slate-200 dark:border-slate-800 px-8 flex items-center justify-between sticky top-0 bg-white/80 dark:bg-midnight-950/80 backdrop-blur-md z-40 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="relative group">
                            <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 group-focus-within:text-indigo-500 transition-colors"></i>
                            <input type="text" placeholder="Recherche rapide (CMD + K)" class="w-80 bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg pl-10 pr-4 py-1.5 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <!-- Theme Toggle Button -->
                        <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" class="p-2 text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white hover:bg-slate-200 dark:hover:bg-slate-800 rounded-lg transition-all" title="Changer de thème">
                            <i :class="darkMode ? 'ti ti-sun' : 'ti ti-moon'" class="text-xl"></i>
                        </button>

                        <button class="p-2 text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white hover:bg-slate-200 dark:hover:bg-slate-800 rounded-lg transition-all relative">
                            <i class="ti ti-bell text-xl"></i>
                            <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-slate-50 dark:border-midnight-950"></span>
                        </button>

                        <a href="{{ route('orders') }}" wire:navigate class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition-all">
                            <i class="ti ti-plus"></i>
                            Nouvel Envoi
                        </a>
                        
                        <div class="h-8 w-[1px] bg-slate-200 dark:bg-slate-800 mx-2"></div>
                        
                        @auth
                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button class="flex items-center gap-2 p-1 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                                        <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-midnight-500 to-indigo-600 flex items-center justify-center text-white font-bold text-xs shadow-lg">
                                            {{ substr(auth()->user()->name, 0, 1) }}
                                        </div>
                                        <div class="hidden md:block text-left">
                                            <p class="text-xs font-semibold text-slate-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                                            <p class="text-[10px] text-slate-500 truncate">{{ auth()->user()->email }}</p>
                                        </div>
                                        <i class="ti ti-chevron-down text-slate-500 text-xs"></i>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <x-dropdown-link :href="route('profile')" wire:navigate>
                                        {{ __('Profil') }}
                                    </x-dropdown-link>

                                    <!-- Authentication -->
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <x-dropdown-link :href="route('logout')"
                                                onclick="event.preventDefault();
                                                            this.closest('form').submit();">
                                            {{ __('Se déconnecter') }}
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        @endauth
                    </div>
                </header>

                <!-- Main Section -->
                <main class="flex-1 overflow-x-hidden overflow-y-auto p-8 relative">
                    
                    @if (isset($header))
                        <div class="mb-8">
                            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                                {{ $header }}
                            </h1>
                        </div>
                    @endif

                    <!-- Content Slot -->
                    <div class="animate-fade-in">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>

        @stack('scripts')
    </body>
</html>
