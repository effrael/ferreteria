<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * La tabla ventas se crea antes que metodos_pagos, por eso la llave
     * foránea se agrega en una migración aparte, posterior a ambas.
     */
    public function up(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            // nullable para no romper las ventas ya registradas sin método de pago.
            $table->foreignId('metodo_pago_id')
                ->nullable()
                ->after('cliente_id')
                ->constrained('metodos_pagos')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('metodo_pago_id');
        });
    }
};
