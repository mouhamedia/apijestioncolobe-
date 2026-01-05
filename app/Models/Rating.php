<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = [
        'incident_id',
        'rated_by',
        'agent_id',
        'rating',
        'comment',
    ];

    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }

    public function rater()
    {
        return $this->belongsTo(User::class, 'rated_by');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}