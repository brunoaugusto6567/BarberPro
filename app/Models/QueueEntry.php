<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class QueueEntry extends Model
{
    /**
     * Campos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'barber_shift_id',
        'client_id',
        'service_id',
        'position',
        'status',
        'joined_at',
        'turn_started_at',
        'service_started_at',
        'completed_at',
        'skip_count',
    ];

    /**
     * Expediente ao qual o atendimento pertence.
     */
    public function barberShift(): BelongsTo
    {
        return $this->belongsTo(BarberShift::class);
    }

    /**
     * Cliente que entrou na fila.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    /**
     * Serviço escolhido pelo cliente.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Avaliação deste atendimento.
     */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    /**
     * Conversão dos atributos.
     */
    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'skip_count' => 'integer',
            'joined_at' => 'datetime',
            'turn_started_at' => 'datetime',
            'service_started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }
}
