<?php

namespace App\Http\Controllers\Api\Agent;

use App\Http\Controllers\Controller;
use App\Models\Intervention;
use Illuminate\Http\Request;

class InterventionController extends Controller
{
    public function index(Request $request)
    {
        // L'agent voit ses interventions assignées
        $interventions = Intervention::where('agent_id', $request->user()->id)
            ->with('incident')
            ->get();
            
        return response()->json($interventions);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:in_progress,completed']);
        
        $intervention = Intervention::where('agent_id', $request->user()->id)->findOrFail($id);
        $intervention->update(['status' => $request->status]);

        return response()->json(['message' => 'Statut mis à jour']);
    }
}