<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * El formulario de productos valida como opcionales ("nullable") el código, la marca,
 * la unidad y el precio de compra, pero las columnas se crearon NOT NULL:
 * dejarlos vacíos producía un error 500 al guardar. Se alinea la tabla con la validación.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->string('codigo', 100)->nullable()->change();
            $table->unsignedBigInteger('marca_id')->nullable()->change();
            $table->unsignedBigInteger('unidad_id')->nullable()->change();
            $table->decimal('preciocompra', 8, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->string('codigo', 100)->nullable(false)->change();
            $table->unsignedBigInteger('marca_id')->nullable(false)->change();
            $table->unsignedBigInteger('unidad_id')->nullable(false)->change();
            $table->decimal('preciocompra', 8, 2)->nullable(false)->change();
        });
    }
};
