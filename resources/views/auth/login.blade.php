<x-guest-layout>
    <!-- Encabezado del Login -->
    <div class="mb-8">
        <!-- Logo visible solo en móviles (cuando se oculta el panel izquierdo) -->
        <div class="flex items-center gap-3 mb-6 lg:hidden">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-primary text-white shadow-md shadow-primary/30">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                    <polyline points="3.29 7 12 12 20.71 7"/>
                    <line x1="12" y1="22" x2="12" y2="12"/>
                </svg>
            </div>
            <span class="text-xl font-extrabold tracking-tight text-primary">
                EJJ<span class="text-primary/40">.</span>
            </span>
        </div>

        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-950">
            Bienvenido de nuevo
        </h2>
        <p class="mt-2 text-sm text-slate-500">
            Ingresa tus credenciales para acceder a tu ferretería.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    {{-- Negocio recién registrado o inactivo: botón para pedir la activación por WhatsApp --}}
    @php
        $negocioPendiente = session('negocio_pendiente');
        $cuentaInactiva = session()->has('negocio_pendiente')
            || $errors->first('email') === \App\Models\User::MENSAJE_NEGOCIO_INACTIVO;
    @endphp
    @if ($cuentaInactiva)
        @php
            $mensajeWa = 'Hola, quiero solicitar la activación de mi cuenta en EJJ.'
                . ($negocioPendiente ? "\nNegocio: {$negocioPendiente}" : '')
                . (old('email') ? "\nCorreo: " . old('email') : '');
        @endphp
        <a href="https://wa.me/{{ config('planes.whatsapp') }}?text={{ rawurlencode($mensajeWa) }}"
            target="_blank" rel="noopener"
            class="mb-6 flex w-full items-center justify-center gap-2 rounded-xl bg-[#25D366] px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-[#25D366]/25 transition-all hover:bg-[#1ebe5b] focus:outline-none focus:ring-2 focus:ring-[#25D366] focus:ring-offset-2">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
            Solicitar activación por WhatsApp
        </a>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Correo electrónico')" class="text-slate-700 font-semibold" />
            <x-text-input id="email" 
                class="block mt-1.5 w-full rounded-xl border-slate-200 px-4 py-2.5 text-sm focus:border-primary focus:ring-primary" 
                type="email" 
                name="email" 
                :value="old('email')"
                placeholder="nombre@ferreteria.com"
                required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
<!--
        <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Contraseña')" class="text-slate-700 font-semibold" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-primary hover:text-primary/80 transition-colors"
                        href="{{ route('password.request') }}">
                        {{ __('¿Olvidaste tu contraseña?') }}
                    </a>
                @endif
            </div>-->

            <x-text-input id="password" 
                class="block mt-1.5 w-full rounded-xl border-slate-200 px-4 py-2.5 text-sm focus:border-primary focus:ring-primary" 
                type="password" 
                name="password" 
                placeholder="••••••••"
                required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox"
                    class="rounded border-slate-300 text-primary shadow-sm focus:ring-primary" 
                    name="remember">
                <span class="ms-2 text-sm text-slate-600">{{ __('Mantener sesión iniciada') }}</span>
            </label>
        </div>

        <!-- Botón Submit -->
        <div class="pt-2">
            <button type="submit" 
                class="w-full flex justify-center items-center py-3 px-4 rounded-xl bg-primary text-white text-sm font-semibold shadow-lg shadow-primary/25 hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition-all cursor-pointer">
                {{ __('Iniciar sesión') }}
            </button>
        </div>
    </form>

    <!-- Crear cuenta -->
    @if (Route::has('register'))
        <div class="mt-6 flex items-center gap-3 text-xs font-medium text-slate-400">
            <span class="h-px flex-1 bg-slate-200"></span>
            ¿Aún no tienes cuenta?
            <span class="h-px flex-1 bg-slate-200"></span>
        </div>

        <a href="{{ route('register') }}"
            class="mt-4 w-full flex justify-center items-center py-3 px-4 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 hover:border-primary/30 hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition-all">
            {{ __('Crear cuenta') }}
        </a>
    @endif
</x-guest-layout>