<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentReminder extends Model
{
    protected $fillable = [
        'payment_id',
        'sent_at',
        'channel',
    ];

    protected $dates = ['sent_at'];

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}