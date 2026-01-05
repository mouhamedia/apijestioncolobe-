<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Intervention extends Model
{
    protected $fillable = [
        'incident_id',
        'quote_id',
        'agent_id',
        'scheduled_at',
        'completed_at',
    ];

    protected $dates = ['scheduled_at', 'completed_at'];

    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }

    public function quote()
    {
        return $this->belongsTo(Quote::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}