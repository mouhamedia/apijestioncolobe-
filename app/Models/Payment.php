<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'subscription_id',          // Pour les paiements d'abonnement (super admin)
        'apartment_id',             // Pour les paiements de loyer (building admin)
        'amount',
        'currency',
        'provider',
        'provider_transaction_id',
        'status',
        'paid_at',
    ];

    protected $dates = ['paid_at'];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    /**
     * Relation avec l'abonnement (paiements SaaS)
     */
    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    /**
     * Relation avec l'appartement (paiements de loyer)
     */
    public function apartment()
    {
        return $this->belongsTo(Apartment::class);
    }

    /**
     * Relation avec le locataire (via l'appartement)
     */
    public function occupant()
    {
        return $this->hasOneThrough(User::class, Apartment::class, 'id', 'id', 'apartment_id', 'occupant_user_id');
    }

    public function reminders()
    {
        return $this->hasMany(PaymentReminder::class);
    }
}