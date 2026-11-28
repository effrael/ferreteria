<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Multitenant: cada negocio tiene sus propios datos.
 *
 * 1. Agrega negocio_id a las tablas del sistema.
 * 2. Los datos que ya existían pasan al negocio principal (Ferretería EJJ).
 * 3. Los campos únicos pasan a ser únicos POR negocio: dos negocios pueden
 *    tener la categoría "Herramientas" o la venta "V-00000001".
 */
return new class extends Migration {
    private const TABLAS = [
        'categorias', 'marcas', 'unidadmedidas', 'proveedor', 'productos',
        'ventas', 'cotizaciones', 'anulaciones_venta',
    ];

    // tabla => columna que era única en todo el sistema
    private const UNICOS = [
        'categorias' => 'nombre',
        'marcas' => 'nombre',
        'unidadmedidas' => 'nombre',
        'proveedor' => 'ruc',
        'ventas' => 'numero',
        'cotizaciones' => 'codigo',
        'users' => 'documento',
    ];

    public function up(): void
    {
        foreach (self::TABLAS as $tabla) {
            Schema::table($tabla, function (Blueprint $table) {
                $table->foreignId('negocio_id')->nullable()->after('id')
                    ->constrained('negocios')->cascadeOnDelete();
            });
        }

        $this->asignarDatosExistentes();

        foreach (self::UNICOS as $tabla => $columna) {
            Schema::table($tabla, function (Blueprint $table) use ($columna) {
                $table->dropUnique([$columna]);
                $table->unique(['negocio_id', $columna]);
            });
        }
    }

    public function down(): void
    {
        foreach (self::UNICOS as $tabla => $columna) {
            Schema::table($tabla, function (Blueprint $table) use ($columna) {
                $table->dropUnique(['negocio_id', $columna]);
                $table->unique([$columna]);
            });
        }

        foreach (self::TABLAS as $tabla) {
            Schema::table($tabla, function (Blueprint $table) {
                $table->dropConstrainedForeignId('negocio_id');
            });
        }
    }

    /**
     * Todo lo que ya estaba registrado pasa a Ferretería EJJ.
     * En una base vacía (migrate:fresh) no hace nada: los seeders asignan el negocio.
     */
    private function asignarDatosExistentes(): void
    {
        $hayDatos = collect(self::TABLAS)->contains(fn ($t) => DB::table($t)->exists())
            || DB::table('users')->where('role', '!=', 'superadmin')->whereNull('negocio_id')->exists();

        if (! $hayDatos) {
            return;
        }

        $negocioId = DB::table('negocios')->where('ruc', '20611223341')->value('id')
            ?? DB::table('negocios')->orderBy('id')->value('id')
            ?? DB::table('negocios')->insertGetId([
                'nombre' => 'Ferretería EJJ',
                'ruc' => '20611223341',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        foreach (self::TABLAS as $tabla) {
            DB::table($tabla)->whereNull('negocio_id')->update(['negocio_id' => $negocioId]);
        }

        // Personal y clientes sin negocio. El superadmin sigue sin negocio.
        DB::table('users')->where('role', '!=', 'superadmin')->whereNull('negocio_id')
            ->update(['negocio_id' => $negocioId]);
    }
};
