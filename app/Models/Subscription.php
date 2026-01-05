<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'building_id',
        'plan_id',
        'status',
        'starts_at',
        'ends_at',
    ];

    protected $dates = ['starts_at', 'ends_at'];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function modules()
    {
        return $this->belongsToMany(Module::class, 'subscription_modules')
                    ->withPivot('price_override');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}