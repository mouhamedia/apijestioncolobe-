<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    /**
     * Connexion et génération du token Sanctum
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        // Vérification des identifiants
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Les identifiants fournis sont incorrects.',
                'errors' => [
                    'email' => ['Email ou mot de passe invalide.']
                ]
            ], 401);
        }

        // Optionnel : Supprimer les anciens tokens pour n'avoir qu'une session active
        $user->tokens()->delete();

        // Génère le token API
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie !',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role, // Renvoie "super_admin" ou "building_admin"
                'building_id' => $user->building_id, // Crucial pour le Building Admin
            ],
        ]);
    }

    /**
     * Retourne les informations de l'utilisateur connecté (pour le rafraîchissement)
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        
        // Ici on charge la relation 'building' uniquement si elle existe
        return response()->json([
            'user' => $user->load('building'),
        ]);
    }

    /**
     * Déconnexion : supprime le token actuel
     */
    public function logout(Request $request): JsonResponse
    {
        // Supprime le token qui a servi à l'authentification actuelle
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie.',
        ]);
    }
}