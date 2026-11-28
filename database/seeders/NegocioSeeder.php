<?php

namespace Database\Seeders;

use App\Models\Negocio;
use Illuminate\Database\Seeder;

/**
 * Negocios de ejemplo (datos ficticios) que gestiona el superadmin.
 * updateOrCreate por RUC: se puede ejecutar varias veces sin duplicar.
 */
class NegocioSeeder extends Seeder
{
    // Negocio al que pertenece el personal de la demo (ver UsuarioSeeder).
    public const RUC_PRINCIPAL = '20611223341';

    /**
     * Id del negocio principal (Ferretería EJJ). Lo crea si aún no existe,
     * así los demás seeders pueden ejecutarse solos con --class.
     */
    public static function principalId(): int
    {
        return Negocio::firstOrCreate(
            ['ruc' => self::RUC_PRINCIPAL],
            ['nombre' => 'Ferretería EJJ', 'estado' => true],
        )->id;
    }

    public function run(): void
    {
        // Una suscripción de cada estado para la demo: vigente, por vencer y vencida.
        $negocios = [
            [self::RUC_PRINCIPAL, 'Ferretería EJJ', 'Av. Próceres de la Independencia 2150, San Juan de Lurigancho, Lima', '01 458 9900', 'contacto@ferreteriaejj.test', true, 'anual', today()->subMonths(2)],
            ['20622334452', 'Ferretería El Constructor E.I.R.L.', 'Av. Túpac Amaru 3120, Comas, Lima', '987 112 233', 'ventas@elconstructor.test', true, 'mensual', today()->subDays(26)],
            ['20633445563', 'Materiales Huamán S.A.C.', 'Jr. Ayacucho 455, Huancayo, Junín', '064 223 344', null, false, 'mensual', today()->subMonths(3)],
        ];

        foreach ($negocios as [$ruc, $nombre, $direccion, $telefono, $email, $estado, $tipo, $inicio]) {
            Negocio::updateOrCreate(['ruc' => $ruc], [
                'nombre' => $nombre,
                'direccion' => $direccion,
                'telefono' => $telefono,
                'email' => $email,
                'estado' => $estado,
                'tipo_suscripcion' => $tipo,
                'suscripcion_inicio' => $inicio,
            ]);
        }
    }
}
