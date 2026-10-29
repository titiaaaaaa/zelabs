<div>
    {{-- Messages flash en haut --}}
    @if(session()->has('success'))
        <div class="fixed top-4 right-4 z-50 bg-green-500/90 backdrop-blur-sm border border-green-400/50 rounded-xl px-6 py-4 flex items-center gap-3 shadow-2xl animate-slide-in">
            <i class="ti ti-circle-check text-white text-2xl"></i>
            <span class="text-sm font-semibold text-white">{{ session('success') }}</span>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="fixed top-4 right-4 z-50 bg-red-500/90 backdrop-blur-sm border border-red-400/50 rounded-xl px-6 py-4 flex items-center gap-3 shadow-2xl animate-slide-in">
            <i class="ti ti-alert-circle text-white text-2xl"></i>
            <span class="text-sm font-semibold text-white">{{ session('error') }}</span>
        </div>
    @endif

    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-50 via-white to-slate-100 dark:from-slate-950 dark:via-slate-900 dark:to-slate-950 p-4">
    <div class="w-full max-w-2xl">
        
        {{-- Logo --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-3 mb-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-xl shadow-indigo-500/20">
                    <i class="ti ti-building-store text-2xl text-white"></i>
                </div>
                <h1 class="text-3xl font-black bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                    ZLMS
                </h1>
            </div>
            <p class="text-sm text-slate-500 dark:text-slate-400">Zelabs Logistics Management System</p>
        </div>

        <div class="glass-card rounded-3xl p-8 shadow-2xl border border-slate-200 dark:border-slate-800">
            
            @if(!$requestSent)
                {{-- Alerte principale --}}
                <div class="bg-amber-500/10 border-2 border-amber-500/20 rounded-2xl p-6 mb-6">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-amber-500/20 flex items-center justify-center shrink-0">
                            <i class="ti ti-alert-triangle text-2xl text-amber-400"></i>
                        </div>
                        <div class="flex-1">
                            <h2 class="text-lg font-bold text-amber-400 mb-2">Compte en attente d'association</h2>
                            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                Votre compte n'est pas encore associé à un compte client marchand. 
                                Pour accéder aux fonctionnalités de la plateforme, veuillez remplir le formulaire ci-dessous. 
                                Un administrateur vous contactera dans les plus brefs délais pour finaliser l'association.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Formulaire --}}
                <form wire:submit="sendRequest" class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2 block">
                                Nom complet *
                            </label>
                            <input wire:model="name" type="text" required
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all">
                            @error('name') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2 block">
                                Email *
                            </label>
                            <input wire:model="email" type="email" required
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all">
                            @error('email') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2 block">
                                Téléphone *
                            </label>
                            <input wire:model="phone" type="tel" required
                                placeholder="+225 00 00 00 00 00"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all">
                            @error('phone') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2 block">
                                Quartier / Localisation *
                            </label>
                            <input wire:model="neighborhood" type="text" required
                                placeholder="Ex: Cocody, Angré 7ème tranche"
                                class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition-all">
                            @error('neighborhood') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="bg-blue-500/10 border border-blue-500/20 rounded-xl p-4">
                        <div class="flex items-start gap-3">
                            <i class="ti ti-info-circle text-blue-400 text-lg shrink-0 mt-0.5"></i>
                            <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                                Ces informations seront transmises aux administrateurs pour créer votre compte client marchand. 
                                Vous recevrez un email de confirmation une fois votre compte associé.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3 pt-4">
                        <button type="submit" wire:loading.attr="disabled"
                            class="flex-1 py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-sm font-semibold transition-all shadow-lg shadow-indigo-500/25 flex items-center justify-center gap-2 disabled:opacity-60">
                            <span wire:loading.remove wire:target="sendRequest">
                                <i class="ti ti-send"></i> Envoyer la demande
                            </span>
                            <span wire:loading wire:target="sendRequest" class="flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                </svg>
                                Envoi en cours...
                            </span>
                        </button>
                    </div>
                </form>

                {{-- Bouton de déconnexion en dehors du formulaire --}}
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" 
                        class="w-full py-3 rounded-xl border-2 border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm font-semibold transition-all flex items-center justify-center gap-2">
                        <i class="ti ti-logout"></i>
                        Se déconnecter
                    </button>
                </form>

            @else
                {{-- Confirmation --}}
                <div class="text-center py-8">
                    <div class="w-20 h-20 rounded-full bg-green-500/10 flex items-center justify-center mx-auto mb-6">
                        <i class="ti ti-circle-check text-5xl text-green-400"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-3">Demande envoyée !</h2>
                    <p class="text-slate-600 dark:text-slate-400 max-w-md mx-auto mb-8 leading-relaxed">
                        Votre demande d'association a été transmise aux administrateurs. 
                        Vous recevrez un email dès que votre compte sera associé à un compte client.
                    </p>
                    
                    <div class="bg-slate-100 dark:bg-slate-800 rounded-xl p-6 mb-6">
                        <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3">Informations transmises :</h3>
                        <div class="space-y-2 text-left">
                            <div class="flex items-center gap-3 text-sm">
                                <i class="ti ti-user text-slate-400"></i>
                                <span class="text-slate-600 dark:text-slate-400">{{ $name }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-sm">
                                <i class="ti ti-mail text-slate-400"></i>
                                <span class="text-slate-600 dark:text-slate-400">{{ $email }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-sm">
                                <i class="ti ti-phone text-slate-400"></i>
                                <span class="text-slate-600 dark:text-slate-400">{{ $phone }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-sm">
                                <i class="ti ti-map-pin text-slate-400"></i>
                                <span class="text-slate-600 dark:text-slate-400">{{ $neighborhood }}</span>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="py-3 px-8 rounded-xl border-2 border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm font-semibold transition-all inline-flex items-center gap-2">
                            <i class="ti ti-logout"></i>
                            Se déconnecter
                        </button>
                    </form>
                </div>
            @endif

        </div>

        {{-- Messages flash --}}
        @if(session()->has('success'))
            <div class="mt-4 bg-green-500/10 border border-green-500/20 rounded-xl px-4 py-3 flex items-center gap-3">
                <i class="ti ti-circle-check text-green-400 text-xl"></i>
                <span class="text-sm text-green-400">{{ session('success') }}</span>
            </div>
        @endif

        @if(session()->has('error'))
            <div class="mt-4 bg-red-500/10 border border-red-500/20 rounded-xl px-4 py-3 flex items-center gap-3">
                <i class="ti ti-alert-circle text-red-400 text-xl"></i>
                <span class="text-sm text-red-400">{{ session('error') }}</span>
            </div>
        @endif

    </div>
</div>

</div>