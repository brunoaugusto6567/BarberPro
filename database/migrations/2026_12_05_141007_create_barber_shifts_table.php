<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barber_shifts', function (Blueprint $table) {
            $table->id();

            // Barbearia onde o barbeiro está trabalhando
            $table->foreignId('barbershop_id')
                ->constrained('barbershops')
                ->cascadeOnDelete();

            // Barbeiro responsável pelo expediente
            $table->foreignId('barber_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Início e término do expediente
            $table->timestamp('started_at');
            $table->timestamp('ended_at')->nullable();

            // Situação do expediente
            $table->enum('status', [
                'active',
                'paused',
                'finished',
            ])->default('active');

            // Motivo da pausa, visível aos clientes
            $table->string('pause_reason', 255)->nullable();

            // Momento em que a pausa começou
            $table->timestamp('paused_at')->nullable();

            $table->timestamps();

            // Facilita consultas dos expedientes de cada barbeiro
            $table->index(['barber_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barber_shifts');
    }
};
