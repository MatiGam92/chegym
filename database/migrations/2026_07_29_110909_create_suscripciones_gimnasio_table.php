<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('suscripciones_gimnasio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gimnasio_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_chegym_id')->constrained('planes_chegym');
            $table->string('estado')->default('pendiente_pago');
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_vencimiento')->nullable();
            $table->string('proveedor_pago')->nullable();
            $table->string('referencia_pago')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suscripciones_gimnasio');
    }
};
