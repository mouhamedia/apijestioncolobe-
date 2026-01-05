<?php

namespace App\Http\Controllers\Api\BuildingAdmin;

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use App\Models\Incident;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $buildingId = $user->building_id;

        if (!$buildingId) {
            return response()->json(['message' => 'Aucun immeuble associé à cet administrateur'], 404);
        }

        // Statistiques
        $stats = [
            'apartments_count' => Apartment::where('building_id', $buildingId)->count(),
            'tenants_count' => User::where('building_id', $buildingId)
                ->whereHas('role', fn($q) => $q->where('name', 'tenant'))
                ->count(),
            'incidents_count' => Incident::where('building_id', $buildingId)
                ->where('status', 'pending')
                ->count(),
            // Temporaire : pas de paiement loyer pour l'instant
            'monthly_revenue' => 0,
        ];

        // Derniers paiements (abonnements de l'immeuble — si tu en as)
        $recentPayments = Payment::whereHas('subscription', fn($q) => $q->where('building_id', $buildingId))
            ->latest()
            ->take(5)
            ->get();

        // Alertes
        $alerts = Incident::where('building_id', $buildingId)
            ->where('status', 'pending')
            ->where('priority', 'high')
            ->latest()
            ->take(3)
            ->get();

        return response()->json([
            'success' => true,
            'building_name' => $user->building->name ?? 'Mon Immeuble',
            'stats' => $stats,
            'recent_payments' => $recentPayments,
            'alerts' => $alerts,
        ]);
    }
}