<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Space extends Model
{
    protected $fillable = [
        'building_id',
        'name',
        'description',
        'capacity',
        'price_per_slot',
        'requires_approval',
        'opening_time',
        'closing_time',
    ];

    protected $casts = [
        'price_per_slot' => 'decimal:2',
        'requires_approval' => 'boolean',
    ];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}