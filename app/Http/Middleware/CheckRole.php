<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        // Si aucun rôle n'est spécifié, on laisse passer si l'utilisateur est authentifié
        if (empty($roles)) {
            return $next($request);
        }

        // Vérifie si le rôle de l'utilisateur fait partie des rôles autorisés
        if (in_array($request->user()->role, $roles, true)) {
            return $next($request);
        }

        abort(403, 'Accès non autorisé. Vous ne disposez pas des permissions requises.');
    }
}
