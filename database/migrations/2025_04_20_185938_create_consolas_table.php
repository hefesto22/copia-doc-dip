<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('consolas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias')->cascadeOnDelete();
            $table->foreignId('marca_id')->constrained('marcas')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nombre');
            $table->unsignedInteger('cantidad_mandos')->default(0);
            $table->unsignedInteger('stock')->default(0); // Nuevo campo para stock disponible
            $table->decimal('precio', 10, 2)->default(0); // Precio de venta
            $table->decimal('costo', 10, 2)->default(0);  // Costo de adquisición
            $table->decimal('isv', 5, 2)->default(15);     // Porcentaje de ISV
            $table->string('estado')->default('activo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consolas');
    }
};
