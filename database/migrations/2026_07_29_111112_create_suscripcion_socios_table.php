<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta las migraciones creando la tabla 'suscripcion_socios'.
     * 
     * Registra las suscripciones o pases contratados por los socios finales (B2C) dentro de un gimnasio,
     * vinculando al socio con la membresía seleccionada y gestionando las fechas clave de vigencia.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('suscripcion_socios', function (Blueprint $table) {
            $table->id();                                                       // Clave primaria autoincremental
            $table->foreignId('socio_id')->constrained()->cascadeOnDelete();    // Clave foránea referenciando a 'socios.id'. Si el socio se elimina, se borran sus suscripciones
            $table->foreignId('membresia_id')->constrained('membresias');       // Clave foránea hacia la tabla 'membresias' para identificar el pase adquirido
            $table->string('estado')->default('pendiente_pago');                // Estado actual del pase (ej. 'pendiente_pago', 'activa', 'vencida', 'cancelada')
            $table->date('fecha_inicio')->nullable();                           // Fecha formal en que inicia el acceso o cobertura de la membresía
            $table->date('fecha_vencimiento')->nullable();                      // Fecha límite de validez/acceso a las instalaciones del gimnasio
            $table->timestamps();                                               // Columnas 'created_at' y 'updated_at'
        });
    }

    /**
     * Revierte las operaciones realizadas por la migración.
     * 
     * Elimina la tabla 'suscripcion_socios' de la base de datos si existe.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('suscripcion_socios');
    }
};