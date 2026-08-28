<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta las migraciones creando la tabla 'pagos'.
     * 
     * Registra las transacciones económicas realizadas por los socios (B2C) para abonar
     * sus suscripciones, guardando el estado de la operación, montos y referencias de la pasarela.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();                                                                                   // Clave primaria autoincremental
            $table->foreignId('suscripcion_socio_id')->constrained('suscripcion_socios')->cascadeOnDelete(); // Clave foránea referenciando a 'suscripcion_socios.id'. Si la suscripción se elimina, borra sus registros de pago
            $table->decimal('monto', 10, 2);                                                                // Monto total cobrado o a cobrar con precisión decimal
            $table->string('estado')->default('pendiente');                                                 // Estado de la transacción (ej. 'pendiente', 'completado', 'fallido', 'reembolsado')
            $table->string('proveedor')->nullable();                                                       // Nombre de la pasarela o método utilizado (ej. 'mercadopago', 'efectivo', 'transferencia')
            $table->string('referencia_pago')->nullable();                                                 // Identificador único o número de comprobante devuelto por la pasarela de pago
            $table->timestamp('fecha_pago')->nullable();                                                   // Fecha y hora exacta en la que se procesó/acreditó el pago
            $table->timestamps();                                                                           // Columnas 'created_at' y 'updated_at'
        });
    }

    /**
     * Revierte las operaciones realizadas por la migración.
     * 
     * Elimina la tabla 'pagos' de la base de datos si existe.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};