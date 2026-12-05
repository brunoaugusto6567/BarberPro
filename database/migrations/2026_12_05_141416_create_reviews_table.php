<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // Atendimento que recebeu a avaliação
            $table->foreignId('queue_entry_id')
                ->constrained('queue_entries')
                ->cascadeOnDelete();

            // Cliente responsável pela avaliação
            $table->foreignId('client_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Nota de 1 a 5 estrelas
            $table->unsignedTinyInteger('rating');

            // Comentário opcional
            $table->text('comment')->nullable();

            $table->timestamps();

            // Cada atendimento pode receber apenas uma avaliação
            $table->unique('queue_entry_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
