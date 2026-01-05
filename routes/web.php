<?php

use Illuminate\Support\Facades\Route;

// Route de test pour vérifier que le serveur marche
Route::get('/', function () {
    return response()->json([
        'message' => 'Bienvenue sur l\'API Gestion Colobe 🏢',
        'version' => '1.0.0',
        'status' => 'API en ligne et prête !',
        'documentation' => 'Les endpoints sont sous /api/...',
        'login_endpoint' => url('/api/login'),
    ]);
});

// Optionnel : une route de santé pour vérifier que tout va bien
Route::get('/health', function () {
    return response()->json(['status' => 'OK', 'time' => now()]);
});