<?php

namespace App\Http\Controllers\Api\BuildingAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AgentController extends Controller
{
    public function index(Request $request) {
        return User::where('building_id', $request->user()->building_id)
            ->whereHas('role', fn($q) => $q->where('name', 'agent'))
            ->get();
    }

    public function store(Request $request) {
        $request->validate(['name' => 'required', 'email' => 'required|unique:users', 'service' => 'required']);
        
        $role = Role::where('name', 'agent')->first();
        $agent = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('password'),
            'role_id' => $role->id,
            'building_id' => $request->user()->building_id,
            'job_title' => $request->service // ex: Plombier, Électricien
        ]);

        return response()->json($agent, 201);
    }
}