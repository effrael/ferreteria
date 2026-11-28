<?php

namespace Database\Seeders;

use App\Models\MetodosPago;
use Illuminate\Database\Seeder;

class MetodoPagoSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Efectivo',
            'Yape',
            'Plin',
            'Transferencia bancaria',
        ] as $nombre) {
            MetodosPago::updateOrCreate(
                ['nombre' => $nombre],
                match ($nombre) {
                    'Yape', 'Plin' => [
                        'tipo' => 'billetera',
                        'numero_cuenta' => '987654321',
                        'estado' => true,
                    ],
                    'Transferencia bancaria' => [
                        'tipo' => 'transferencia',
                        'cuentas_bancarias' => [
                            'BCP' => [
                                'tipo_cuenta' => 'corriente',
                                'numero' => '193-000123456',
                                'cci' => '00219300012345678901',
                                'titular' => 'Ferretería EJJ.',
                            ],
                            'Interbank' => [
                                'tipo_cuenta' => 'ahorros',
                                'numero' => '200-3001234567',
                                'cci' => '00320030012345678901',
                                'titular' => 'Ferretería EJJ.',
                            ],
                            'BBVA' => [
                                'tipo_cuenta' => 'corriente',
                                'numero' => '0011-0123456789',
                                'cci' => '01100110123456789012',
                                'titular' => 'Ferretería EJJ.',
                            ],
                        ],
                        'estado' => true,
                    ],
                    'Efectivo' => [
                        'tipo' => 'efectivo',
                        'estado' => true,
                    ],
                },
            );
        }
    }
}
