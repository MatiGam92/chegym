<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta las migraciones construyendo la tabla 'roles'.
     * 
     * Crea la estructura de datos necesaria para gestionar el control de acceso
     * basado en roles (RBAC) en el sistema (ej. SuperAdmin, Admin_Gimnasio, Socio).
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();                       // Clave primaria autoincremental
            $table->string('nombre');           // Nombre visible del rol (ej. 'Administrador de Gimnasio')
            $table->string('slug')->unique();   // Identificador técnico único usado en código y Enums (ej. 'admin-gimnasio')
            $table->timestamps();               // Columnas 'created_at' y 'updated_at'
        });
    }

    /**
     * Revierte las operaciones realizadas por la migración.
     * 
     * Elimina la tabla 'roles' de la base de datos si existe.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};