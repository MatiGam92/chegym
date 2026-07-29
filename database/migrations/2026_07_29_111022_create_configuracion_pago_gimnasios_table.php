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
        Schema::create('configuracion_pago_gimnasios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gimnasio_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('proveedor')->nullable();
            $table->text('credenciales')->nullable();
            $table->boolean('activo')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuracion_pago_gimnasios');
    }
};
