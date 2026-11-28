<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\UnidadMedida;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Inventario de ejemplo de una ferretería peruana (precios referenciales en soles).
 * updateOrCreate por código: se puede ejecutar varias veces sin duplicar.
 * Requiere CategoriaSeeder, MarcaSeeder y UnidadMedidaSeeder.
 */
class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $negocioId = NegocioSeeder::principalId();

        $categorias = Categoria::where('negocio_id', $negocioId)->pluck('id', 'nombre');
        $marcas = Marca::where('negocio_id', $negocioId)->pluck('id', 'nombre');
        $unidades = UnidadMedida::where('negocio_id', $negocioId)->pluck('id', 'nombre');

        foreach ($this->productos() as [$codigo, $nombre, $categoria, $marca, $unidad, $compra, $venta, $stock, $descripcion]) {
            Producto::updateOrCreate(['negocio_id' => $negocioId, 'codigo' => $codigo], [
                'nombre' => $nombre,
                'categoria_id' => $categorias[$categoria] ?? throw new RuntimeException("Falta la categoría «{$categoria}»."),
                'marca_id' => $marcas[$marca] ?? throw new RuntimeException("Falta la marca «{$marca}»."),
                'unidad_id' => $unidades[$unidad] ?? throw new RuntimeException("Falta la unidad «{$unidad}»."),
                'preciocompra' => $compra,
                'precioventa' => $venta,
                'stock' => $stock,
                'descripcion' => $descripcion,
                'estado' => true,
            ]);
        }
    }

    /**
     * [código, nombre, categoría, marca, unidad, precio compra, precio venta, stock, descripción]
     */
    private function productos(): array
    {
        return [
            // Construcción y Albañilería
            ['CON-001', 'Cemento Sol Tipo I 42.5 kg', 'Construcción y Albañilería', 'Cementos Sol', 'Bolsa', 26.50, 31.00, 180, 'Cemento portland de uso general para concreto y mortero.'],
            ['CON-002', 'Cemento Andino Tipo V 42.5 kg', 'Construcción y Albañilería', 'Cemento Andino', 'Bolsa', 28.00, 33.50, 60, 'Resistente a sulfatos, ideal para cimientos y zonas húmedas.'],
            ['CON-003', 'Ladrillo King Kong 18 huecos', 'Construcción y Albañilería', 'Lark', 'Millar', 820.00, 980.00, 12, 'Ladrillo de arcilla para muros portantes (precio por millar).'],
            ['CON-004', 'Arena gruesa', 'Construcción y Albañilería', 'Genérico', 'Metro cúbico', 55.00, 75.00, 25, 'Arena para concreto y tarrajeo.'],
            ['CON-005', 'Piedra chancada 1/2"', 'Construcción y Albañilería', 'Genérico', 'Metro cúbico', 70.00, 95.00, 18, 'Agregado grueso para concreto.'],
            ['CON-006', 'Plancha Drywall ST 1/2" 1.22 x 2.44 m', 'Construcción y Albañilería', 'Gyplac', 'Plancha', 24.00, 31.90, 40, 'Placa de yeso para tabiquería y cielo raso.'],
            ['CON-007', 'Calamina fibrocemento Gran Onda 1.83 m', 'Construcción y Albañilería', 'Eternit', 'Plancha', 27.00, 35.50, 35, 'Cobertura para techos livianos.'],

            // Fierros y Aceros
            ['FIE-001', 'Fierro corrugado 1/2" x 9 m', 'Fierros y Aceros', 'Aceros Arequipa', 'Varilla', 38.00, 45.50, 150, 'Barra de construcción grado 60.'],
            ['FIE-002', 'Fierro corrugado 3/8" x 9 m', 'Fierros y Aceros', 'Aceros Arequipa', 'Varilla', 21.00, 25.90, 200, 'Barra de construcción grado 60.'],
            ['FIE-003', 'Fierro corrugado 6 mm x 9 m', 'Fierros y Aceros', 'Aceros Arequipa', 'Varilla', 8.00, 10.50, 220, 'Para estribos y refuerzos menores.'],
            ['FIE-004', 'Alambre negro recocido N.° 16', 'Fierros y Aceros', 'Genérico', 'Kilogramo', 5.20, 7.00, 90, 'Para amarre de fierro.'],

            // Herramientas Manuales
            ['HMA-001', 'Martillo de uña 16 oz mango fibra', 'Herramientas Manuales', 'Truper', 'Unidad', 20.00, 28.90, 30, null],
            ['HMA-002', 'Wincha 5 m x 19 mm', 'Herramientas Manuales', 'Stanley', 'Unidad', 15.50, 22.00, 45, 'Cinta métrica con freno y gancho magnético.'],
            ['HMA-003', 'Juego de destornilladores 6 piezas', 'Herramientas Manuales', 'Stanley', 'Juego', 25.00, 35.90, 20, 'Planos y estrella, mango ergonómico.'],
            ['HMA-004', 'Alicate universal 8"', 'Herramientas Manuales', 'Truper', 'Unidad', 17.00, 24.50, 28, null],
            ['HMA-005', 'Nivel de aluminio 24"', 'Herramientas Manuales', 'Truper', 'Unidad', 21.00, 29.90, 15, 'Tres burbujas.'],
            ['HMA-006', 'Juego de llaves mixtas 8 a 19 mm (12 pzas)', 'Herramientas Manuales', 'Tramontina', 'Juego', 68.00, 89.90, 10, null],
            ['HMA-007', 'Carretilla buggy 100 L llanta neumática', 'Herramientas Manuales', 'Truper', 'Unidad', 165.00, 219.00, 6, null],

            // Herramientas Eléctricas
            ['HEL-001', 'Taladro percutor 650 W 1/2" GSB 13 RE', 'Herramientas Eléctricas', 'Bosch', 'Unidad', 215.00, 279.00, 8, 'Velocidad variable y reversa.'],
            ['HEL-002', 'Amoladora angular 4 1/2" 850 W', 'Herramientas Eléctricas', 'DeWalt', 'Unidad', 230.00, 299.00, 7, null],
            ['HEL-003', 'Sierra circular 7 1/4" 1200 W', 'Herramientas Eléctricas', 'Makita', 'Unidad', 430.00, 549.00, 3, null],
            ['HEL-004', 'Disco de corte metal 4 1/2"', 'Herramientas Eléctricas', 'Bosch', 'Unidad', 3.20, 5.00, 120, null],

            // Gasfitería y Tuberías
            ['GAS-001', 'Tubo PVC agua 1/2" C-10 x 5 m', 'Gasfitería y Tuberías', 'Pavco', 'Unidad', 7.50, 10.50, 80, 'Tubo a presión con rosca.'],
            ['GAS-002', 'Tubo PVC desagüe 2" x 3 m', 'Gasfitería y Tuberías', 'Pavco', 'Unidad', 8.50, 12.00, 60, null],
            ['GAS-003', 'Tubo PVC desagüe 4" x 3 m', 'Gasfitería y Tuberías', 'Nicoll', 'Unidad', 20.00, 27.90, 40, null],
            ['GAS-004', 'Codo PVC desagüe 2" x 90°', 'Gasfitería y Tuberías', 'Pavco', 'Unidad', 1.20, 2.00, 150, null],
            ['GAS-005', 'Llave de paso PVC 1/2"', 'Gasfitería y Tuberías', 'Pavco', 'Unidad', 12.00, 17.50, 35, null],
            ['GAS-006', 'Cinta teflón 1/2" x 10 m', 'Gasfitería y Tuberías', 'Genérico', 'Unidad', 0.80, 1.50, 200, null],

            // Sanitarios y Grifería
            ['SAN-001', 'Inodoro Rapid Jet blanco', 'Sanitarios y Grifería', 'Trebol', 'Unidad', 195.00, 249.90, 5, 'Incluye tanque y accesorios.'],
            ['SAN-002', 'Grifo para lavatorio cromado', 'Sanitarios y Grifería', 'Vainsa', 'Unidad', 48.00, 65.00, 14, null],

            // Electricidad e Iluminación
            ['ELE-001', 'Cable THW 2.5 mm² (14 AWG) rollo 100 m', 'Electricidad e Iluminación', 'Indeco', 'Rollo', 118.00, 149.00, 20, 'Para circuitos de alumbrado.'],
            ['ELE-002', 'Cable THW 4 mm² (12 AWG) rollo 100 m', 'Electricidad e Iluminación', 'Indeco', 'Rollo', 185.00, 229.00, 12, 'Para circuitos de tomacorrientes.'],
            ['ELE-003', 'Cable mellizo 2 x 16 AWG', 'Electricidad e Iluminación', 'Indeco', 'Metro', 1.40, 2.20, 500, 'Venta por metro.'],
            ['ELE-004', 'Foco LED 9 W luz blanca E27', 'Electricidad e Iluminación', 'Philips', 'Unidad', 5.50, 8.50, 100, null],
            ['ELE-005', 'Tomacorriente doble con línea a tierra', 'Electricidad e Iluminación', 'Bticino', 'Unidad', 9.80, 14.00, 50, null],
            ['ELE-006', 'Interruptor simple', 'Electricidad e Iluminación', 'Bticino', 'Unidad', 8.00, 12.00, 55, null],
            ['ELE-007', 'Cinta aislante 3/4" x 20 m', 'Electricidad e Iluminación', '3M', 'Unidad', 2.80, 4.50, 90, null],

            // Pinturas y Acabados
            ['PIN-001', 'Pintura látex blanco', 'Pinturas y Acabados', 'CPP', 'Galón', 34.00, 45.90, 40, 'Látex lavable para interiores.'],
            ['PIN-002', 'Pintura látex Vencelatex blanco', 'Pinturas y Acabados', 'Vencedor', 'Galón', 28.00, 37.90, 35, null],
            ['PIN-003', 'Esmalte sintético negro', 'Pinturas y Acabados', 'American Colors', 'Galón', 46.00, 59.90, 18, 'Para metal y madera.'],
            ['PIN-004', 'Thinner acrílico', 'Pinturas y Acabados', 'Tekno', 'Galón', 13.50, 18.50, 30, null],
            ['PIN-005', 'Brocha 3"', 'Pinturas y Acabados', 'Tumi', 'Unidad', 5.00, 8.00, 60, null],
            ['PIN-006', 'Rodillo de felpa 9" con mango', 'Pinturas y Acabados', 'Tumi', 'Unidad', 10.50, 15.00, 25, null],

            // Clavos, Tornillos y Fijaciones
            ['CLA-001', 'Clavo para madera 2"', 'Clavos, Tornillos y Fijaciones', 'Genérico', 'Kilogramo', 4.80, 6.50, 70, 'Venta por kilo.'],
            ['CLA-002', 'Clavo para madera 3"', 'Clavos, Tornillos y Fijaciones', 'Genérico', 'Kilogramo', 4.80, 6.50, 65, 'Venta por kilo.'],
            ['CLA-003', 'Tornillo drywall 6 x 1" (caja x 100)', 'Clavos, Tornillos y Fijaciones', 'Genérico', 'Caja', 6.50, 9.90, 40, null],
            ['CLA-004', 'Tarugo plástico 1/4" (bolsa x 100)', 'Clavos, Tornillos y Fijaciones', 'Genérico', 'Bolsa', 4.00, 6.00, 45, null],

            // Adhesivos y Selladores
            ['ADH-001', 'Silicona transparente 280 ml', 'Adhesivos y Selladores', 'Sika', 'Unidad', 12.50, 17.90, 30, 'Sellador para vidrios y baños.'],
            ['ADH-002', 'Pegamento PVC 1/4 gal', 'Adhesivos y Selladores', 'Oatey', 'Unidad', 20.00, 27.50, 22, 'Para tuberías de agua y desagüe.'],

            // Cerrajería y Seguridad
            ['CER-001', 'Candado de bronce 40 mm', 'Cerrajería y Seguridad', 'Forte', 'Unidad', 17.00, 24.90, 25, null],
            ['CER-002', 'Cerradura para puerta principal 3 golpes', 'Cerrajería y Seguridad', 'Forte', 'Unidad', 52.00, 69.90, 4, 'Incluye 3 llaves.'],

            // Seguridad Industrial (EPP)
            ['EPP-001', 'Casco de seguridad con rachet', 'Seguridad Industrial (EPP)', 'MSA', 'Unidad', 18.00, 25.00, 20, null],
            ['EPP-002', 'Guantes de cuero', 'Seguridad Industrial (EPP)', 'Genérico', 'Par', 8.00, 12.00, 50, null],
            ['EPP-003', 'Lentes de seguridad claros', 'Seguridad Industrial (EPP)', '3M', 'Unidad', 5.50, 8.50, 40, null],

            // Jardinería
            ['JAR-001', 'Manguera reforzada 1/2" x 25 m', 'Jardinería', 'Truper', 'Rollo', 42.00, 55.00, 9, null],
            ['JAR-002', 'Pala cuchara mango de madera', 'Jardinería', 'Truper', 'Unidad', 25.00, 34.90, 16, null],
        ];
    }
}
