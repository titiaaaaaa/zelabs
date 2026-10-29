<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // N'ajouter les headers que si la réponse le permet (certaines réponses binaires n'ont pas de méthode header)
        if (method_exists($response, 'header')) {
            $response->header('X-Frame-Options', 'SAMEORIGIN');
            $response->header('X-XSS-Protection', '1; mode=block');
            $response->header('X-Content-Type-Options', 'nosniff');
            $response->header('Referrer-Policy', 'strict-origin-when-cross-origin');
            $response->header('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
            
            // CSP permissive pour Livewire et Alpine, mais bloque les frames et objets inconnus
            // En développement, on autorise le serveur Vite local
            if (app()->environment('local')) {
                $csp = implode('; ', [
                    "default-src 'self' 'unsafe-inline' 'unsafe-eval' https: data: blob:",
                    "script-src 'self' 'unsafe-inline' 'unsafe-eval' http://127.0.0.1:5173 http://localhost:5173 https://cdn.jsdelivr.net",
                    "style-src 'self' 'unsafe-inline' http://127.0.0.1:5173 http://localhost:5173 https://fonts.googleapis.com https://cdn.jsdelivr.net",
                    "font-src 'self' data: https://fonts.gstatic.com https://cdn.jsdelivr.net",
                    "connect-src 'self' http://127.0.0.1:5173 http://localhost:5173 ws://127.0.0.1:5173 ws://localhost:5173",
                    "img-src 'self' data: https:",
                    "object-src 'none'",
                    "frame-ancestors 'none'"
                ]);
            } else {
                $csp = implode('; ', [
                    "default-src 'self' 'unsafe-inline' 'unsafe-eval' https: data: blob:",
                    "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net",
                    "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net",
                    "font-src 'self' data: https://fonts.gstatic.com https://cdn.jsdelivr.net",
                    "img-src 'self' data: https:",
                    "object-src 'none'",
                    "frame-ancestors 'none'"
                ]);
            }
            
            $response->header('Content-Security-Policy', $csp);
        }

        return $response;
    }
}
