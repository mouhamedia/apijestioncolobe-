<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncidentPhoto extends Model
{
    protected $fillable = ['incident_id', 'url'];

    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }
}