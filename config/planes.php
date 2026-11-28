<?php

/*
 | Planes y precios del sitio público (en soles, IGV incluido).
 | Los usan la portada (site/home) y la página de precios (site/precios):
 | si cambias un precio aquí, cambia en las dos.
 | El pago anual es 12 meses x precio mensual (sin descuento).
 */

return [

    // WhatsApp de ventas (Perú +51), sin espacios ni "+".
    'whatsapp' => '51915068001',

    'planes' => [
        [
            'nombre' => 'Inicio',
            'resumen' => 'Para la ferretería que recién deja el cuaderno.',
            'mensual' => '39',
            'anualMes' => '39',
            'anualTotal' => '468',
            'destacado' => false,
            'incluye' => [
                '1 usuario',
                'Hasta 300 productos',
                'Punto de venta completo',
                'Control de inventario y stock',
                'Categorías, marcas y unidades',
                'Soporte por correo',
            ],
        ],
        [
            'nombre' => 'Negocio',
            'resumen' => 'Para la ferretería con vendedores y almacenero.',
            'mensual' => '79',
            'anualMes' => '79',
            'anualTotal' => '948',
            'destacado' => true,
            'incluye' => [
                'Hasta 5 usuarios',
                'Productos ilimitados',
                'Punto de venta completo',
                'Control de inventario y stock',
                'Roles de administrador, vendedor y almacenero',
                'Soporte por WhatsApp',
            ],
        ],
        [
            'nombre' => 'Ferretería',
            'resumen' => 'Para quien ya mueve volumen y necesita acompañamiento.',
            'mensual' => '149',
            'anualMes' => '149',
            'anualTotal' => '1,788',
            'destacado' => false,
            'incluye' => [
                'Usuarios ilimitados',
                'Productos ilimitados',
                'Todo lo del plan Negocio',
                'Capacitación inicial a tu equipo',
                'Soporte prioritario por WhatsApp',
                'Acceso anticipado a nuevos módulos',
            ],
        ],
    ],
];
