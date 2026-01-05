<?php

namespace App\Http\Controllers\Api\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request) {
        return Payment::where('user_id', $request->user()->id)->get();
    }

    public function store(Request $request) {
        // Simulation d'initiation de paiement (ex: Stripe ou Wave)
        $payment = Payment::create([
            'user_id' => $request->user()->id,
            'building_id' => $request->user()->building_id,
            'amount' => $request->amount,
            'type' => 'rent',
            'status' => 'pending',
            'reference' => 'PAY-' . uniqid()
        ]);
        return response()->json($payment);
    }
}