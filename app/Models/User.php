<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // ← Indispensable pour les tokens API

class User extends Authenticatable
{
    use HasApiTokens, Notifiable; // ← Ajout de HasApiTokens

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role_id',
        'building_id',
        'apartment_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // ======================
    // Relations
    // ======================

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function apartment()
    {
        return $this->belongsTo(Apartment::class, 'apartment_id');
    }

    // Incidents déclarés par cet utilisateur (locataire ou admin)
    public function incidents()
    {
        return $this->hasMany(Incident::class, 'reported_by');
    }

    // Interventions réalisées par cet utilisateur (si c'est un agent)
    public function interventions()
    {
        return $this->hasMany(Intervention::class, 'agent_id');
    }

    // Devis soumis par cet utilisateur (agent)
    public function quotes()
    {
        return $this->hasMany(Quote::class, 'agent_id');
    }

    // Réservations faites par cet utilisateur
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    // Messages envoyés par cet utilisateur
    public function messages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    // Évaluations données par cet utilisateur
    public function ratingsGiven()
    {
        return $this->hasMany(Rating::class, 'rated_by');
    }

    // Évaluations reçues (si c'est un agent)
    public function ratingsReceived()
    {
        return $this->hasMany(Rating::class, 'agent_id');
    }
}