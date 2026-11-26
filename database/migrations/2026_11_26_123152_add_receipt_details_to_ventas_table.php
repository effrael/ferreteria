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
        Schema::table('ventas', function (Blueprint $table) {
            $table->string('tipo_comprobante', 20)->default('nota_venta');
            $table->string('cliente_documento', 11)->nullable();
            $table->string('cliente_nombre', 150)->nullable();
            $table->string('cliente_direccion', 255)->nullable();
            $table->string('titular_pago', 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropColumn([
                'tipo_comprobante',
                'cliente_documento',
                'cliente_nombre',
                'cliente_direccion',
                'titular_pago',
            ]);
        });
    }
};
