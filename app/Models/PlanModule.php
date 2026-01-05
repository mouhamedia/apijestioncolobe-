<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class PlanModule extends Pivot
{
    protected $table = 'plan_modules';

    protected $fillable = ['plan_id', 'module_id', 'price_override'];

    protected $casts = [
        'price_override' => 'decimal:2',
    ];
}