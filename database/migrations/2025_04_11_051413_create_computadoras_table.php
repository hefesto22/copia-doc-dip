<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('computadoras', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');

            // Relaciones
            $table->foreignId('categoria_id')->nullable()->constrained('categorias')->nullOnDelete();
            $table->foreignId('marca_id')->nullable()->constrained('marcas')->nullOnDelete();

            // Campo modelo como texto
            $table->string('modelo');

            // ❌ Relaciones eliminadas
            // $table->foreignId('procesador_id')->nullable()->constrained('procesadores_com')->nullOnDelete();
            // $table->foreignId('disco_id')->nullable()->constrained('discos_com')->nullOnDelete();
            // $table->foreignId('ram_id')->nullable()->constrained('ram_com')->nullOnDelete();

            // En lugar de relaciones, podés dejar estos campos como texto si aún querés guardar info
            $table->string('procesador')->nullable();
            $table->string('disco')->nullable();
            $table->string('ram')->nullable();

            $table->decimal('precio', 10, 2);
            $table->decimal('costo', 10, 2);
            $table->decimal('isv', 10, 2)->nullable(); // Impuesto si aplica
            $table->integer('cantidad')->default(0);
            $table->enum('estado', ['activa', 'inactiva'])->default('activa');

            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('computadoras');
    }
};
