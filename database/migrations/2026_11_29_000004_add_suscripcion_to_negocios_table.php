<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Suscripción de cada negocio: mensual o anual, con fecha de inicio y de fin.
 * La fecha de fin se calcula a partir del tipo y del inicio (ver Negocio::calcularFin).
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('negocios', function (Blueprint $table) {
            $table->enum('tipo_suscripcion', ['mensual', 'anual'])->default('mensual')->after('estado');
            $table->date('suscripcion_inicio')->nullable()->after('tipo_suscripcion');
            $table->date('suscripcion_fin')->nullable()->after('suscripcion_inicio');
        });

        // Negocios ya registrados: suscripción mensual desde el día en que se crearon.
        foreach (DB::table('negocios')->get(['id', 'created_at']) as $negocio) {
            $inicio = Carbon::parse($negocio->created_at ?? now())->startOfDay();

            DB::table('negocios')->where('id', $negocio->id)->update([
                'suscripcion_inicio' => $inicio->toDateString(),
                'suscripcion_fin' => $inicio->copy()->addMonthNoOverflow()->subDay()->toDateString(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('negocios', function (Blueprint $table) {
            $table->dropColumn(['tipo_suscripcion', 'suscripcion_inicio', 'suscripcion_fin']);
        });
    }
};
