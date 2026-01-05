<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'price_monthly',
        'price_yearly',
        'max_buildings',
        'max_apartments',
        'is_active',
    ];

    protected $casts = [
        'price_monthly' => 'decimal:2',
        'price_yearly' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Un plan a plusieurs modules inclus
    public function modules()
    {
        return $this->belongsToMany(Module::class, 'plan_modules');
    }

    // Un plan peut avoir plusieurs abonnements
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}