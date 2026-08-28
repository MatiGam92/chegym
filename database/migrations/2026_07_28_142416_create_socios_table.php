<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta las migraciones creando la tabla 'socios'.
     * 
     * Define la estructura para almacenar los perfiles detallados e información personal de los socios del gimnasio,
     * vinculándolos directamente con su cuenta de usuario (`users`) mediante borrado en cascada.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('socios', function (Blueprint $table) {
            $table->id();                                                   // Clave primaria autoincremental
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Clave foránea referenciando a 'users.id'. Si el usuario se elimina, elimina el perfil de socio asociado
            $table->string('foto')->nullable();                             // Ruta o URI de la fotografía de perfil del socio (opcional)
            $table->string('documento')->unique();                         // Documento de identidad (DNI/Pasaporte), único a nivel global de base de datos
            $table->date('fecha_nacimiento')->nullable();                   // Fecha de nacimiento del socio para cálculo de edad o estadísticas (opcional)
            $table->string('telefono')->nullable();                         // Número telefónico de contacto directo (opcional)
            $table->string('direccion')->nullable();                        // Dirección domiciliaria del socio (opcional)
            $table->string('estado')->default('activo');                    // Estado operativo del socio dentro de la plataforma (ej. 'activo', 'inactivo')
            $table->date('fecha_alta')->useCurrent();                       // Fecha de registro inicial en el gimnasio (por defecto la fecha actual)
            $table->timestamps();                                           // Columnas 'created_at' y 'updated_at'
        });
    }

    /**
     * Revierte las operaciones realizadas por la migración.
     * 
     * Elimina la tabla 'socios' de la base de datos si existe.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('socios');
    }
};