<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    /**
     * Récupère les statistiques globales pour le tableau de bord SuperAdmin.
     */
    public function index(): JsonResponse
    {
        try {
            // 1. Comptage simple des entités
            $totalBuildings = Building::count();
            $totalUsers = User::count();
            
            // On ne compte que les abonnements réellement actifs
            $activeSubs = Subscription::where('status', 'active')->count();

            // 2. Calcul du Revenu Total
            $totalRevenue = Subscription::where('subscriptions.status', 'active')
                ->join('plans', 'subscriptions.plan_id', '=', 'plans.id')
                ->sum('plans.price_monthly') ?? 0;

            // 3. Récupération des 5 derniers immeubles avec leurs relations
            $recentBuildings = Building::with(['subscription.plan'])
                ->latest()
                ->take(5)
                ->get();

            // 4. Préparation des données pour le graphique (6 derniers mois)
            $monthlyRevenue = DB::table('subscriptions')
                ->join('plans', 'subscriptions.plan_id', '=', 'plans.id')
                ->select(
                    DB::raw('SUM(plans.price_monthly) as sum'),
                    DB::raw("DATE_FORMAT(subscriptions.created_at, '%b') as month"),
                    DB::raw('MIN(subscriptions.created_at) as first_created')
                )
                ->where('subscriptions.created_at', '>', now()->subMonths(6))
                ->where('subscriptions.status', 'active')
                ->groupBy('month')
                ->orderBy('first_created', 'ASC')
                ->get();

            return response()->json([
                'success' => true,
                'stats' => [
                    'total_buildings'      => (int)$totalBuildings,
                    'total_revenue'        => (int)$totalRevenue,
                    'active_subscriptions' => (int)$activeSubs,
                    'total_users'          => (int)$totalUsers,
                ],
                'recent_buildings' => $recentBuildings,
                'chart_data'       => $monthlyRevenue
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement du dashboard',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
