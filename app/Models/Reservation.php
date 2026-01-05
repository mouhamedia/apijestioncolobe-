<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'space_id',
        'user_id',
        'start_datetime',
        'end_datetime',
        'event_type',
        'status',
        'total_amount',
        'paid_at',
    ];

    protected $dates = ['start_datetime', 'end_datetime', 'paid_at'];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    public function space()
    {
        return $this->belongsTo(Space::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}