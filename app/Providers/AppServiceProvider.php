<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Quand l'app est servie derrière un proxy HTTPS (ex: ngrok) mais que
        // `php artisan serve` tourne en HTTP, on force la génération d'URLs en
        // HTTPS pour éviter le blocage des assets (mixed content).
        if (str_starts_with((string) config('app.url'), 'https://')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        \Illuminate\Support\Facades\Gate::before(function (\App\Models\User $user, string $ability) {
            return $user->isAdmin() ? true : null;
        });
    }
}
