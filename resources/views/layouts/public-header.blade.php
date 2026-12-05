{{-- Cabecera del sitio público (Home + páginas informativas). --}}
{{-- La cabecera del panel autenticado es layouts/header.blade.php, no esta.         ['label' => 'Precios', 'url' => route('precios'), 'activo' => request()->routeIs('precios')],--}}

@php
    $enlaces = [
        ['label' => 'Funciones', 'url' => route('home') . '#modulos', 'activo' => false],

        ['label' => 'Nosotros', 'url' => route('nosotros'), 'activo' => request()->routeIs('nosotros')],
    ];

    $waDemo = 'https://wa.me/' . config('planes.whatsapp') . '?text=' . rawurlencode('Hola, quiero una demostración de EJJ. para mi ferretería.');
@endphp

{{-- Barra de anuncio --}}
<div x-data="{ visible: true }" x-show="visible" class="relative bg-primary text-white">
    <div class="mx-auto flex max-w-7xl items-center justify-center gap-x-4 gap-y-1 px-10 py-2.5 text-center text-sm flex-wrap">
        <p class="flex items-center gap-2 font-medium">
            <svg class="hidden h-4 w-4 sm:block" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" /></svg>
            Conoce EJJ. con una demo guiada para tu ferretería.
        </p>
        <a href="{{ $waDemo }}" target="_blank" rel="noopener" class="font-bold underline underline-offset-4 hover:text-white/80">
            Agendar demo →
        </a>
    </div>
    <button type="button" @click="visible = false" aria-label="Cerrar anuncio"
        class="absolute right-3 top-1/2 -translate-y-1/2 rounded-md p-1 text-white/70 transition hover:bg-white/10 hover:text-white cursor-pointer">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
    </button>
</div>

<header x-data="{ menuAbierto: false }"
    class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 backdrop-blur-md">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between gap-4">

            {{-- Logo + nombre --}}
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3">
                <img src="{{ asset('img/logo.svg') }}" alt="EJJ." class="h-9 w-auto" width="88" height="36">
                <span class="hidden border-l border-slate-200 pl-3 xl:block">
                    <span class="block font-mono text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-500">Sistema especializado</span>
                    <span class="block text-[15px] font-extrabold leading-tight tracking-tight text-slate-900">Ventas e inventario para ferreterías</span>
                </span>
            </a>

            {{-- Menú de escritorio --}}
            <nav class="hidden items-center gap-1 lg:flex">
                @foreach ($enlaces as $enlace)
                    <a href="{{ $enlace['url'] }}"
                        class="rounded-full px-3.5 py-2 text-[15px] font-medium transition-colors duration-150
                            {{ $enlace['activo'] ? 'text-primary font-semibold' : 'text-slate-500 hover:text-slate-900' }}">
                        {{ $enlace['label'] }}
                    </a>
                @endforeach
            </nav>

            {{-- Acciones de escritorio --}}
            <div class="hidden shrink-0 items-center gap-2 lg:flex">
                @auth
                    {{-- Solo quien tiene acceso al panel ve este botón; el resto va a su perfil. --}}
                    <a href="{{ auth()->user()->tieneAccesoAlPanel() ? auth()->user()->rutaInicio() : route('profile.edit') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-primary px-6 py-3 text-sm font-bold text-white shadow-lg shadow-primary/25 transition hover:bg-primary/90">
                        {{ auth()->user()->tieneAccesoAlPanel() ? 'Ir al panel' : 'Mi cuenta' }}
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                    </a>
                @else
                    <a href="{{ route('register') }}"
                        class="px-3 py-2 text-[15px] font-semibold text-slate-900 transition hover:text-primary">
                        Crear cuenta
                    </a>
                    <a href="{{ $waDemo }}" target="_blank" rel="noopener"
                        class="inline-flex items-center rounded-full bg-primary px-6 py-3 text-sm font-bold text-white shadow-lg shadow-primary/25 transition hover:bg-primary/90">
                        Agendar demo
                    </a>
                    <a href="{{ route('login') }}"
                        class="px-3 py-2 text-[15px] font-bold text-primary transition hover:text-primary/80">
                        Iniciar sesión
                    </a>
                @endauth
            </div>

            {{-- Botón hamburguesa (móvil) --}}
            <button type="button" @click="menuAbierto = !menuAbierto" :aria-expanded="menuAbierto"
                aria-label="Abrir menú"
                class="-mr-2 rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 lg:hidden">
                <svg x-show="!menuAbierto" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                <svg x-show="menuAbierto" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
    </div>

    {{-- Menú desplegable (móvil) --}}
    <div x-show="menuAbierto" x-cloak @click.outside="menuAbierto = false"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        class="border-t border-slate-100 bg-white px-4 pb-5 pt-3 sm:px-6 lg:hidden">

        <nav class="flex flex-col gap-1">
            @foreach ($enlaces as $enlace)
                <a href="{{ $enlace['url'] }}" @click="menuAbierto = false"
                    class="rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors
                        {{ $enlace['activo'] ? 'bg-primary/10 text-primary font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    {{ $enlace['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="mt-4 flex flex-col gap-2.5 border-t border-slate-100 pt-4">
            @auth
                <a href="{{ auth()->user()->tieneAccesoAlPanel() ? auth()->user()->rutaInicio() : route('profile.edit') }}"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-primary px-4 py-3 text-sm font-bold text-white shadow-lg shadow-primary/25 transition hover:bg-primary/90">
                    {{ auth()->user()->tieneAccesoAlPanel() ? 'Ir al panel' : 'Mi cuenta' }}
                </a>
            @else
                <a href="{{ $waDemo }}" target="_blank" rel="noopener"
                    class="inline-flex w-full items-center justify-center rounded-full bg-primary px-4 py-3 text-sm font-bold text-white shadow-lg shadow-primary/25 transition hover:bg-primary/90">
                    Agendar demo
                </a>
                <a href="{{ route('register') }}"
                    class="inline-flex w-full items-center justify-center rounded-full border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-800 transition hover:bg-slate-50">
                    Crear cuenta
                </a>
                <a href="{{ route('login') }}"
                    class="inline-flex w-full items-center justify-center px-4 py-2 text-sm font-bold text-primary">
                    Iniciar sesión
                </a>
            @endauth
        </div>
    </div>
</header>
