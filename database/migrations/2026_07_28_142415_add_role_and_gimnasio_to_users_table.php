<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta las migraciones modificando la tabla 'users'.
     * 
     * Incorpora la relación con el rol asignado al usuario y la relación opcional con el gimnasio
     * al que pertenece dentro de la arquitectura multi-inquilino (multi-tenant).
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Clave foránea obligatoria hacia la tabla 'roles' con restricción de eliminación para evitar usuarios sin rol
            $table->foreignId('role_id')
                ->after('id')
                ->constrained('roles')
                ->restrictOnDelete();

            // Clave foránea opcional hacia la tabla 'gimnasios' (null para SuperAdmin o Socios sin sede fijada)
            // Si el gimnasio es eliminado, asigna automáticamente NULL al campo para evitar inconsistencias
            $table->foreignId('gimnasio_id')
                ->nullable()
                ->after('role_id')
                ->constrained('gimnasios')
                ->nullOnDelete();
        });
    }

    /**
     * Revierte las operaciones realizadas por la migración.
     * 
     * Elimina las restricciones de clave foránea y las columnas 'gimnasio_id' y 'role_id' de la tabla 'users'.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('gimnasio_id');
            $table->dropConstrainedForeignId('role_id');
        });
    }
};