<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();

            // Relaciones
            $table->foreignId('categoria_id')->constrained()->cascadeOnDelete();
            $table->foreignId('marca_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Datos del producto
            $table->string('nombre');
            $table->decimal('precio', 10, 2);
            $table->decimal('costo', 10, 2);
            $table->decimal('isv', 5, 2)->default(0.00);
            $table->integer('stock')->default(0);

            // Estado
            $table->string('estado')->default('activo');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
