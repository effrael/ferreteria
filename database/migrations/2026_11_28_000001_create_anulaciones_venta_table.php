<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Proceso secundario: solicitud de anulación de una venta ya registrada.
     * El vendedor la solicita con un motivo y el administrador la aprueba o la rechaza.
     */
    public function up(): void
    {
        Schema::create('anulaciones_venta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas')->restrictOnDelete();
            $table->foreignId('solicitado_por')->constrained('users')->restrictOnDelete();
            $table->text('motivo');
            $table->enum('estado', ['pendiente', 'aprobada', 'rechazada'])->default('pendiente');
            $table->foreignId('atendido_por')->nullable()->constrained('users')->restrictOnDelete();
            $table->text('respuesta')->nullable();      // observación del administrador (obligatoria al rechazar)
            $table->timestamp('atendido_at')->nullable();
            $table->timestamps();

            $table->index(['estado', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anulaciones_venta');
    }
};
