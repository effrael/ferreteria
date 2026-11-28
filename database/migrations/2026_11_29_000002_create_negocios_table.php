<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Negocios (ferreterías) que usan el sistema. Los gestiona el superadmin.
 * Cada usuario del personal puede pertenecer a un negocio (users.negocio_id).
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('negocios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->char('ruc', 11)->nullable()->unique();
            $table->string('direccion')->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('email')->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('negocio_id')
                ->nullable()
                ->after('role')
                ->constrained('negocios')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('negocio_id');
        });

        Schema::dropIfExists('negocios');
    }
};
