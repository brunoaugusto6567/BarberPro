<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barbershop extends Model
{
    /**
     * Campos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'owner_id',
        'name',
        'state',
        'city',
        'neighborhood',
        'street',
        'reference_point',
        'photo',
        'opening_time',
        'closing_time',
    ];

    /**
     * Proprietário da barbearia.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Serviços oferecidos pela barbearia.
     */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    /**
     * Membros e convites da equipe.
     */
    public function members(): HasMany
    {
        return $this->hasMany(BarbershopMember::class);
    }

    /**
     * Expedientes realizados na barbearia.
     */
    public function barberShifts(): HasMany
    {
        return $this->hasMany(BarberShift::class);
    }
}
