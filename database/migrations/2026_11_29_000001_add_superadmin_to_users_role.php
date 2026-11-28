<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Agrega el rol "superadmin" a la columna users.role (enum).
 * El superadmin administra los negocios registrados en el sistema.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['superadmin', 'administrador', 'vendedor', 'almacenero', 'cliente'])
                ->default('cliente')
                ->change();
        });
    }

    public function down(): void
    {
        // Antes de quitar el valor del enum, los superadmin pasan a administrador.
        DB::table('users')->where('role', 'superadmin')->update(['role' => 'administrador']);

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['administrador', 'vendedor', 'almacenero', 'cliente'])
                ->default('cliente')
                ->change();
        });
    }
};
