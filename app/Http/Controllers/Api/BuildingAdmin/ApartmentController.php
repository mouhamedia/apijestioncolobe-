<?php

namespace App\Http\Controllers\Api\BuildingAdmin;

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use Illuminate\Http\Request;

class ApartmentController extends Controller
{
    // 1. Voir tous les appartements du bâtiment du gérant
    public function index(Request $request)
    {
        $apartments = Apartment::where('building_id', $request->user()->building_id)
            ->with('occupant') 
            ->get();

        return response()->json($apartments);
    }

    // 2. VOIR UNIQUEMENT LES APPARTEMENTS LIBRES (Sécurisé)
    public function available(Request $request)
    {
        $available = Apartment::where('building_id', $request->user()->building_id)
            ->where(function($query) {
                $query->whereNull('occupant_user_id')
                      ->where('status', 'disponible');
            })
            ->get();

        return response()->json($available);
    }

    // 3. STATISTIQUES POUR LE DASHBOARD (À ajouter pour corriger le "0" sur React)
    public function getStats(Request $request)
    {
        $buildingId = $request->user()->building_id;

        return response()->json([
            'apartments_count' => Apartment::where('building_id', $buildingId)->count(),
            'tenants_count'    => \App\Models\User::where('building_id', $buildingId)
                                    ->whereHas('role', fn($q) => $q->where('name', 'tenant'))
                                    ->count(),
            'incidents_count'  => \App\Models\Incident::whereHas('apartment', function($q) use ($buildingId) {
                                        $q->where('building_id', $buildingId);
                                    })->where('status', 'open')->count(),
        ]);
    }

    // 4. CRÉER UN APPARTEMENT
    public function store(Request $request)
    {
        $request->validate([
            'number' => 'required|string',
            'floor' => 'required|integer',
            'price' => 'required|numeric',
            'type' => 'required|string', 
        ]);

        $apartment = Apartment::create([
            'number' => $request->number,
            'floor' => $request->floor,
            'price' => $request->price,
            'type' => $request->type,
            'status' => 'disponible',
            'building_id' => $request->user()->building_id, 
        ]);

        return response()->json(['message' => 'Appartement créé avec succès', 'apartment' => $apartment], 201);
    }
}