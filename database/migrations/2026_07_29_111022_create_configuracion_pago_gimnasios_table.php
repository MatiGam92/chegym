<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta las migraciones creando la tabla 'configuracion_pago_gimnasios'.
     * 
     * Guarda los parámetros de integración de las pasarelas de pago propias de cada gimnasio
     * (relación 1 a 1 mediante el índice único en `gimnasio_id`), lo cual permite a cada sede
     * cobrar de forma independiente a sus propios socios.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('configuracion_pago_gimnasios', function (Blueprint $table) {
            $table->id();                                                                   // Clave primaria autoincremental
            $table->foreignId('gimnasio_id')->unique()->constrained()->cascadeOnDelete();   // Clave foránea 1 a 1 referenciando a 'gimnasios.id'. Si el gimnasio se elimina, borra su configuración
            $table->string('proveedor')->nullable();                                         // Identificador del proveedor de cobro (ej. 'mercadopago', 'stripe')
            $table->text('credenciales')->nullable();                                        // Parámetros/Keys de integración cifradas en JSON o string (Access Token, Public Key, etc.)
            $table->boolean('activo')->default(false);                                       // Habilita o deshabilita la pasarela para cobros automatizados a sus socios
            $table->timestamps();                                                           // Columnas 'created_at' y 'updated_at'
        });
    }

    /**
     * Revierte las operaciones realizadas por la migración.
     * 
     * Elimina la tabla 'configuracion_pago_gimnasios' de la base de datos si existe.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('configuracion_pago_gimnasios');
    }
};