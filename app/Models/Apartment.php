<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Apartment extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'building_id',
        'number',
        'floor',
        'type',
        'price',
        'status',
        'occupant_user_id',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'price' => 'decimal:2',
        'floor' => 'integer',
    ];

    /**
     * Boot the model.
     */
    protected static function booted()
    {
        // Automatise le status en fonction de l'occupant
        static::saving(function ($apartment) {
            if ($apartment->isDirty('occupant_user_id')) {
                $apartment->status = $apartment->occupant_user_id ? 'occupé' : 'disponible';
            }
        });

        // Au moment de la création, status par défaut
        static::creating(function ($apartment) {
            if (is_null($apartment->status)) {
                $apartment->status = 'disponible';
            }
        });
    }

    /**
     * Relations
     */
    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function occupant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'occupant_user_id');
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'user_id', 'occupant_user_id');
    }

    /**
     * Scopes
     */
    public function scopeAvailable($query)
    {
        return $query->whereNull('occupant_user_id');
    }

    public function scopeOccupied($query)
    {
        return $query->whereNotNull('occupant_user_id');
    }

    public function scopeInBuilding($query, $buildingId)
    {
        return $query->where('building_id', $buildingId);
    }
}