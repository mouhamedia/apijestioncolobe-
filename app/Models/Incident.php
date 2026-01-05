<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    protected $fillable = [
        'building_id',
        'apartment_id',
        'reported_by',
        'title',
        'description',
        'location',
        'status',
        'priority',
        'resolved_at',
    ];

    protected $dates = ['resolved_at'];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function apartment()
    {
        return $this->belongsTo(Apartment::class);
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function photos()
    {
        return $this->hasMany(IncidentPhoto::class);
    }

    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }

    public function intervention()
    {
        return $this->hasOne(Intervention::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }
}