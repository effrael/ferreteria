<?php

namespace Database\Seeders;

use App\Models\Proveedor;
use Illuminate\Database\Seeder;

/**
 * Proveedores de ejemplo para una ferretería en Lima.
 * Razones sociales y RUC son ficticios (datos de prueba).
 * updateOrCreate por RUC: se puede ejecutar varias veces sin duplicar.
 */
class ProveedorSeeder extends Seeder
{
    public function run(): void
    {
        $negocioId = NegocioSeeder::principalId();

        $proveedores = [
            ['20605123451', 'Distribuidora Ferretera Lima Norte S.A.C.', 'Herramientas manuales y eléctricas, discos y accesorios.', 'ventas@ferrelimanorte.test', '01 534 2210', 'Av. Túpac Amaru 4520, Comas, Lima', 'Carlos Huamán Quispe'],
            ['20512345672', 'Corporación de Aceros y Fierros del Sur S.A.', 'Fierro corrugado, alambre y planchas de acero.', 'pedidos@acerosdelsur.test', '054 281 455', 'Parque Industrial Mz. C Lt. 8, Cerro Colorado, Arequipa', 'Rosa Mamani Ccori'],
            ['20601234563', 'Cementos y Agregados San Martín E.I.R.L.', 'Cemento, arena, piedra chancada y ladrillo.', 'contacto@agregadossanmartin.test', '987 654 321', 'Av. Naranjal 1180, San Martín de Porres, Lima', 'Jorge Ramírez Flores'],
            ['20556789014', 'Importaciones Eléctricas Andina S.A.C.', 'Cables, interruptores, tomacorrientes e iluminación LED.', 'ventas@electricaandina.test', '01 428 7730', 'Jr. Paruro 1052, Cercado de Lima', 'Lucía Torres Vega'],
            ['20609876545', 'Gasfitería Total Perú S.A.C.', 'Tuberías PVC, accesorios, grifería y sanitarios.', 'pedidos@gasfiteriatotal.test', '956 112 334', 'Av. Los Héroes 650, San Juan de Miraflores, Lima', 'Miguel Paredes Salas'],
            ['20545678906', 'Pinturas y Acabados del Pacífico S.R.L.', 'Pinturas látex, esmaltes, thinner, brochas y rodillos.', 'ventas@pinturaspacifico.test', '01 349 8821', 'Av. Argentina 2345, Callao', 'Patricia Rojas Medina'],
            ['20603456787', 'Seguridad Industrial Los Andes S.A.C.', 'Equipos de protección personal: cascos, guantes, lentes y botas.', 'contacto@epplosandes.test', '944 778 120', 'Calle Las Industrias 230, Ate, Lima', 'Fernando Castillo Ríos'],
            ['20587654328', 'Cerrajería y Fijaciones Express E.I.R.L.', 'Candados, cerraduras, clavos, tornillos y tarugos.', null, '963 450 781', 'Av. Grau 980, La Victoria, Lima', 'Ana Gutiérrez Luna'],
        ];

        foreach ($proveedores as [$ruc, $razonSocial, $descripcion, $email, $telefono, $direccion, $contacto]) {
            Proveedor::updateOrCreate(['negocio_id' => $negocioId, 'ruc' => $ruc], [
                'razon_social' => $razonSocial,
                'descripcion' => $descripcion,
                'email' => $email,
                'telefono' => $telefono,
                'direccion' => $direccion,
                'contacto' => $contacto,
                'estado' => true,
            ]);
        }

        // Uno inactivo, para mostrar el botón "Activar" en el CRUD.
        Proveedor::updateOrCreate(['negocio_id' => $negocioId, 'ruc' => '20598765439'], [
            'razon_social' => 'Maderas y Triplay Huancayo S.A.C.',
            'descripcion' => 'Ya no trabajamos con este proveedor.',
            'email' => null,
            'telefono' => '064 213 090',
            'direccion' => 'Av. Ferrocarril 1450, Huancayo, Junín',
            'contacto' => 'Raúl Inga Cóndor',
            'estado' => false,
        ]);
    }
}
