<?php

namespace App\Http\Controllers\Api\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function store(Request $request) {
        $request->validate(['space_id' => 'required', 'reserved_at' => 'required|date']);
        $res = Reservation::create([
            'user_id' => $request->user()->id,
            'building_id' => $request->user()->building_id,
            'space_id' => $request->space_id,
            'reserved_at' => $request->reserved_at,
            'status' => 'pending'
        ]);
        return response()->json($res, 201);
    }
}