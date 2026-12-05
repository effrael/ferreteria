{{--
    Portada del sitio público.
    - Los precios salen de config/planes.php (los mismos de la página Precios).
    - Las capturas están en public/img (vender.png, menu_lateral.png, deja_cuaderno.png).
--}}
@php
    $planes = config('planes.planes');
    $whatsapp = config('planes.whatsapp');
    $planInicial = $planes[0];
    $waDemo = 'https://wa.me/' . $whatsapp . '?text=' . rawurlencode('Hola, quiero una demostración de EJJ. para mi ferretería.');

    $iconos = [
        'carrito' => 'M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z',
        'recibo' => 'M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185zM9.75 9h.008v.008H9.75V9zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 4.5h.008v.008h-.008V13.5zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z',
        'deshacer' => 'M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3',
        'documento' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5A3.375 3.375 0 0010.125 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125v-6.375zM9 12.75h6m-6 3.75h6',
        'caja' => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
        'etiqueta' => 'M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3zM6 6h.008v.008H6V6z',
        'camion' => 'M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12',
        'usuarios' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
        'escudo' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z',
        'check' => 'M4.5 12.75l6 6 9-13.5',
        'flecha' => 'M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3',
    ];

    // Sección "¿Te suena familiar?": dolores reales → cómo lo resuelve EJJ.
    $dolores = [
        ['No sé cuánto vendí hoy ni qué se vendió.', 'Cada venta queda con su número, vendedor, fecha y detalle: <b>sabes qué salió y cuánto entró</b> sin sacar la calculadora.'],
        ['Vendo algo que el sistema dice que hay… y no hay.', 'El stock <b>se descuenta en el momento del cobro</b> y nunca queda en negativo, ni con dos vendedores cobrando a la vez.'],
        ['Solo yo sé a cuánto va cada cosa.', 'Cada producto guarda su precio de venta: <b>cualquiera de tu equipo atiende</b> con el precio correcto, estés o no en la tienda.'],
        ['En hora punta se me hace cola en el mostrador.', 'Búsqueda por nombre o código de barras y cobro en pocos clics: <b>atiendes más clientes en menos tiempo</b>.'],
        ['Me piden una cotización y la hago a mano.', 'Arma la cotización con tus productos y precios: <b>documento listo para tu cliente</b> en un minuto.'],
        ['Alguien anuló una venta y nadie sabe por qué.', 'Las anulaciones <b>pasan por el administrador</b> con motivo y respuesta, y el stock vuelve solo al inventario.'],
    ];

    // Sección "Todo en un solo sistema": módulos estrella.
    $destacados = [
        ['VENTAS', 'carrito', 'Punto de venta rápido', 'Búsqueda por código o nombre, IGV calculado y nota de venta, boleta o factura en cada venta.'],
        ['INVENTARIO', 'caja', 'Control real de almacén', 'Stock que baja al vender, precios de compra y venta, fotos y unidades de medida por producto.'],
        ['CONTROL', 'deshacer', 'Anulaciones con aprobación', 'El vendedor solicita, el administrador decide y el stock se repone automáticamente.'],
    ];

    // Sección "Módulo por módulo".
    $modulos = [
        [
            'id' => 'ventas', 'icono' => 'carrito', 'nombre' => 'Ventas', 'sub' => 'Cobra rápido y sin calculadora.',
            'puntos' => [
                '<b>Búsqueda por nombre o código</b>, compatible con lector de código de barras',
                'Filtro por <b>categoría</b> con un clic',
                '<b>IGV de 18 %</b> y total calculados solos',
                'El stock <b>se descuenta al cobrar</b>, sin quedar en negativo',
                'Registro rápido de <b>cliente nuevo</b> sin salir de la venta',
            ],
        ],
        [
            'id' => 'comprobantes', 'icono' => 'recibo', 'nombre' => 'Comprobantes', 'sub' => 'Lo que tu cliente se lleva en la mano.',
            'puntos' => [
                '<b>Nota de venta, boleta o factura</b> en cada venta',
                'Valida <b>DNI de 8 dígitos o RUC de 11</b> y pide dirección en facturas',
                'Historial con <b>número correlativo</b>, vendedor y fecha',
                'Envío electrónico a SUNAT: <b>en desarrollo</b>',
            ],
        ],
        [
            'id' => 'anulaciones', 'icono' => 'deshacer', 'nombre' => 'Anulaciones', 'sub' => 'Corregir sin perder el control.',
            'puntos' => [
                'El vendedor <b>solicita la anulación</b> con un motivo',
                'El administrador <b>aprueba o rechaza</b> con una respuesta',
                'Al aprobar, <b>el stock vuelve</b> al inventario automáticamente',
                '<b>Aviso en el menú</b> con las solicitudes pendientes',
            ],
        ],
        [
            'id' => 'cotizaciones', 'icono' => 'documento', 'nombre' => 'Cotizaciones', 'sub' => 'Propuestas listas para enviar.',
            'puntos' => [
                'Arma la cotización con <b>productos de tu inventario</b>',
                'Cliente registrado o <b>datos escritos a mano</b>',
                '<b>Documento listo</b> para entregar a tu cliente',
                '<b>Vigencia de 7 días</b>: ves cuáles siguen vigentes',
                'No reserva stock ni cobra: <b>el cobro se hace en Ventas</b>',
            ],
        ],
        [
            'id' => 'inventario', 'icono' => 'caja', 'nombre' => 'Inventario', 'sub' => 'Lo que dice el sistema es lo que hay en el estante.',
            'puntos' => [
                'Producto con <b>foto, código, precio de compra y de venta</b>',
                '<b>Stock por unidad</b> de medida',
                '<b>Activa o desactiva</b> productos sin perder su historial',
                'Crea <b>marca, categoría o unidad al vuelo</b> desde el producto',
            ],
        ],
        [
            'id' => 'catalogos', 'icono' => 'etiqueta', 'nombre' => 'Catálogos', 'sub' => 'Ordena tu tienda a tu manera.',
            'puntos' => [
                '<b>Categorías, marcas y unidades</b> propias de tu negocio',
                '<b>Catálogo estándar</b> de unidades (metro, kilo, galón, bolsa…) con un clic',
                'Ves <b>qué productos usan</b> cada unidad',
            ],
        ],
        [
            'id' => 'proveedores', 'icono' => 'camion', 'nombre' => 'Proveedores', 'sub' => 'Sabe a quién pedirle qué.',
            'puntos' => [
                '<b>RUC, razón social</b>, contacto, teléfono y correo',
                '<b>Búsqueda por RUC o nombre</b>',
                'Desactiva a quien ya no te provee, <b>sin borrarlo</b>',
            ],
        ],
        [
            'id' => 'personas', 'icono' => 'usuarios', 'nombre' => 'Clientes y personal', 'sub' => 'Cada uno ve lo que le toca.',
            'puntos' => [
                '<b>Clientes con DNI o RUC</b>, listos para boleta o factura',
                'Roles de <b>administrador, vendedor y almacenero</b>',
                '<b>El menú cambia según el rol</b> de cada trabajador',
                'Cada venta queda con <b>quién la hizo</b>',
            ],
        ],
    ];
@endphp

<x-public-layout>

    {{-- ===================================================== --}}
    {{-- 1. PORTADA                                            --}}
    {{-- ===================================================== --}}
    <section class="relative overflow-hidden bg-surface">
        <div aria-hidden="true" class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-primary/10 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-primary/5 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 pt-28 pb-20 sm:px-6 sm:pt-32 sm:pb-24 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-14 lg:grid-cols-2 lg:gap-12">

                {{-- Texto --}}
                <div>


                    <h1 class="mt-6 text-4xl font-extrabold leading-[1.05] tracking-tight text-slate-950 sm:text-5xl lg:text-[3.6rem]">
                        El punto de venta que sí entiende <span class="text-primary">tu ferretería.</span>
                    </h1>

                    <p class="mt-6 max-w-lg text-base leading-relaxed text-slate-600 sm:text-[17px]">
                        Cobra rápido, controla tu stock, arma cotizaciones y sabe quién vendió qué, sin salir del sistema.
                        Desde <b class="text-slate-900">S/ {{ $planInicial['mensual'] }} al mes.</b>
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-primary px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-primary/25 transition hover:bg-primary/90">
                            Crear mi cuenta
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconos['flecha'] }}" /></svg>
                        </a>
                        <a href="{{ $waDemo }}" target="_blank" rel="noopener"
                            class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-7 py-3.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                            Agenda una demo
                        </a>
                    </div>


                    <ul class="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-600">
                        @foreach (['Te ayudamos a cargar tu catálogo', 'Soporte en español por WhatsApp', 'Hecho para ferreterías del Perú'] as $beneficio)
                            <li class="flex items-center gap-2">
                                <svg class="h-4 w-4 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconos['check'] }}" /></svg>
                                {{ $beneficio }}
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-3">
                        @foreach ([
                            ['carrito', 'Punto de venta', 'Nota de venta, boleta o factura e IGV calculado.'],
                            ['caja', 'Inventario al día', 'El stock baja solo cada vez que vendes.'],
                            ['documento', 'Cotizaciones', 'Propuestas con tus productos y precios.'],
                        ] as [$icono, $titulo, $texto])
                            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
                                <svg class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconos[$icono] }}" /></svg>
                                <p class="mt-3 text-sm font-bold text-slate-900">{{ $titulo }}</p>
                                <p class="mt-1 text-[13px] leading-relaxed text-slate-600">{{ $texto }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Tarjeta con la captura --}}
                <div class="overflow-hidden rounded-4xl border border-slate-100 bg-white shadow-[0_24px_60px_rgba(8,32,215,0.10)]">
                    <div class="flex items-center justify-between px-6 pt-6">
                        <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-primary">EJJ. en tu mostrador</p>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 px-3 py-1 text-xs font-medium text-slate-600">
                            <span class="h-1.5 w-1.5 rounded-full bg-primary"></span> Funciona en el navegador
                        </span>
                    </div>

                    <div class="px-6 pt-5">
                        <img src="{{ asset('img/vender.png') }}"
                            alt="Pantalla Vender de EJJ.: productos por categoría, carrito de la venta actual y datos del cliente"
                            width="1850" height="960" loading="eager"
                            class="block h-auto w-full rounded-2xl border border-slate-100 shadow-sm">
                    </div>

                    <div class="px-6 pt-6 pb-6">
                        <p class="text-2xl font-extrabold tracking-tight text-slate-950">Tu mostrador. Tu equipo. Todo conectado.</p>
                        <p class="mt-2 text-sm text-slate-600">Funciona en computadora, tablet y celular, con lector de código de barras.</p>
                    </div>

                    <a href="#modulos" class="flex items-center justify-between border-t border-slate-100 px-6 py-4 text-sm font-semibold text-primary transition hover:bg-surface">
                        Ventas, inventario, cotizaciones y más
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconos['flecha'] }}" /></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================== --}}
    {{-- 2. ¿TE SUENA FAMILIAR?                                --}}
    {{-- ===================================================== --}}
    <section class="bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <h2 class="text-4xl font-extrabold leading-[1.05] tracking-tight text-slate-950 sm:text-5xl">¿Te suena<br class="hidden sm:block"> familiar?</h2>
                <p class="max-w-md text-[15px] leading-relaxed text-slate-600">
                    Si manejas una ferretería, seguro reconoces estos dolores de cabeza. EJJ. existe justo para quitártelos de encima.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($dolores as [$frase, $solucion])
                    <div class="rounded-3xl border border-slate-200/80 bg-white p-7 shadow-[0_10px_30px_rgba(8,32,215,0.05)] transition hover:border-primary/30">
                        <p class="text-[17px] font-bold leading-snug text-slate-900">
                            <span class="text-primary">“</span>{{ $frase }}<span class="text-primary">”</span>
                        </p>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600 [&_b]:font-semibold [&_b]:text-slate-900">{!! $solucion !!}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================================================== --}}
    {{-- 3. TODO EN UN SOLO SISTEMA                            --}}
    {{-- ===================================================== --}}
    <section class="bg-surface py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-2 lg:gap-14">

                <div>
                    <h2 class="text-4xl font-extrabold leading-[1.05] tracking-tight text-slate-950 sm:text-5xl">
                        Todo lo que tu ferretería necesita, en un solo sistema.
                    </h2>
                    <p class="mt-6 max-w-lg text-[15px] leading-relaxed text-slate-600">
                        Deja de saltar entre el cuaderno, la calculadora y la hoja de Excel del inventario.
                        EJJ. reúne ventas, almacén, cotizaciones y control en módulos pensados para el rubro ferretero.
                    </p>
                    <div class="mt-8">
                        <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-2 shadow-[0_24px_60px_rgba(8,32,215,0.10)]">
                            <img src="{{ asset('img/menu_lateral.png') }}"
                                alt="Panel de EJJ. con el menú lateral: Vender, Ventas, Anulaciones, Cotizaciones, Inventario, Categorías, Unidades, Marcas, Proveedores y Clientes y personal"
                                width="1187" height="952" loading="lazy"
                                class="block h-auto w-full rounded-2xl">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 self-end sm:grid-cols-2 [&>*:last-child]:sm:col-span-2">
                    @foreach ($destacados as [$etiqueta, $icono, $titulo, $texto])
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-7 shadow-[0_10px_30px_rgba(8,32,215,0.05)]">
                            <svg class="h-7 w-7 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconos[$icono] }}" /></svg>
                            <span class="mt-5 inline-flex rounded-full border border-slate-200 px-3 py-1 font-mono text-[11px] font-semibold tracking-wider text-slate-600">{{ $etiqueta }}</span>
                            <h3 class="mt-4 text-lg font-bold tracking-tight text-slate-900">{{ $titulo }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $texto }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================== --}}
    {{-- 4. MÓDULO POR MÓDULO                                  --}}
    {{-- ===================================================== --}}
    <section id="modulos" class="scroll-mt-24 bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <h2 class="text-4xl font-extrabold leading-[1.05] tracking-tight text-slate-950 sm:text-5xl">Lo que hay dentro,<br class="hidden sm:block"> módulo por módulo.</h2>
                <p class="max-w-md text-[15px] leading-relaxed text-slate-600">
                    Desde el cobro en el mostrador hasta el control de quién anuló qué. Esto es lo que encuentras al entrar.
                </p>
            </div>

            {{-- Atajos a cada módulo --}}
            <div class="mt-8 flex flex-wrap gap-2">
                @foreach ($modulos as $modulo)
                    <a href="#modulo-{{ $modulo['id'] }}"
                        class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-primary/40 hover:text-primary">
                        <svg class="h-3.5 w-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconos[$modulo['icono']] }}" /></svg>
                        {{ $modulo['nombre'] }}
                    </a>
                @endforeach
            </div>

            <div class="mt-10 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($modulos as $modulo)
                    <div id="modulo-{{ $modulo['id'] }}" class="scroll-mt-28 rounded-3xl border border-slate-200/80 bg-white p-7 shadow-[0_10px_30px_rgba(8,32,215,0.05)]">
                        <div class="flex items-start gap-3.5">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconos[$modulo['icono']] }}" /></svg>
                            </span>
                            <div>
                                <h3 class="text-base font-bold tracking-tight text-slate-900">{{ $modulo['nombre'] }}</h3>
                                <p class="text-[13px] text-slate-500">{{ $modulo['sub'] }}</p>
                            </div>
                        </div>

                        <ul class="mt-5 space-y-2.5">
                            @foreach ($modulo['puntos'] as $punto)
                                <li class="flex items-start gap-2.5 text-[13.5px] leading-relaxed text-slate-600 [&_b]:font-semibold [&_b]:text-slate-900">
                                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-primary"></span>
                                    <span>{!! $punto !!}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 flex flex-col items-start justify-between gap-4 rounded-2xl border border-dashed border-primary/30 bg-surface px-6 py-5 sm:flex-row sm:items-center">
                <p class="max-w-2xl text-sm text-slate-600">
                    Las funciones disponibles dependen del plan. En la demo revisamos contigo cuáles necesitas, o empieza hoy y crece cuando lo pida tu negocio.
                </p>
                <div class="flex shrink-0 gap-2">
                    <a href="{{ route('register') }}" class="rounded-full bg-primary px-5 py-2.5 text-sm font-bold text-white transition hover:bg-primary/90">Crear cuenta</a>
                    <a href="{{ $waDemo }}" target="_blank" rel="noopener" class="rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">Agendar demo</a>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================== --}}
    {{-- 5. PLANES (mismos datos que la página Precios)  
        <section id="planes" class="scroll-mt-24 bg-surface py-20 sm:py-24" x-data="{ anual: false }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <h2 class="text-4xl font-extrabold leading-[1.05] tracking-tight text-slate-950 sm:text-5xl">Planes claros, sin sorpresas<br class="hidden sm:block"> ni contratos forzados.</h2>
                <div class="max-w-md space-y-4">
                    <p class="text-[15px] leading-relaxed text-slate-600">
                        Precios en soles con IGV incluido. Paga mes a mes o al año, sin costo de instalación y sin contrato de permanencia.
                    </p>
                    <div class="inline-flex rounded-full border border-slate-200 bg-white p-1">
                        <button type="button" @click="anual = false"
                            :class="!anual ? 'bg-primary text-white shadow' : 'text-slate-600 hover:text-slate-900'"
                            class="rounded-full px-5 py-2 text-sm font-semibold transition cursor-pointer">Mensual</button>
                        <button type="button" @click="anual = true"
                            :class="anual ? 'bg-primary text-white shadow' : 'text-slate-600 hover:text-slate-900'"
                            class="rounded-full px-5 py-2 text-sm font-semibold transition cursor-pointer">Anual</button>
                    </div>
                </div>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 lg:grid-cols-3">
                @foreach ($planes as $plan)
                    @php
                        $msgMensual = "Hola, quiero contratar el plan {$plan['nombre']} a S/ {$plan['mensual']} al mes (facturación mensual).";
                        $msgAnual = "Hola, quiero contratar el plan {$plan['nombre']} con pago anual: S/ {$plan['anualTotal']} al año.";
                    @endphp
                    <div class="relative flex flex-col rounded-3xl bg-white p-8
                        {{ $plan['destacado'] ? 'border-2 border-primary shadow-[0_24px_60px_rgba(8,32,215,0.14)]' : 'border border-slate-200/80 shadow-[0_10px_30px_rgba(8,32,215,0.05)]' }}">

                        @if ($plan['destacado'])
                            <span class="absolute -top-3.5 left-8 rounded-full bg-primary px-3.5 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-white">Más elegido</span>
                        @endif

                        <h3 class="text-xl font-extrabold tracking-tight text-slate-950">{{ $plan['nombre'] }}</h3>
                        <p class="mt-2 min-h-11 text-sm leading-relaxed text-slate-600">{{ $plan['resumen'] }}</p>

                        <div class="mt-5 flex items-baseline gap-1.5">
                            <span class="text-base font-bold text-slate-500">S/</span>
                            <span class="text-5xl font-extrabold tracking-tight text-slate-950"
                                x-text="anual ? '{{ $plan['anualTotal'] }}' : '{{ $plan['mensual'] }}'">{{ $plan['mensual'] }}</span>
                            <span class="text-sm font-medium text-slate-500" x-text="anual ? '/año' : '/mes'">/mes</span>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">
                            <span x-show="!anual">Facturado cada mes.</span>
                            <span x-show="anual" x-cloak>Un solo pago al año.</span>
                        </p>

                        <ul class="mt-7 flex-1 space-y-3">
                            @foreach ($plan['incluye'] as $item)
                                <li class="flex items-start gap-2.5 text-sm text-slate-700">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconos['check'] }}" /></svg>
                                    {{ $item }}
                                </li>
                            @endforeach
                        </ul>

                        <a href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode($msgMensual) }}"
                            :href="'https://wa.me/{{ $whatsapp }}?text=' + encodeURIComponent(anual ? {{ Js::from($msgAnual) }} : {{ Js::from($msgMensual) }})"
                            target="_blank" rel="noopener"
                            class="mt-8 inline-flex w-full items-center justify-center rounded-full px-6 py-3.5 text-sm font-bold transition
                                {{ $plan['destacado'] ? 'bg-primary text-white shadow-lg shadow-primary/25 hover:bg-primary/90' : 'border border-slate-200 bg-white text-slate-800 hover:bg-slate-50' }}">
                            Empezar con {{ $plan['nombre'] }}
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex flex-col items-start justify-between gap-4 rounded-2xl border border-dashed border-primary/30 bg-white/60 px-6 py-5 sm:flex-row sm:items-center">
                <div>
                    <p class="text-base font-bold text-slate-900">¿No sabes qué plan te conviene?</p>
                    <p class="text-sm text-slate-600">Cuéntanos cuántos trabajadores y productos tienes y te recomendamos uno. Sin compromiso.</p>
                </div>
                <a href="{{ $waDemo }}" target="_blank" rel="noopener"
                    class="shrink-0 rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                    Escríbenos por WhatsApp
                </a>
            </div>
        </div>
    </section>      --}}
    {{-- ===================================================== --}}


    {{-- ===================================================== --}}
    {{-- 6. LLAMADA FINAL                                      --}}
    {{-- ===================================================== --}}
    <section class="bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-4xl bg-primary px-6 py-14 sm:px-14">
                <div aria-hidden="true" class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 -left-16 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>

                <div class="relative grid grid-cols-1 items-center gap-10 lg:grid-cols-2">
                    <div>
                        <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">Deja el cuaderno esta semana.</h2>
                        <p class="mt-4 max-w-lg text-base leading-relaxed text-white/80">
                            Registra tu ferretería, activamos tu cuenta y te ayudamos a cargar tus productos para tu primera venta.
                            Si tienes dudas, conversamos antes de que decidas.
                        </p>
                        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                            <a href="{{ route('register') }}"
                                class="inline-flex items-center justify-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-bold text-primary shadow-lg transition hover:bg-slate-50">
                                Crear mi cuenta
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconos['flecha'] }}" /></svg>
                            </a>
                            <a href="{{ $waDemo }}" target="_blank" rel="noopener"
                                class="inline-flex items-center justify-center rounded-full border border-white/30 px-7 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">
                                Hablar con nosotros
                            </a>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-3xl border border-white/20 bg-white/10 p-2 shadow-2xl shadow-black/20">
                        <img src="{{ asset('img/deja_cuaderno.png') }}"
                            alt="Módulo de proveedores de EJJ. con RUC, razón social, contacto y estado"
                            width="1827" height="967" loading="lazy"
                            class="block h-auto w-full rounded-2xl">
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-public-layout>
