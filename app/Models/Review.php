<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    /**
     * Campos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'queue_entry_id',
        'client_id',
        'rating',
        'comment',
    ];

    /**
     * Atendimento que recebeu a avaliação.
     */
    public function queueEntry(): BelongsTo
    {
        return $this->belongsTo(QueueEntry::class);
    }

    /**
     * Cliente que realizou a avaliação.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    /**
     * Conversão dos atributos.
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }
}
