<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    protected $fillable = ['name', 'address', 'city', 'country', 'total_apartments', 'created_by'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function apartments()
    {
        return $this->hasMany(Apartment::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class);
    }

    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }

    public function spaces()
    {
        return $this->hasMany(Space::class);
    }
}