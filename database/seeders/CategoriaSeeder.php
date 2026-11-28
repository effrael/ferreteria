<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

/**
 * Categorías típicas de una ferretería en el Perú.
 * firstOrCreate: se puede ejecutar varias veces sin duplicar.
 */
class CategoriaSeeder extends Seeder
{
    public const CATEGORIAS = [
        'Herramientas Eléctricas',
        'Herramientas Manuales',
        'Gasfitería y Tuberías',
        'Sanitarios y Grifería',
        'Electricidad e Iluminación',
        'Pinturas y Acabados',
        'Construcción y Albañilería',
        'Fierros y Aceros',
        'Clavos, Tornillos y Fijaciones',
        'Adhesivos y Selladores',
        'Cerrajería y Seguridad',
        'Seguridad Industrial (EPP)',
        'Jardinería',
    ];

    public function run(): void
    {
        $negocioId = NegocioSeeder::principalId();

        foreach (self::CATEGORIAS as $nombre) {
            Categoria::firstOrCreate(['negocio_id' => $negocioId, 'nombre' => $nombre]);
        }
    }
}
