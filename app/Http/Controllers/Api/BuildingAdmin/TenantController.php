<?php

namespace App\Http\Controllers\Api\BuildingAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Apartment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $tenants = User::where('building_id', $request->user()->building_id)
            ->whereHas('role', fn($q) => $q->where('name', 'tenant'))
            ->with('apartment')
            ->paginate(15);

        return response()->json($tenants);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string',
            'apartment_id' => 'required|exists:apartments,id',
        ]);

        $role = Role::where('name', 'tenant')->first();

        $tenant = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make('password123'), // À changer par le locataire
            'role_id' => $role->id,
            'building_id' => $request->user()->building_id,
            'apartment_id' => $request->apartment_id,
        ]);

        // Optionnel: Mettre à jour l'occupant dans la table apartments
        Apartment::where('id', $request->apartment_id)->update(['occupant_user_id' => $tenant->id]);

        return response()->json(['message' => 'Locataire créé avec succès', 'tenant' => $tenant], 201);
    }
}