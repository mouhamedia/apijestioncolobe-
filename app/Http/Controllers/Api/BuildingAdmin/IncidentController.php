<?php

namespace App\Http\Controllers\Api\BuildingAdmin;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use Illuminate\Http\Request;

class IncidentController extends Controller
{
    public function index(Request $request)
    {
        $incidents = Incident::where('building_id', $request->user()->building_id)
            ->with(['user', 'apartment', 'photos'])
            ->latest()
            ->paginate(15);

        return response()->json($incidents);
    }

    public function show(Incident $incident)
    {
        // Vérifier que l'incident appartient à l'immeuble de l'admin
        $incident->load(['user', 'apartment', 'photos', 'interventions.agent']);
        return response()->json($incident);
    }

    public function assignAgent(Request $request, $id)
    {
        $request->validate([
            'agent_id' => 'required|exists:users,id',
        ]);

        $incident = Incident::findOrFail($id);
        $incident->update([
            'status' => 'in_progress',
            'assigned_agent_id' => $request->agent_id
        ]);

        return response()->json(['message' => 'Agent assigné avec succès.', 'incident' => $incident]);
    }
}