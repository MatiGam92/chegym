<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta las migraciones construyendo las tablas necesarias para la gestión de colas de trabajo (Queues).
     * 
     * Crea tres tablas para el procesamiento asíncrono en segundo plano:
     * 1. 'jobs': Almacena los trabajos pendientes, reservados y en ejecución de las colas.
     * 2. 'job_batches': Administra grupos/lotes de trabajos ejecutados en paralelo (Bus::batch).
     * 3. 'failed_jobs': Registra las excepciones y datos de los trabajos que fallaron definitivamente.
     *
     * @return void
     */
    public function up(): void
    {
        // Creación de la tabla principal de colas de trabajo
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();                                        // Clave primaria autoincremental
            $table->string('queue')->index();                  // Nombre de la cola (ej. 'default', 'emails') indexado para lecturas rápidas
            $table->longText('payload');                         // Datos del trabajo y clase serializada en formato JSON
            $table->unsignedSmallInteger('attempts');            // Contador de intentos de ejecución realizados
            $table->unsignedInteger('reserved_at')->nullable();  // Timestamp UNIX de cuándo un worker reservó el trabajo para procesarlo
            $table->unsignedInteger('available_at');             // Timestamp UNIX a partir del cual el trabajo está listo para ejecutarse
            $table->unsignedInteger('created_at');               // Timestamp UNIX del momento en que se encoló el trabajo
        });

        // Creación de la tabla para el procesamiento de trabajos en lotes (Job Batching)
        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary();                     // UUID o identificador único del lote de trabajos
            $table->string('name');                              // Nombre descriptivo asignado al lote
            $table->integer('total_jobs');                      // Cantidad total de trabajos incluidos en el lote
            $table->integer('pending_jobs');                    // Cantidad de trabajos pendientes por ejecutar en el lote
            $table->integer('failed_jobs');                     // Cantidad de trabajos que han fallado dentro del lote
            $table->longText('failed_job_ids');                 // IDs de los trabajos fallidos guardados en JSON
            $table->mediumText('options')->nullable();           // Opciones y callbacks de configuración del lote (then, catch, finally)
            $table->integer('cancelled_at')->nullable();         // Timestamp UNIX del momento en que se canceló el lote (si aplica)
            $table->integer('created_at');                      // Timestamp UNIX de creación del lote
            $table->integer('finished_at')->nullable();        // Timestamp UNIX de finalización de la ejecución del lote
        });

        // Creación de la tabla para el registro de trabajos fallidos
        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();                                        // Clave primaria autoincremental
            $table->string('uuid')->unique();                    // Identificador único (UUID) asignado al trabajo fallido
            $table->string('connection');                        // Nombre de la conexión de cola utilizada (ej. 'database', 'redis')
            $table->string('queue');                             // Nombre de la cola donde ocurrió el fallo
            $table->longText('payload');                         // Datos serializados del trabajo que falló
            $table->longText('exception');                       // Stack trace completo y mensaje de la excepción/error
            $table->timestamp('failed_at')->useCurrent();        // Timestamp de la fecha y hora exacta en que falló el trabajo

            // Índice compuesto para acelerar búsquedas y filtros en tableros de control o comandos Artisan
            $table->index(['connection', 'queue', 'failed_at']);
        });
    }

    /**
     * Revierte las operaciones realizadas por la migración.
     * 
     * Elimina las tablas 'jobs', 'job_batches' y 'failed_jobs' de la base de datos si existen.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('failed_jobs');
    }
};