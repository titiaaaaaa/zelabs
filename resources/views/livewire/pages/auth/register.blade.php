<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false));
    }
}; ?>

<div class="min-h-screen bg-slate-50 dark:bg-midnight-950 flex items-center justify-center p-6 relative overflow-hidden">
    
    <!-- Background Elements -->
    <div class="absolute inset-0 opacity-40">
        <img src="https://images.unsplash.com/photo-1542382189-f2600a163c2f?auto=format&w=1920&q=80&fit=crop" alt="Logistics background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-midnight-950 via-transparent to-midnight-950"></div>
    </div>

    <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-midnight-600/10 blur-[120px] rounded-full"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-white/5 blur-[120px] rounded-full"></div>

    <div class="relative w-full max-w-[480px] z-10 animate-in">
        
        <!-- Header -->
        <div class="flex flex-col items-center mb-8">
            <div class="w-16 h-16 bg-midnight-600 rounded-2xl flex items-center justify-center shadow-2xl shadow-midnight-600/30 mb-4 transform -rotate-3 transition hover:rotate-0 duration-300">
                <i class="ti ti-package text-slate-900 dark:text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white tracking-tight uppercase">ZELABS</h1>
            <p class="text-slate-400 mt-2 text-sm">Gestion Logistique Intelligente</p>
        </div>

        <!-- Register Card -->
        <div class="glass-card rounded-[32px] p-8 sm:p-10">
            <div class="mb-6">
                <h2 class="text-2xl font-semibold text-slate-900 dark:text-white">Créer un compte</h2>
                <p class="text-slate-400 text-sm mt-1">Rejoignez Zelabs dès aujourd'hui.</p>
            </div>

            <form wire:submit="register" class="space-y-4">
                
                <!-- Name -->
                <div class="space-y-1.5">
                    <label for="name" class="text-xs font-medium text-slate-700 dark:text-slate-300 uppercase tracking-widest ml-1">Nom complet</label>
                    <div class="relative flex items-center transition-all duration-200 border border-white/10 rounded-2xl bg-black/40 input-focus">
                        <span class="absolute left-4 text-slate-500">
                            <i class="ti ti-user text-xl"></i>
                        </span>
                        <input wire:model="name" type="text" id="name" name="name" required autofocus autocomplete="name" placeholder="John Doe" class="w-full bg-transparent border-none py-3.5 pl-12 pr-4 text-slate-900 dark:text-white placeholder-slate-600 focus:ring-0 outline-none">
                    </div>
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <!-- Email Address -->
                <div class="space-y-1.5">
                    <label for="email" class="text-xs font-medium text-slate-700 dark:text-slate-300 uppercase tracking-widest ml-1">Email professionnel</label>
                    <div class="relative flex items-center transition-all duration-200 border border-white/10 rounded-2xl bg-black/40 input-focus">
                        <span class="absolute left-4 text-slate-500">
                            <i class="ti ti-mail text-xl"></i>
                        </span>
                        <input wire:model="email" type="email" id="email" name="email" required autocomplete="username" placeholder="votre@zelabs.com" class="w-full bg-transparent border-none py-3.5 pl-12 pr-4 text-slate-900 dark:text-white placeholder-slate-600 focus:ring-0 outline-none">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <!-- Password -->
                <div class="space-y-1.5">
                    <label for="password" class="text-xs font-medium text-slate-700 dark:text-slate-300 uppercase tracking-widest ml-1">Mot de passe</label>
                    <div class="relative flex items-center transition-all duration-200 border border-white/10 rounded-2xl bg-black/40 input-focus">
                        <span class="absolute left-4 text-slate-500">
                            <i class="ti ti-lock text-xl"></i>
                        </span>
                        <input wire:model="password" type="password" id="password" name="password" required autocomplete="new-password" placeholder="••••••••••••" class="w-full bg-transparent border-none py-3.5 pl-12 pr-4 text-slate-900 dark:text-white placeholder-slate-600 focus:ring-0 outline-none">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <!-- Confirm Password -->
                <div class="space-y-1.5">
                    <label for="password_confirmation" class="text-xs font-medium text-slate-700 dark:text-slate-300 uppercase tracking-widest ml-1">Confirmer le mot de passe</label>
                    <div class="relative flex items-center transition-all duration-200 border border-white/10 rounded-2xl bg-black/40 input-focus">
                        <span class="absolute left-4 text-slate-500">
                            <i class="ti ti-lock-check text-xl"></i>
                        </span>
                        <input wire:model="password_confirmation" type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••••••" class="w-full bg-transparent border-none py-3.5 pl-12 pr-4 text-slate-900 dark:text-white placeholder-slate-600 focus:ring-0 outline-none">
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-midnight-600 hover:bg-midnight-500 active:scale-[0.98] text-white font-semibold py-4 rounded-2xl transition-all duration-200 shadow-xl shadow-midnight-600/20">
                    S'inscrire
                </button>
            </form>

            <div class="mt-6 text-center border-t border-white/5 pt-6">
                <p class="text-sm text-slate-500">
                    Déjà un compte ? 
                    <a href="{{ route('login') }}" class="text-midnight-400 font-medium hover:underline ml-1" wire:navigate>Se connecter</a>
                </p>
            </div>
        </div>

        <!-- Footer Info -->
        <div class="mt-8 flex items-center justify-center space-x-2 text-slate-500 text-xs">
            <i class="ti ti-shield-check"></i>
            <span>Serveur sécurisé & données chiffrées</span>
        </div>
    </div>
</div>
