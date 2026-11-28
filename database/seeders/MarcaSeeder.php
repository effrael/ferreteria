<?php

namespace Database\Seeders;

use App\Models\Marca;
use Illuminate\Database\Seeder;

/**
 * Marcas que se venden comúnmente en ferreterías del Perú.
 * "Genérico" cubre productos a granel sin marca (arena, clavos por kilo...),
 * porque productos.marca_id es obligatorio.
 */
class MarcaSeeder extends Seeder
{
    public const MARCAS = [
        // Herramientas
        'Truper', 'Stanley', 'Bosch', 'DeWalt', 'Makita', 'Tramontina',
        // Construcción y fierros
        'Cementos Sol', 'Cemento Andino', 'Aceros Arequipa', 'Lark', 'Eternit', 'Gyplac',
        // Gasfitería y sanitarios
        'Pavco', 'Nicoll', 'Trebol', 'Vainsa', 'Oatey',
        // Electricidad
        'Indeco', 'Bticino', 'Philips', '3M',
        // Pinturas
        'CPP', 'Vencedor', 'American Colors', 'Tekno', 'Tumi',
        // Adhesivos, cerrajería y otros
        'Sika', 'Forte', 'MSA',
        'Genérico',
    ];

    public function run(): void
    {
        $negocioId = NegocioSeeder::principalId();

        foreach (self::MARCAS as $nombre) {
            Marca::firstOrCreate(['negocio_id' => $negocioId, 'nombre' => $nombre]);
        }
    }
}
