<?php

namespace App\Http\Controllers\Api\Agent;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use Illuminate\Http\Request;

class IncidentController extends Controller
{
    public function index(Request $request) {
        // Incidents assignés à cet agent
        return Incident::where('assigned_agent_id', $request->user()->id)
            ->whereIn('status', ['open', 'in_progress'])
            ->with('apartment')
            ->get();
    }
}