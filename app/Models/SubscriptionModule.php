<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class SubscriptionModule extends Pivot
{
    protected $table = 'subscription_modules';

    protected $fillable = ['subscription_id', 'module_id', 'price_override'];

    protected $casts = [
        'price_override' => 'decimal:2',
    ];
}