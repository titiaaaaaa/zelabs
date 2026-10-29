<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckClientAssociation
{
    /**
     * Vérifie si un utilisateur avec le rôle "client" a un client_id associé.
     * Si non, redirige vers une page d'attente.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Si l'utilisateur est un client mais n'a pas de client_id associé
        if ($user && $user->isClient() && !$user->client_id) {
            // Autoriser l'accès uniquement à la page d'attente et à la déconnexion
            if (!$request->routeIs('client.pending-association') && !$request->routeIs('logout')) {
                return redirect()->route('client.pending-association');
            }
        }

        return $next($request);
    }
}
