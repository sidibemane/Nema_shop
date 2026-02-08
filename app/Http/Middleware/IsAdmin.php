<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si l'utilisateur est connecté
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté');
        }

        // Vérifier si l'utilisateur est admin
        if (!auth()->user()->is_admin) {
            return redirect()->route('home')->with('error', 'Accès non autorisé');
        }

        return $next($request);
    }
}