<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reparaciones', function (Blueprint $table) {
            $table->id();

            // Relación con usuarios
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            $table->string('telefono');
            $table->string('nombre');
            $table->string('tipo_equipo');

            $table->foreignId('marca_id')->constrained('marcas')->cascadeOnDelete();

            $table->string('modelo')->nullable();
            $table->text('observaciones')->nullable();
            $table->string('pieza_necesaria')->nullable();
            $table->decimal('costo_piezas', 10, 2)->default(0);
            $table->decimal('mano_obra', 10, 2)->default(0);
            $table->decimal('anticipo', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->decimal('restante', 10, 2)->default(0); // 🔥 Nuevo campo agregado
            $table->dateTime('fecha_registro');
            $table->dateTime('fecha_retiro')->nullable();
            $table->string('estado')->default('pendiente');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reparaciones');
    }
};

