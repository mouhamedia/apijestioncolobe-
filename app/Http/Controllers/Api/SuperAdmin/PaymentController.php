<?php

namespace App\Http\Controllers\Api\BuildingAdmin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request) {
        return Payment::where('building_id', $request->user()->building_id)
            ->with(['user', 'apartment'])
            ->latest()
            ->paginate(20);
    }

    public function validatePayment($id) {
        $payment = Payment::findOrFail($id);
        $payment->update(['status' => 'paid', 'paid_at' => now()]);
        return response()->json(['message' => 'Paiement confirmé']);
    }
}