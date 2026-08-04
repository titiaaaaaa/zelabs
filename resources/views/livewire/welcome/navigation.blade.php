<nav class="flex items-center gap-3">
    @auth
        <a
            href="{{ url('/dashboard') }}"
            class="rounded-full px-6 py-2.5 border border-white/20 bg-transparent text-xs md:text-sm font-bold tracking-wider uppercase text-white transition-all hover:bg-white/10 focus:outline-none"
        >
            Dashboard
        </a>
    @else
        <a
            href="{{ route('login') }}"
            class="rounded-full px-6 py-2.5 border border-white/20 bg-transparent text-xs md:text-sm font-bold tracking-wider uppercase text-white transition-all hover:bg-white/10 focus:outline-none"
        >
            Se Connecter
        </a>

        @if (Route::has('register'))
            <a
                href="{{ route('register') }}"
                class="rounded-full px-6 py-2.5 bg-white text-xs md:text-sm font-bold tracking-wider uppercase text-black transition-all hover:bg-gray-200 focus:outline-none"
            >
                S'inscrire
            </a>
        @endif
    @endauth
</nav>
