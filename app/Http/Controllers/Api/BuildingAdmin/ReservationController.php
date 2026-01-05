<?php

namespace App\Http\Controllers\Api\BuildingAdmin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request) {
        return Reservation::where('building_id', $request->user()->building_id)->with(['user', 'space'])->get();
    }

    public function update(Request $request, $id) {
        $res = Reservation::findOrFail($id);
        $res->update($request->only('status')); // approved, rejected
        return response()->json($res);
    }
}