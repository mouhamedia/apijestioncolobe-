<?php

namespace App\Http\Controllers\Api\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        return response()->json([
            'my_apartment' => $request->user()->apartment,
            'unpaid_bills' => Payment::where('user_id', $userId)->where('status', 'pending')->sum('amount'),
            'active_incidents' => Incident::where('user_id', $userId)->where('status', '!=', 'resolved')->count(),
            'upcoming_reservations' => Reservation::where('user_id', $userId)->where('reserved_at', '>=', now())->count(),
            'recent_activity' => [
                'payments' => Payment::where('user_id', $userId)->latest()->take(3)->get(),
                'incidents' => Incident::where('user_id', $userId)->latest()->take(3)->get(),
            ]
        ]);
    }
}