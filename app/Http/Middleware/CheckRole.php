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
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // Charge la relation role si pas déjà chargée
        if (! $user->relationLoaded('role')) {
            $user->load('role');
        }

        $userRoleName = $user->role?->name;

        // Si aucun rôle spécifique demandé → passe
        if (empty($roles)) {
            return $next($request);
        }

        // Vérifie si le rôle de l'utilisateur est dans la liste autorisée
        if (in_array($userRoleName, $roles)) {
            return $next($request);
        }

        return response()->json([
            'message' => 'Accès refusé. Rôle insuffisant.'
        ], 403);
    }
}