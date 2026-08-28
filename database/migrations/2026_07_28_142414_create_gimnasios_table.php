<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta las migraciones creando la tabla 'gimnasios'.
     * 
     * Define la estructura para almacenar la información de los gimnasios o sedes registradas en la plataforma,
     * incluyendo datos de contacto, perfil público y estado operativo comercial.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('gimnasios', function (Blueprint $table) {
            $table->id();                                         // Clave primaria autoincremental
            $table->string('nombre');                             // Nombre comercial del gimnasio
            $table->string('slug')->unique();                     // URL amigable e identificador único del gimnasio
            $table->text('descripcion')->nullable();              // Descripción detallada del establecimiento o servicios (opcional)
            $table->string('logo')->nullable();                   // Ruta/URI de la imagen del logotipo del gimnasio (opcional)
            $table->string('direccion')->nullable();              // Dirección física o ubicación del gimnasio (opcional)
            $table->string('telefono')->nullable();               // Número de teléfono de contacto (opcional)
            $table->string('email_contacto')->nullable();         // Correo electrónico de contacto/atención (opcional)
            $table->json('redes_sociales')->nullable();           // Campo JSON para enlaces a redes sociales (Facebook, Instagram, etc.) (opcional)
            $table->string('estado')->default('pendiente_pago');  // Estado inicial comercial del gimnasio (ej. 'pendiente_pago', 'aprobado')
            $table->timestamps();                                 // Columnas 'created_at' y 'updated_at'
        });
    }

    /**
     * Revierte las operaciones realizadas por la migración.
     * 
     * Elimina la tabla 'gimnasios' de la base de datos si existe.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('gimnasios');
    }
};