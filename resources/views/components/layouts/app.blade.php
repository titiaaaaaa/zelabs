<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ darkMode: localStorage.getItem('darkMode') !== 'false', mobileMenuOpen: false, sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true' }"
      :class="{ 'dark': darkMode }"
      x-init="$watch('sidebarCollapsed', v => localStorage.setItem('sidebarCollapsed', v))">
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

        @livewireStyles
    </head>
    <body class="font-sans antialiased text-slate-800 dark:text-slate-200 bg-slate-50 dark:bg-midnight-950 transition-colors duration-300"
          x-on:livewire:navigating.window="mobileMenuOpen = false">

        <div class="flex h-screen overflow-hidden">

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
                                class="lg:hidden p-2 rounded-lg text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                            <i :class="mobileMenuOpen ? 'ti ti-x' : 'ti ti-menu-2'" class="text-xl"></i>
                        </button>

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
                @if(isset($title))
                    <div class="px-4 lg:px-8 pt-6 pb-0">
                        <h1 class="text-xl lg:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">{{ $title }}</h1>
                    </div>
                @endif

                <!-- Main Content -->
                <main class="flex-1 overflow-x-hidden overflow-y-auto p-4 lg:p-8 relative">
                    <div class="animate-fade-in">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>

        @livewireScripts

        @stack('scripts')
    </body>
</html>
