<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barbershops', function (Blueprint $table) {
            $table->id();

            // Barbeiro proprietário da barbearia
            $table->foreignId('owner_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Informações da barbearia
            $table->string('name');
            $table->string('state', 100);
            $table->string('city', 100);
            $table->string('neighborhood', 100);
            $table->string('street', 150);
            $table->string('reference_point', 150)->nullable();

            // Foto da fachada
            $table->string('photo')->nullable();

            // Horário geral de funcionamento
            $table->time('opening_time');
            $table->time('closing_time');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barbershops');
    }
};
