<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = ['name', 'description'];

    // Un module peut être inclus dans plusieurs plans
    public function plans()
    {
        return $this->belongsToMany(Plan::class, 'plan_modules');
    }

    // Un module peut être activé en add-on sur plusieurs abonnements
    public function subscriptions()
    {
        return $this->belongsToMany(Subscription::class, 'subscription_modules');
    }
}