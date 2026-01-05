<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class BuildingController extends Controller
{
    /**
     * Liste tous les immeubles (visible uniquement par super_admin)
     */
    public function index()
    {
        $buildings = Building::with(['creator', 'subscription.plan', 'apartments'])
            ->latest()
            ->paginate(15);

        return response()->json([
            'data' => $buildings,
            'message' => 'Liste des immeubles récupérée avec succès.'
        ]);
    }

    /**
     * Créer un nouvel immeuble + admin immeuble + abonnement
     */
    public function store(Request $request)
    {
        $request->validate([
            // Infos immeuble
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'city' => 'required|string',
            'country' => 'string',
            'total_apartments' => 'required|integer|min:1',

            // Infos admin immeuble
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|unique:users,email',
            'admin_phone' => 'required|string',
            'admin_password' => 'required|string|min:8',

            // Plan choisi
            'plan_id' => 'required|exists:plans,id',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                // 1. Créer l'immeuble
                $building = Building::create([
                    'name' => $request->name,
                    'address' => $request->address,
                    'city' => $request->city,
                    'country' => $request->country ?? 'Sénégal',
                    'total_apartments' => $request->total_apartments,
                    'created_by' => $request->user()->id, // super_admin connecté
                ]);

                // 2. Récupérer le rôle building_admin
                $buildingAdminRole = Role::where('name', 'building_admin')->first();

                if (!$buildingAdminRole) {
                    throw ValidationException::withMessages([
                        'role' => ['Le rôle building_admin n\'existe pas. Lancez les seeders.'],
                    ]);
                }

                // 3. Créer l'utilisateur admin de l'immeuble
                $adminUser = User::create([
                    'name' => $request->admin_name,
                    'email' => $request->admin_email,
                    'phone' => $request->admin_phone,
                    'password' => Hash::make($request->admin_password),
                    'role_id' => $buildingAdminRole->id,
                    'building_id' => $building->id,
                    'apartment_id' => null,
                ]);

                // 4. Créer l'abonnement
                Subscription::create([
                    'building_id' => $building->id,
                    'plan_id' => $request->plan_id,
                    'status' => 'active',
                    'starts_at' => now(),
                    'ends_at' => now()->addYear(), // À ajuster plus tard avec paiement réel
                ]);

                // Charger les relations pour la réponse
                $building->load(['subscription.plan', 'creator']);

                return response()->json([
                    'message' => 'Immeuble créé avec succès !',
                    'building' => $building,
                    'admin_credentials' => [
                        'email' => $adminUser->email,
                        'temporary_password' => $request->admin_password,
                        'note' => 'L\'administrateur doit changer son mot de passe à la première connexion.',
                    ]
                ], 201);
            });
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la création de l\'immeuble.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Afficher les détails d'un immeuble
     */
    public function show(Building $building)
    {
        $building->load(['creator', 'subscription.plan', 'apartments.occupant']);

        return response()->json([
            'data' => $building,
            'message' => 'Détails de l\'immeuble récupérés avec succès.'
        ]);
    }

    /**
     * Update et destroy (à implémenter plus tard si besoin)
     */
    public function update(Request $request, Building $building)
    {
        return response()->json(['message' => 'Mise à jour non implémentée pour le moment.'], 501);
    }

    public function destroy(Building $building)
    {
        return response()->json(['message' => 'Suppression non implémentée pour le moment.'], 501);
    }
}