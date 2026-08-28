<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta las migraciones creando la tabla 'membresias'.
     * 
     * Define los planes de membresía o pases (ej. Mensual Pase Libre, Trimestral Musculación)
     * que cada gimnasio de forma independiente comercializa e imparte a sus socios.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('membresias', function (Blueprint $table) {
            $table->id();                                                       // Clave primaria autoincremental
            $table->foreignId('gimnasio_id')->constrained()->cascadeOnDelete(); // Clave foránea referenciando a 'gimnasios.id'. Asocia la membresía al gimnasio emisor
            $table->string('nombre');                                           // Nombre descriptivo de la membresía (ej. 'Pase Libre Mensual', 'Pase 10 Clases')
            $table->decimal('precio', 10, 2);                                   // Valor monetario asignado con precisión decimal
            $table->unsignedInteger('duracion_dias');                           // Período de validez del pase expresado en días (ej. 30, 90, 365)
            $table->json('beneficios')->nullable();                             // Detalle de servicios o áreas incluidas guardados en formato JSON (opcional)
            $table->boolean('activo')->default(true);                           // Flag para habilitar o deshabilitar la venta de esta membresía a los socios
            $table->timestamps();                                               // Columnas 'created_at' y 'updated_at'
        });
    }

    /**
     * Revierte las operaciones realizadas por la migración.
     * 
     * Elimina la tabla 'membresias' de la base de datos si existe.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('membresias');
    }
};