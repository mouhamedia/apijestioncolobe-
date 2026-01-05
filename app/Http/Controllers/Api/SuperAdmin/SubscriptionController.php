<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::with(['building', 'plan'])->latest()->paginate(20);
        return response()->json($subscriptions);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:active,suspended,expired']);
        
        $subscription = Subscription::findOrFail($id);
        $subscription->update(['status' => $request->status]);

        return response()->json(['message' => 'Statut de l\'abonnement mis à jour.']);
    }
}