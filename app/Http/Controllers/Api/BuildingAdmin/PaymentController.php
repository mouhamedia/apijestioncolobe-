<?php

namespace App\Http\Controllers\Api\BuildingAdmin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::where('building_id', $request->user()->building_id)
            ->with(['user', 'apartment'])
            ->latest()
            ->paginate(20);

        return response()->json($payments);
    }

    // Valider manuellement un paiement (ex: espèce ou virement reçu)
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric',
            'type' => 'required|string', // loyer, charges, caution
        ]);

        $payment = Payment::create([
            'building_id' => $request->user()->building_id,
            'user_id' => $request->user_id,
            'amount' => $request->amount,
            'type' => $request->type,
            'status' => 'completed',
            'paid_at' => now(),
            'reference' => 'MANUAL-' . time(),
        ]);

        return response()->json(['message' => 'Paiement enregistré.', 'payment' => $payment], 201);
    }
}