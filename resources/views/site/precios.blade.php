@php
    $servicios = [
        [
            'numero' => '01',
            'nombre' => 'Construcción y Albañilería',
            'resumen' => 'Materiales y asesoría para cimentaciones, estructuras y acabados.',
            'incluye' => [
                'Cementos, arenas, piedras y agregados',
                'Ladrillos, bloques, fierros y varillas',
                'Impermeabilizantes y aditivos de construcción',
                'Asesoría para calcular cantidades por proyecto',
            ],
        ],
        [
            'numero' => '02',
            'nombre' => 'Gasfitería y Electricidad',
            'resumen' => 'Soluciones para instalaciones domiciliarias y mantenimiento.',
            'incluye' => [
                'Tubos, conexiones, válvulas y accesorios',
                'Cables, interruptores, enchufes y luminarias',
                'Herramientas para instalaciones y reparaciones',
                'Atención para elegir piezas compatibles',
            ],
        ],
        [
            'numero' => '03',
            'nombre' => 'Herramientas, Pinturas y Cotizaciones',
            'resumen' => 'Equipamiento, acabados y presupuestos para tu obra o hogar.',
            'incluye' => [
                'Herramientas manuales y eléctricas',
                'Pinturas, selladores, brochas y rodillos',
                'Accesorios, fijaciones y artículos de seguridad',
                'Cotizaciones personalizadas de materiales',
            ],
        ],
    ];
@endphp

<x-public-layout title="Servicios">

    <section class="relative overflow-hidden bg-surface">
        <div aria-hidden="true"
            class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-primary/10 blur-3xl">
        </div>

        <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 sm:py-24 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-primary/25 bg-primary/10 px-3.5 py-1.5 text-xs font-semibold text-primary">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                    Servicios de la Ferretería EJJ
                </span>

                <h1 class="mt-6 text-4xl font-extrabold leading-[1.15] tracking-tight text-slate-950 sm:text-5xl">
                    Soluciones y rubros para tu obra y hogar
                </h1>

                <p class="mt-6 text-base leading-relaxed text-slate-600 sm:text-[17px]">
                    Encontramos los materiales, herramientas y accesorios que necesitas,
                    con atención práctica para tus proyectos de construcción y mantenimiento.
                </p>
            </div>

            <div class="mt-14 grid grid-cols-1 gap-6 lg:grid-cols-3">
                @foreach ($servicios as $servicio)
                    <article
                        class="flex flex-col rounded-3xl border border-slate-200/90 bg-white p-8 shadow-[0_20px_50px_rgba(8,32,215,0.06)]">
                        <span
                            class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary/10 text-sm font-extrabold text-primary">
                            {{ $servicio['numero'] }}
                        </span>

                        <h2 class="mt-6 text-xl font-extrabold tracking-tight text-slate-950">
                            {{ $servicio['nombre'] }}
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            {{ $servicio['resumen'] }}
                        </p>

                        <ul class="mt-7 space-y-3">
                            @foreach ($servicio['incluye'] as $item)
                                <li class="flex items-start gap-2.5">
                                    <span
                                        class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="3"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                    </span>
                                    <span class="text-sm leading-relaxed text-slate-700">{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-t border-slate-200/80 bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="flex flex-col items-start justify-between gap-7 rounded-3xl border border-slate-100 bg-surface p-8 shadow-[0_20px_50px_rgba(8,32,215,0.06)] sm:p-10 lg:flex-row lg:items-center">
                <div class="max-w-xl">
                    <h2 class="text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">
                        ¿Necesitas materiales para tu proyecto?
                    </h2>
                    <p class="mt-3 text-base leading-relaxed text-slate-600">
                        Consúltanos por disponibilidad, medidas, precios y cantidades.
                    </p>
                </div>
                <a href="{{ route('contacto') }}"
                    class="inline-flex w-full items-center justify-center rounded-lg bg-primary px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-primary/25 transition hover:bg-primary/90 sm:w-auto">
                    Solicitar cotización
                </a>
            </div>
        </div>
    </section>

</x-public-layout>
