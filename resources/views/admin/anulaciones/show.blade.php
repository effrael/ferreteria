{{-- Proceso secundario, paso 3: el administrador aprueba o rechaza la solicitud. --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Anulación de {{ $anulacion->venta->numero }}
            </h2>
            <a href="{{ route('admin.anulaciones.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                ← Volver a anulaciones
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @if (session('success'))
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @error('respuesta')
                <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">{{ $message }}</div>
            @enderror

            {{-- La solicitud --}}
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs p-6 space-y-3">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-sm text-slate-600">
                        Solicitado por <strong class="text-slate-800">{{ $anulacion->solicitante->name }}</strong>
                        el {{ $anulacion->created_at->format('d/m/Y H:i') }}
                    </p>
                    @include('admin.anulaciones._estado', ['estado' => $anulacion->estado])
                </div>
                <div>
                    <p class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase mb-1">Motivo</p>
                    <p class="text-sm text-slate-800 whitespace-pre-line">{{ $anulacion->motivo }}</p>
                </div>

                @unless ($anulacion->estaPendiente())
                    <div class="pt-3 border-t border-slate-100">
                        <p class="text-sm text-slate-600">
                            {{ $anulacion->estado === 'aprobada' ? 'Aprobada' : 'Rechazada' }} por
                            <strong class="text-slate-800">{{ $anulacion->atendidoPor?->name }}</strong>
                            el {{ $anulacion->atendido_at?->format('d/m/Y H:i') }}
                        </p>
                        @if ($anulacion->respuesta)
                            <p class="mt-1 text-sm text-slate-800 whitespace-pre-line">{{ $anulacion->respuesta }}</p>
                        @endif
                    </div>
                @endunless
            </div>

            {{-- La venta afectada --}}
            @include('admin.anulaciones._resumen_venta', ['venta' => $anulacion->venta])

            {{-- Decisión del administrador --}}
            @if ($anulacion->estaPendiente())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <form action="{{ route('admin.anulaciones.aprobar', $anulacion) }}" method="POST"
                        class="bg-white rounded-xl border border-emerald-200 shadow-2xs p-6 space-y-4"
                        onsubmit="return confirm({{ Js::from('¿Anular la venta ' . $anulacion->venta->numero . '? Los productos volverán al stock.') }})">
                        @csrf
                        <div>
                            <h3 class="text-sm font-semibold text-emerald-800">Aprobar anulación</h3>
                            <p class="mt-1 text-xs text-slate-500">La venta quedará anulada y se repondrá el stock de cada producto.</p>
                        </div>
                        <textarea name="respuesta" rows="2" maxlength="500" placeholder="Observación (opcional)"
                            class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none"></textarea>
                        <button type="submit"
                            class="w-full rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition cursor-pointer">
                            Aprobar y anular venta
                        </button>
                    </form>

                    <form action="{{ route('admin.anulaciones.rechazar', $anulacion) }}" method="POST"
                        class="bg-white rounded-xl border border-slate-200 shadow-2xs p-6 space-y-4">
                        @csrf
                        <div>
                            <h3 class="text-sm font-semibold text-slate-800">Rechazar solicitud</h3>
                            <p class="mt-1 text-xs text-slate-500">La venta seguirá válida. Indica el motivo al vendedor.</p>
                        </div>
                        <textarea name="respuesta" rows="2" maxlength="500" placeholder="Motivo del rechazo *" required
                            class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-[var(--color-primary)] focus:ring-1 focus:ring-[var(--color-primary)] focus:outline-none">{{ old('respuesta') }}</textarea>
                        <button type="submit"
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                            Rechazar
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
