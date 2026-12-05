<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'first_name',
    'last_name',
    'role',
    'photo',
    'phone',
    'state',
    'city',
    'neighborhood',
    'email',
    'password',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Barbearias das quais o usuário é proprietário.
     */
    public function barbershopsOwned(): HasMany
    {
        return $this->hasMany(Barbershop::class, 'owner_id');
    }

    /**
     * Participações do usuário em equipes de barbearias.
     */
    public function barbershopMemberships(): HasMany
    {
        return $this->hasMany(BarbershopMember::class);
    }

    /**
     * Convites enviados pelo usuário.
     */
    public function invitationsSent(): HasMany
    {
        return $this->hasMany(BarbershopMember::class, 'invited_by');
    }

    /**
     * Expedientes realizados pelo barbeiro.
     */
    public function barberShifts(): HasMany
    {
        return $this->hasMany(BarberShift::class, 'barber_id');
    }

    /**
     * Atendimentos solicitados pelo cliente.
     */
    public function queueEntries(): HasMany
    {
        return $this->hasMany(QueueEntry::class, 'client_id');
    }

    /**
     * Avaliações realizadas pelo cliente.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'client_id');
    }

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
