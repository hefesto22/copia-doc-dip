<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabla de créditos
        Schema::create('creditos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // Quién registró
            $table->string('nombre');
            $table->enum('periodicidad_pago', ['semanal', 'quincenal', 'mensual'])->default('mensual');
            $table->date('fecha_pago');
            $table->decimal('tasa_interes', 5, 2)->default(0);
        
            $table->string('cedula')->nullable(); // Número de cédula
            $table->decimal('monto', 12, 2);      // Monto inicial
            $table->integer('meses');             // Plazo en meses
        
            $table->decimal('saldo_actual', 12, 2)->nullable();      // Cuánto falta por pagar
            $table->decimal('antes_de_abono', 12, 2)->nullable();    // Saldo antes de aplicar abonos
            $table->decimal('cuota', 12, 2)->nullable();             // Monto de la cuota mensual
            $table->decimal('cuota_original', 12, 2)->nullable();    // ✅ Cuota mensual original (sin recalculos)
        
            $table->timestamp('fecha_ultimo_pago')->nullable();      // Última fecha de pago
        
            $table->enum('estado', ['pagando', 'pagado'])->default('pagando');
            $table->string('garantia')->nullable();                  // Descripción de garantía
        
            $table->timestamp('fecha_registro')->useCurrent();
            $table->timestamps();
        
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
        
        

        // Tabla de imágenes relacionadas a créditos
        Schema::create('credito_imagenes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('credito_id'); // A qué crédito pertenece

            $table->string('ruta_cedula')->nullable();   // Imagen de cédula
            $table->string('ruta_contrato')->nullable(); // Imagen de contrato
            $table->string('ruta_garantia')->nullable(); // Imagen de garantía

            $table->timestamps();

            $table->foreign('credito_id')->references('id')->on('creditos')->onDelete('cascade');
        });

        // Tabla de pagos de cuotas
        Schema::create('pagos_cuotas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('credito_id');      // A qué crédito corresponde este pago
            $table->unsignedBigInteger('user_id');         // Quién registró el pago
            $table->decimal('monto_pagado', 12, 2);        // Cuánto se pagó en este abono
            $table->date('fecha_pago');                    // Fecha en que se realizó el pago
            $table->boolean('es_cuota_normal')->default(true); // ✅ Indica si es una cuota normal o un abono
            $table->timestamps();
        
            $table->foreign('credito_id')->references('id')->on('creditos')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
        
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos_cuotas');
        Schema::dropIfExists('credito_imagenes');
        Schema::dropIfExists('creditos');
    }
};
