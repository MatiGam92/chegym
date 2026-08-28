<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta las migraciones creando la tabla 'planes_chegym'.
     * 
     * Define la estructura para almacenar la oferta comercial de planes de suscripción
     * SaaS que la plataforma Chegym ofrece a los administradores de los gimnasios.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('planes_chegym', function (Blueprint $table) {
            $table->id();                                    // Clave primaria autoincremental
            $table->string('nombre');                        // Nombre comercial del plan (ej. 'Plan Pro', 'Plan Básico')
            $table->string('slug')->unique();                // Identificador único para URLs y referencias internas
            $table->decimal('precio', 10, 2);                // Monto o costo del plan con precisión decimal (hasta 10 dígitos y 2 decimales)
            $table->unsignedInteger('duracion_dias');        // Período de validez del plan expresado en días (ej. 30, 365)
            $table->json('beneficios')->nullable();          // Lista de características/funcionalidades incluidas guardadas en formato JSON
            $table->boolean('activo')->default(true);        // Flag booleano para habilitar o deshabilitar la contratación del plan
            $table->timestamps();                            // Columnas 'created_at' y 'updated_at'
        });
    }

    /**
     * Revierte las operaciones realizadas por la migración.
     * 
     * Elimina la tabla 'planes_chegym' de la base de datos si existe.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('planes_chegym');
    }
};