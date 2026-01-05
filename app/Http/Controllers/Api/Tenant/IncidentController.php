<?php

namespace App\Http\Controllers\Api\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use Illuminate\Http\Request;

class IncidentController extends Controller
{
    public function index(Request $request)
    {
        // Le locataire ne voit que SES incidents
        $incidents = Incident::where('user_id', $request->user()->id)->latest()->get();
        return response()->json($incidents);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,urgent',
        ]);

        $incident = Incident::create([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => 'pending',
            'user_id' => $request->user()->id,
            'building_id' => $request->user()->building_id,
            'apartment_id' => $request->user()->apartment_id,
        ]);

        return response()->json(['message' => 'Incident signalé', 'incident' => $incident], 201);
    }
}