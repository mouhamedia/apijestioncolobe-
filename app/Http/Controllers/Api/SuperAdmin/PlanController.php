<?php
namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index() {
        return response()->json(Plan::with('modules')->get());
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'duration_months' => 'required|integer',
            'max_apartments' => 'required|integer'
        ]);
        $plan = Plan::create($data);
        return response()->json($plan, 201);
    }
}