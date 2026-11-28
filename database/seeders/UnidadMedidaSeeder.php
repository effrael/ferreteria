<?php

namespace Database\Seeders;

use App\Models\UnidadMedida;
use Illuminate\Database\Seeder;

/**
 * Unidades de venta usadas en ferreterías del Perú.
 * Las 10 primeras son las mismas del "catálogo estándar" de UnidadMedidaController,
 * así ese botón no crea duplicados.
 */
class UnidadMedidaSeeder extends Seeder
{
    public const UNIDADES = [
        'Unidad', 'Metro', 'Kilogramo', 'Caja', 'Rollo', 'Saco', 'Galón', 'Plancha', 'Litro', 'Par',
        // Propias del rubro de construcción
        'Bolsa',        // cemento de 42.5 kg
        'Varilla',      // fierro corrugado de 9 m
        'Metro cúbico', // arena, piedra
        'Millar',       // ladrillos
        'Juego',        // juego de llaves, destornilladores
    ];

    public function run(): void
    {
        $negocioId = NegocioSeeder::principalId();

        foreach (self::UNIDADES as $nombre) {
            UnidadMedida::firstOrCreate(['negocio_id' => $negocioId, 'nombre' => $nombre]);
        }
    }
}
