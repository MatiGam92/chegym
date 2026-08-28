<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta las migraciones construyendo la estructura para el sistema de caché en base de datos.
     * 
     * Crea dos tablas esenciales cuando se utiliza el driver de caché 'database':
     * 1. 'cache': Almacena pares clave-valor de datos guardados temporalmente en el caché.
     * 2. 'cache_locks': Gestiona bloqueos atómicos (Atomic Locks) para prevenir condiciones de carrera (Race Conditions) en ejecuciones concurrentes.
     *
     * @return void
     */
    public function up(): void
    {
        // Creación de la tabla principal para el almacenamiento de caché
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();            // Clave única identificadora del elemento guardado en caché
            $table->mediumText('value');                 // Contenido serializado del dato almacenado
            $table->bigInteger('expiration')->index();   // Timestamp UNIX con la fecha/hora de expiración (indexado para rápida limpieza)
        });

        // Creación de la tabla para el control de bloqueos atómicos (Atomic Locks)
        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();            // Clave única identificadora del recurso bloqueado
            $table->string('owner');                     // Identificador del proceso u operación que posee el bloqueo
            $table->bigInteger('expiration')->index();   // Timestamp UNIX de expiración del bloqueo para evitar bloqueos infinitos
        });
    }

    /**
     * Revierte las operaciones realizadas por la migración.
     * 
     * Elimina las tablas 'cache' y 'cache_locks' de la base de datos si existen.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};