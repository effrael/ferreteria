@php
    $flecha = 'M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3';

    $cifras = [
        ['8', 'módulos que trabajan juntos'],
        ['3', 'roles: administrador, vendedor y almacenero'],
        ['0', 'programas que instalar'],
    ];

    $valores = [
        [
            'etiqueta' => 'DISEÑO',
            'titulo' => 'Simple antes que completo',
            'texto' => 'Si una función necesita un manual, está mal diseñada. Preferimos pocos módulos que se entiendan a veinte que nadie abre.',
            'icono' => 'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z',
        ],
        [
            'etiqueta' => 'HONESTIDAD',
            'titulo' => 'Decimos lo que hay',
            'texto' => 'No vendemos funciones que no existen. Lo que está en desarrollo lo decimos con su nombre y sin letra chica.',
            'icono' => 'M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z',
        ],
        [
            'etiqueta' => 'PRIVACIDAD',
            'titulo' => 'Tus datos son tuyos',
            'texto' => 'Tu inventario y tus ventas son información de tu negocio, separada de cualquier otro. No los vendemos ni los compartimos.',
            'icono' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751A11.959 11.959 0 0112 2.714z',
        ],
        [
            'etiqueta' => 'ESCUCHA',
            'titulo' => 'Escuchamos al mostrador',
            'texto' => 'Las mejoras salen de lo que nos cuenta quien usa el sistema todos los días, no de lo que creemos que necesita.',
            'icono' => 'M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z',
        ],
    ];
@endphp

<x-public-layout title="Nosotros">

    {{-- ===================================================== --}}
    {{-- 1. PORTADA                                            --}}
    {{-- ===================================================== --}}
    <section class="relative overflow-hidden bg-surface">
        <div aria-hidden="true" class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-primary/10 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-primary/5 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 pt-28 pb-20 sm:px-6 sm:pt-32 sm:pb-24 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-14 lg:grid-cols-2 lg:gap-12">
                <div>
                    <span class="inline-flex items-center rounded-full border border-primary/25 bg-white/70 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-[0.14em] text-primary">
                        Nosotros
                    </span>

                    <h1 class="mt-6 text-4xl font-extrabold leading-[1.05] tracking-tight text-slate-950 sm:text-5xl lg:text-[3.6rem]">
                        Hacemos software para <span class="text-primary">quien atiende el mostrador.</span>
                    </h1>

                    <p class="mt-6 max-w-lg text-base leading-relaxed text-slate-600 sm:text-[17px]">
                        EJJ. nace de una observación simple: la mayoría de las ferreterías del país mueve
                        miles de soles al mes con un cuaderno y una calculadora. No por falta de ganas,
                        sino porque el software que existe está pensado para grandes empresas.
                    </p>
                </div>

                {{-- EJJ. en cifras --}}
                <div class="overflow-hidden rounded-4xl border border-slate-100 bg-white shadow-[0_24px_60px_rgba(8,32,215,0.10)]">
                    <p class="px-8 pt-8 text-[11px] font-bold uppercase tracking-[0.14em] text-primary">EJJ. en cifras</p>
                    <dl class="divide-y divide-slate-100 px-8 pb-4">
                        @foreach ($cifras as [$numero, $texto])
                            <div class="flex items-center gap-6 py-5">
                                <dt class="w-16 shrink-0 text-5xl font-extrabold tracking-tight text-primary">{{ $numero }}</dt>
                                <dd class="text-[15px] font-semibold leading-snug text-slate-700">{{ $texto }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <a href="{{ route('home') }}#modulos" class="flex items-center justify-between border-t border-slate-100 px-8 py-4 text-sm font-semibold text-primary transition hover:bg-surface">
                        Conoce los módulos
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $flecha }}" /></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================== --}}
    {{-- 2. EL ORIGEN                                          --}}
    {{-- ===================================================== --}}
    <section class="bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-16">

                <div class="lg:col-span-7">
                    <h2 class="text-4xl font-extrabold leading-[1.05] tracking-tight text-slate-950 sm:text-5xl">
                        Por qué existe EJJ.
                    </h2>

                    <div class="mt-8 space-y-5 text-[15px] leading-relaxed text-slate-600">
                        <p>
                            Cuando empezamos a estudiar cómo trabajan las ferreterías pequeñas y medianas,
                            encontramos el mismo patrón en todas: el dueño lleva el negocio en la cabeza.
                            Sabe los precios, sabe qué falta, sabe a quién le debe. Y todo funciona
                            <b class="font-semibold text-slate-900">hasta el día que él no está</b>.
                        </p>
                        <p>
                            El software de gestión que había en el mercado les quedaba grande: licencias caras,
                            instalación en una sola computadora, menús con cien opciones que nadie usa y
                            capacitaciones de varios días. Al final volvían al cuaderno, porque el cuaderno
                            al menos no se cae.
                        </p>
                        <p>
                            Así que decidimos construir lo contrario: un sistema que haga
                            <b class="font-semibold text-slate-900">pocas cosas y las haga bien</b>.
                            Que se abra en el navegador sin instalar nada, que un vendedor nuevo entienda
                            en diez minutos, y que cueste lo que una ferretería de barrio puede pagar.
                        </p>
                    </div>
                </div>

                {{-- Cita destacada --}}
                <div class="lg:col-span-5 lg:self-end">
                    <figure class="rounded-3xl border border-slate-200/80 bg-surface p-8 shadow-[0_10px_30px_rgba(8,32,215,0.05)] sm:p-10">
                        <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-primary">Lo que escuchamos</p>
                        <blockquote class="mt-5 text-2xl font-bold leading-snug tracking-tight text-slate-900">
                            <span class="text-primary">“</span>Yo sé qué tengo en la tienda. El problema es que solo yo lo sé.<span class="text-primary">”</span>
                        </blockquote>
                        <figcaption class="mt-6 border-t border-slate-200/80 pt-5 text-sm text-slate-500">
                            Lo que nos dijo un ferretero cuando le preguntamos por su inventario.
                            Esa frase resume el problema que intentamos resolver.
                        </figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================== --}}
    {{-- 3. MISIÓN Y VISIÓN                                    --}}
    {{-- ===================================================== --}}
    <section class="bg-surface py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                @foreach ([
                    ['MISIÓN', 'Nuestra misión', 'Poner al alcance de cualquier ferretería una herramienta que le permita saber exactamente qué vende y qué tiene, sin necesitar un contador, un técnico ni una inversión que no puede justificar.', 'M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.63 2.46m5.96 11.91a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.39a4.493 4.493 0 00-1.757 4.306 4.493 4.493 0 004.306-1.758M16.5 9a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z'],
                    ['VISIÓN', 'Nuestra visión', 'Ser el sistema que la ferretería de barrio adopta primero y no abandona: el estándar de gestión para el comercio ferretero en el Perú, construido a partir de lo que los propios ferreteros nos piden.', 'M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178zM15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                ] as [$etiqueta, $titulo, $texto, $icono])
                    <div class="rounded-3xl border border-slate-200/80 bg-white p-8 shadow-[0_10px_30px_rgba(8,32,215,0.05)] sm:p-10">
                        <svg class="h-8 w-8 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icono }}" /></svg>
                        <span class="mt-6 inline-flex rounded-full border border-slate-200 px-3 py-1 font-mono text-[11px] font-semibold tracking-wider text-slate-600">{{ $etiqueta }}</span>
                        <h2 class="mt-4 text-2xl font-extrabold tracking-tight text-slate-950">{{ $titulo }}</h2>
                        <p class="mt-3 text-[15px] leading-relaxed text-slate-600">{{ $texto }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================================================== --}}
    {{-- 4. CÓMO TRABAJAMOS                                    --}}
    {{-- ===================================================== --}}
    <section class="bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <h2 class="text-4xl font-extrabold leading-[1.05] tracking-tight text-slate-950 sm:text-5xl">Cómo<br class="hidden sm:block"> trabajamos.</h2>
                <p class="max-w-md text-[15px] leading-relaxed text-slate-600">
                    Cuatro reglas que nos guían cada vez que decidimos si una función entra o no al producto.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($valores as $valor)
                    <div class="rounded-3xl border border-slate-200/80 bg-white p-7 shadow-[0_10px_30px_rgba(8,32,215,0.05)] transition hover:border-primary/30">
                        <svg class="h-7 w-7 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $valor['icono'] }}" /></svg>
                        <span class="mt-5 inline-flex rounded-full border border-slate-200 px-3 py-1 font-mono text-[11px] font-semibold tracking-wider text-slate-600">{{ $valor['etiqueta'] }}</span>
                        <h3 class="mt-4 text-lg font-bold tracking-tight text-slate-900">{{ $valor['titulo'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $valor['texto'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================================================== --}}
    {{-- 5. LLAMADA FINAL                                      --}}
    {{-- ===================================================== --}}
    <section class="bg-white pb-20 sm:pb-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-4xl bg-primary px-6 py-14 sm:px-14">
                <div aria-hidden="true" class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 -left-16 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>

                <div class="relative flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                    <div class="max-w-xl">
                        <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">¿Conversamos sobre tu ferretería?</h2>
                        <p class="mt-4 text-base leading-relaxed text-white/80">
                            Cuéntanos cómo llevas hoy tus ventas y tu stock. Te decimos con honestidad si EJJ. te sirve o todavía no.
                        </p>
                    </div>
                    <div class="flex w-full shrink-0 flex-col gap-3 sm:flex-row lg:w-auto">
                        <a href="{{ route('contacto') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-bold text-primary shadow-lg transition hover:bg-slate-50">
                            Contáctanos
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $flecha }}" /></svg>
                        </a>
                        <a href="{{ route('precios') }}"
                            class="inline-flex items-center justify-center rounded-full border border-white/30 px-7 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">
                            Ver planes
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-public-layout>
