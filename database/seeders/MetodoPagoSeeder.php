<?php

namespace Database\Seeders;

use App\Models\MetodosPago;
use Illuminate\Database\Seeder;

class MetodoPagoSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Efectivo', 'Yape', 'Plin', 'Transferencia bancaria'] as $nombre) {
            MetodosPago::firstOrCreate(['nombre' => $nombre], ['estado' => true]);
        }
    }
}
