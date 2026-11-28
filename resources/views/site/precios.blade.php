{{-- IMPORTANTE: los precios están en config/planes.php (también los usa la portada). Ajústalos ahí. --}}
@php
    $planes = config('planes.planes');
    $whatsapp = config('planes.whatsapp');
    $waAsesor = 'https://wa.me/' . $whatsapp . '?text=' . rawurlencode('Hola, quiero saber qué plan de EJJ. me conviene para mi ferretería.');

    $check = 'M4.5 12.75l6 6 9-13.5';
    $flecha = 'M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3';

    $comunes = [
        ['RESPALDO', 'Respaldo diario', 'Tu información se guarda todos los días, sin que hagas nada.', 'M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375 7.444 2.25 12 2.25s8.25 1.847 8.25 4.125zM3.75 6.375v11.25c0 2.278 3.694 4.125 8.25 4.125s8.25-1.847 8.25-4.125V6.375'],
        ['MEJORAS', 'Actualizaciones gratis', 'Cada módulo nuevo llega a tu cuenta sin costo extra.', 'M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99'],
        ['LIBERTAD', 'Sin permanencia', 'Cancelas cuando quieras. No hay penalidad ni letra chica.', 'M8.25 9V5.25A2.25 2.25 0 0110.5 3h6a2.25 2.25 0 012.25 2.25v13.5A2.25 2.25 0 0116.5 21h-6a2.25 2.25 0 01-2.25-2.25V15m-3 0l-3-3m0 0l3-3m-3 3H15'],
        ['PRIVACIDAD', 'Tus datos, separados', 'La información de tu ferretería solo la ven los usuarios de tu negocio.', 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751A11.959 11.959 0 0112 2.714z'],
    ];

    $dudas = [
        ['¿Cómo empiezo?', 'Registras tu negocio en "Crear cuenta". La cuenta queda pendiente de activación: nuestro equipo la revisa, la activa y te escribe para ayudarte a cargar tus primeros productos.'],
        ['¿Cómo puedo pagar?', 'Por transferencia bancaria, Yape o Plin. Por cada cobro te enviamos el comprobante correspondiente.'],
        ['¿Puedo cambiar de plan después?', 'Sí, en cualquier momento. Si subes de plan pagas solo la diferencia del periodo que te queda; si bajas, el cambio aplica en el siguiente ciclo.'],
        ['¿Qué pasa si dejo de pagar?', 'Tu cuenta queda en pausa, no se borra. Tus productos y tus ventas se conservan, y puedes reactivarla más adelante y seguir donde la dejaste.'],
        ['¿Hay contrato de permanencia?', 'No. No firmas nada que te ate ni pagas penalidad por irte.'],
    ];
@endphp

<x-public-layout title="Precios">

    <div x-data="{ anual: false }">

        {{-- ===================================================== --}}
        {{-- 1. ENCABEZADO + INTERRUPTOR MENSUAL / ANUAL           --}}
        {{-- ===================================================== --}}
        <section class="relative overflow-hidden bg-surface">
            <div aria-hidden="true" class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-primary/10 blur-3xl"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-primary/5 blur-3xl"></div>

            <div class="relative mx-auto max-w-7xl px-4 pt-28 pb-16 sm:px-6 sm:pt-32 lg:px-8">
                <span class="inline-flex items-center rounded-full border border-primary/25 bg-white/70 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-[0.14em] text-primary">
                    Planes y precios
                </span>

                <div class="mt-6 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <h1 class="max-w-2xl text-4xl font-extrabold leading-[1.05] tracking-tight text-slate-950 sm:text-5xl lg:text-[3.6rem]">
                        Planes claros, sin sorpresas ni <span class="text-primary">contratos forzados.</span>
                    </h1>

                    <div class="max-w-md space-y-5">
                        <p class="text-[15px] leading-relaxed text-slate-600">
                            Precios en soles con IGV incluido. Sin costo de instalación, sin cobros por
                            actualización y sin contrato de permanencia. Paga mes a mes o al año.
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
            </div>
        </section>

        {{-- ===================================================== --}}
        {{-- 2. TARJETAS DE PLANES                                 --}}
        {{-- ===================================================== --}}
        <section class="bg-surface pb-20 sm:pb-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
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

                            <h2 class="text-xl font-extrabold tracking-tight text-slate-950">{{ $plan['nombre'] }}</h2>
                            <p class="mt-2 min-h-11 text-sm leading-relaxed text-slate-600">{{ $plan['resumen'] }}</p>

                            <div class="mt-5 flex items-baseline gap-1.5">
                                <span class="text-base font-bold text-slate-500">S/</span>
                                <span class="text-5xl font-extrabold tracking-tight text-slate-950"
                                    x-text="anual ? '{{ $plan['anualTotal'] }}' : '{{ $plan['mensual'] }}'">{{ $plan['mensual'] }}</span>
                                <span class="text-sm font-medium text-slate-500" x-text="anual ? '/año' : '/mes'">/mes</span>
                            </div>
                            <p class="mt-1 text-xs text-slate-500">
                                <span x-show="!anual">Facturado cada mes. IGV incluido.</span>
                                <span x-show="anual" x-cloak>Un solo pago al año. IGV incluido.</span>
                            </p>

                            <ul class="mt-7 flex-1 space-y-3">
                                @foreach ($plan['incluye'] as $item)
                                    <li class="flex items-start gap-2.5 text-sm text-slate-700">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $check }}" /></svg>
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
                    <a href="{{ $waAsesor }}" target="_blank" rel="noopener"
                        class="shrink-0 rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        Escríbenos por WhatsApp
                    </a>
                </div>
            </div>
        </section>
    </div>

    {{-- ===================================================== --}}
    {{-- 3. TODOS LOS PLANES INCLUYEN                          --}}
    {{-- ===================================================== --}}
    <section class="bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <h2 class="text-4xl font-extrabold leading-[1.05] tracking-tight text-slate-950 sm:text-5xl">Todos los planes<br class="hidden sm:block"> incluyen.</h2>
                <p class="max-w-md text-[15px] leading-relaxed text-slate-600">
                    Elijas el plan que elijas, esto viene siempre: sin cargos escondidos ni funciones bloqueadas por sorpresa.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($comunes as [$etiqueta, $titulo, $texto, $icono])
                    <div class="rounded-3xl border border-slate-200/80 bg-white p-7 shadow-[0_10px_30px_rgba(8,32,215,0.05)]">
                        <svg class="h-7 w-7 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icono }}" /></svg>
                        <span class="mt-5 inline-flex rounded-full border border-slate-200 px-3 py-1 font-mono text-[11px] font-semibold tracking-wider text-slate-600">{{ $etiqueta }}</span>
                        <h3 class="mt-4 text-lg font-bold tracking-tight text-slate-900">{{ $titulo }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $texto }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================================================== --}}
    {{-- 4. DUDAS SOBRE EL PAGO                                --}}
    {{-- ===================================================== --}}
    <section class="bg-surface py-20 sm:py-24" x-data="{ abierta: null }">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <h2 class="text-4xl font-extrabold leading-[1.05] tracking-tight text-slate-950 sm:text-5xl">Dudas sobre<br class="hidden sm:block"> el pago.</h2>
                <p class="max-w-sm text-[15px] leading-relaxed text-slate-600">
                    Lo que nos preguntan antes de contratar.
                    <a href="{{ route('faqs') }}" class="font-semibold text-primary hover:underline">Ver todas las preguntas</a>.
                </p>
            </div>

            <div class="mt-10 space-y-3">
                @foreach ($dudas as $i => [$pregunta, $respuesta])
                    <div class="rounded-2xl border border-slate-200/80 bg-white transition" :class="abierta === {{ $i }} ? 'border-primary/30 shadow-[0_10px_30px_rgba(8,32,215,0.06)]' : ''">
                        <button type="button" @click="abierta = abierta === {{ $i }} ? null : {{ $i }}"
                            :aria-expanded="abierta === {{ $i }}"
                            class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left cursor-pointer">
                            <span class="text-[15px] font-bold text-slate-900">{{ $pregunta }}</span>
                            <svg class="h-5 w-5 shrink-0 text-primary transition" :class="abierta === {{ $i }} ? 'rotate-45' : ''"
                                fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        </button>
                        <div x-show="abierta === {{ $i }}" x-transition.opacity x-cloak>
                            <p class="px-6 pb-5 text-sm leading-relaxed text-slate-600">{{ $respuesta }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================================================== --}}
    {{-- 5. LLAMADA FINAL                                      --}}
    {{-- ===================================================== --}}
    <section class="bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-4xl bg-primary px-6 py-14 sm:px-14">
                <div aria-hidden="true" class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 -left-16 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>

                <div class="relative flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                    <div class="max-w-xl">
                        <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">Empieza a ordenar tu ferretería.</h2>
                        <p class="mt-4 text-base leading-relaxed text-white/80">
                            Registra tu negocio, activamos tu cuenta y te ayudamos a cargar tus productos para tu primera venta.
                        </p>
                    </div>
                    <div class="flex w-full shrink-0 flex-col gap-3 sm:flex-row lg:w-auto">
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-bold text-primary shadow-lg transition hover:bg-slate-50">
                            Crear mi cuenta
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $flecha }}" /></svg>
                        </a>
                        <a href="{{ route('contacto') }}"
                            class="inline-flex items-center justify-center rounded-full border border-white/30 px-7 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">
                            Hablar con ventas
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-public-layout>
