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
        Schema::table('metodos_pagos', function (Blueprint $table) {
            $table->json('cuentas_bancarias')->nullable();
        });

        Schema::table('ventas', function (Blueprint $table) {
            $table->string('banco_destino', 50)->nullable();
            $table->string('comprobante_pago')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropColumn(['banco_destino', 'comprobante_pago']);
        });

        Schema::table('metodos_pagos', function (Blueprint $table) {
            $table->dropColumn('cuentas_bancarias');
        });
    }
};
