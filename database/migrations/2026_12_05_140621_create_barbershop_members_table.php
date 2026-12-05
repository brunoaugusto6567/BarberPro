<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barbershop_members', function (Blueprint $table) {
            $table->id();

            // Barbearia que está realizando o convite
            $table->foreignId('barbershop_id')
                ->constrained('barbershops')
                ->cascadeOnDelete();

            // Usuário barbeiro convidado
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Usuário proprietário que enviou o convite
            $table->foreignId('invited_by')
                ->constrained('users')
                ->restrictOnDelete();

            // Situação do convite
            $table->enum('status', [
                'pending',
                'accepted',
                'declined',
            ])->default('pending');

            // Data em que o convite foi respondido
            $table->timestamp('responded_at')->nullable();

            $table->timestamps();

            // Impede convites duplicados para a mesma barbearia
            $table->unique(['barbershop_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barbershop_members');
    }
};
