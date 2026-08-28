<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta las migraciones construyendo la estructura inicial de tablas en la base de datos.
     * 
     * Crea tres tablas fundamentales para la autenticación y gestión de sesiones:
     * 1. 'users': Almacena las credenciales e información base de los usuarios.
     * 2. 'password_reset_tokens': Guarda los tokens temporales para la recuperación de contraseña.
     * 3. 'sessions': Almacena la información de las sesiones activas de los usuarios en la plataforma.
     *
     * @return void
     */
    public function up(): void
    {
        // Creación de la tabla de usuarios del sistema
        Schema::create('users', function (Blueprint $table) {
            $table->id();                                     // Clave primaria autoincremental (BIGINT)
            $table->string('name');                           // Nombre completo o de usuario
            $table->string('email')->unique();               // Correo electrónico (único en el sistema)
            $table->timestamp('email_verified_at')->nullable(); // Fecha/hora de verificación del correo (opcional)
            $table->string('password');                        // Contraseña hasheada del usuario
            $table->rememberToken();                          // Token para la funcionalidad de "Recordarme" (remember_me)
            $table->timestamps();                             // Columnas 'created_at' y 'updated_at'
        });

        // Creación de la tabla para tokens de reestablecimiento de contraseña
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();               // Correo del usuario actuando como clave primaria
            $table->string('token');                          // Token cifrado/único generado para el reseteo
            $table->timestamp('created_at')->nullable();      // Fecha y hora en la que se solicitó el token
        });

        // Creación de la tabla para el manejo de sesiones en base de datos
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();                  // ID único de la sesión (cadena alfanumérica)
            $table->foreignId('user_id')->nullable()->index(); // ID del usuario autenticado (opcional para invitados) con índice
            $table->string('ip_address', 45)->nullable();     // Dirección IP del cliente (soporta IPv4 e IPv6)
            $table->text('user_agent')->nullable();           // Información del navegador y dispositivo del usuario
            $table->longText('payload');                      // Datos serializados de la sesión
            $table->integer('last_activity')->index();        // Timestamp de la última actividad realizada con índice
        });
    }

    /**
     * Revierte las operaciones realizadas por la migración.
     * 
     * Elimina las tablas 'users', 'password_reset_tokens' y 'sessions' de la base de datos si existen.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};