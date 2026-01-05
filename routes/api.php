<?php

use Illuminate\Support\Facades\Route;

// Controller Auth
use App\Http\Controllers\Api\AuthController;

// Namespaces pour les controllers par rôle
use App\Http\Controllers\Api\SuperAdmin as SuperAdmin;
use App\Http\Controllers\Api\BuildingAdmin as BuildingAdmin;
use App\Http\Controllers\Api\Tenant as Tenant;
use App\Http\Controllers\Api\Agent as Agent;
use App\Http\Controllers\Api\Common as Common;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Protected Routes (auth:sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    /*
    |--------------------------------------------------------------------------
    | SUPER ADMIN : Gestion globale du SaaS
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:super_admin')
        ->prefix('superadmin')
        ->group(function () {
            Route::get('/dashboard', [SuperAdmin\DashboardController::class, 'index']);

            Route::apiResource('buildings', SuperAdmin\BuildingController::class);
            Route::apiResource('plans', SuperAdmin\PlanController::class);
            Route::apiResource('modules', SuperAdmin\ModuleController::class);
            Route::apiResource('subscriptions', SuperAdmin\SubscriptionController::class);

            // Exemple : changer le statut d'une subscription
            Route::patch('subscriptions/{subscription}/status', [SuperAdmin\SubscriptionController::class, 'updateStatus']);
        });

    /*
    |--------------------------------------------------------------------------
    | BUILDING ADMIN : Gestion de SON immeuble
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:building_admin')
        ->prefix('buildingadmin')
        ->group(function () {
            // Route pour les stats du dashboard (appelée par React)
            Route::get('/stats', [BuildingAdmin\DashboardController::class, 'index']);
            Route::get('/dashboard', [BuildingAdmin\DashboardController::class, 'index']);

            Route::apiResource('apartments', BuildingAdmin\ApartmentController::class);
            Route::apiResource('tenants', BuildingAdmin\TenantController::class);
            Route::apiResource('agents', BuildingAdmin\AgentController::class);
            Route::apiResource('incidents', BuildingAdmin\IncidentController::class);
            Route::apiResource('payments', BuildingAdmin\PaymentController::class);
            Route::apiResource('reservations', BuildingAdmin\ReservationController::class);

            // Assigner un agent à un incident
            Route::post('incidents/{incident}/assign', [BuildingAdmin\IncidentController::class, 'assignAgent']);
        });

    /*
    |--------------------------------------------------------------------------
    | TENANT (Locataire) : Espace personnel
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:tenant')
        ->prefix('tenant')
        ->group(function () {
            Route::get('/dashboard', [Tenant\DashboardController::class, 'index']);

            Route::apiResource('incidents', Tenant\IncidentController::class);
            Route::apiResource('payments', Tenant\PaymentController::class);
            Route::apiResource('reservations', Tenant\ReservationController::class);
            Route::apiResource('concierge-orders', Tenant\ConciergeController::class);
        });

    /*
    |--------------------------------------------------------------------------
    | AGENT (Maintenance / Conciergerie)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:agent_maintenance,agent_concierge'])
        ->prefix('agent')
        ->group(function () {
            Route::get('/dashboard', [Agent\DashboardController::class, 'index']);

            Route::get('/missions', [Agent\MissionController::class, 'index']);
            Route::post('incidents/{incident}/quote', [Agent\DevisController::class, 'store']);
            Route::patch('interventions/{intervention}/status', [Agent\InterventionController::class, 'updateStatus']);
        });

    /*
    |--------------------------------------------------------------------------
    | COMMON : Routes accessibles à tous les rôles authentifiés
    |--------------------------------------------------------------------------
    */
    Route::prefix('common')->group(function () {
        Route::apiResource('messages', Common\MessageController::class);
        Route::post('ratings', [Common\RatingController::class, 'store']);
        Route::get('notifications', [Common\NotificationController::class, 'index']);
        Route::patch('notifications/{id}/read', [Common\NotificationController::class, 'markAsRead']);
    });

});