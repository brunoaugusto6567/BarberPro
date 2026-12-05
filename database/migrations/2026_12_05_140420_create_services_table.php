<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();

            // Barbearia responsável pelo serviço
            $table->foreignId('barbershop_id')
                ->constrained('barbershops')
                ->cascadeOnDelete();

            // Informações do serviço
            $table->string('name', 100);
            $table->text('description')->nullable();

            // Preço do serviço
            $table->decimal('price', 10, 2);

            // Foto ilustrativa (opcional)
            $table->string('photo')->nullable();

            // Permite desativar sem excluir o serviço
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
