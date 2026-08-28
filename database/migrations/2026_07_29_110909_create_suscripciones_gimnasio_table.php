<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta las migraciones creando la tabla 'suscripciones_gimnasio'.
     * 
     * Registra el historial y estado actual de las suscripciones B2B contratadas por los gimnasios
     * para el uso de la plataforma Chegym, vinculándolos con sus respectivos planes B2B y pasarelas de pago.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('suscripciones_gimnasio', function (Blueprint $table) {
            $table->id();                                                           // Clave primaria autoincremental
            $table->foreignId('gimnasio_id')->constrained()->cascadeOnDelete();     // Clave foránea referenciando a 'gimnasios.id'. Si se elimina el gimnasio, elimina sus suscripciones
            $table->foreignId('plan_chegym_id')->constrained('planes_chegym');     // Clave foránea hacia la tabla 'planes_chegym' para identificar el plan contratado
            $table->string('estado')->default('pendiente_pago');                    // Estado de la suscripción (ej. 'pendiente_pago', 'activa', 'vencida', 'cancelada')
            $table->date('fecha_inicio')->nullable();                               // Fecha formal de inicio del período abonado (opcional hasta confirmar pago)
            $table->date('fecha_vencimiento')->nullable();                          // Fecha límite de vigencia de la suscripción (opcional hasta confirmar pago)
            $table->string('proveedor_pago')->nullable();                           // Pasarela o proveedor utilizado para la transacción (ej. 'mercadopago', 'stripe')
            $table->string('referencia_pago')->nullable();                          // ID de transacción o referencia externa generada por el proveedor de pago
            $table->timestamps();                                                   // Columnas 'created_at' y 'updated_at'
        });
    }

    /**
     * Revierte las operaciones realizadas por la migración.
     * 
     * Elimina la tabla 'suscripciones_gimnasio' de la base de datos si existe.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('suscripciones_gimnasio');
    }
};