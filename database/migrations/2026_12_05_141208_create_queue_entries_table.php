<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queue_entries', function (Blueprint $table) {
            $table->id();

            // Expediente ao qual a fila pertence
            $table->foreignId('barber_shift_id')
                ->constrained('barber_shifts')
                ->cascadeOnDelete();

            // Cliente que entrou na fila
            $table->foreignId('client_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Serviço escolhido pelo cliente
            $table->foreignId('service_id')
                ->nullable()
                ->constrained('services')
                ->nullOnDelete();

            // Posição atual na fila
            $table->unsignedInteger('position');

            // Situação do atendimento
            $table->enum('status', [
                'waiting',
                'in_service',
                'completed',
                'skipped',
                'cancelled',
            ])->default('waiting');

            // Horários importantes
            $table->timestamp('joined_at');
            $table->timestamp('turn_started_at')->nullable();
            $table->timestamp('service_started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            // Quantas vezes o cliente foi passado
            $table->unsignedInteger('skip_count')->default(0);

            $table->timestamps();

            // Índices para consultar e organizar a fila
            $table->index(['barber_shift_id', 'status', 'position']);
            $table->index(['client_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queue_entries');
    }
};
