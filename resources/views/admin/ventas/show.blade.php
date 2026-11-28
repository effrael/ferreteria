<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Comprobante de venta</p>
                <h2 class="font-semibold text-xl leading-tight text-slate-800">{{ $ticket['numero'] }}</h2>
            </div>
            <a href="{{ route('admin.ventas.index') }}"
                class="ticket-no-print rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Volver a ventas
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto flex max-w-2xl flex-col items-center gap-5 px-4 sm:px-6 lg:px-8"
            x-data="{ ticket: {{ Js::from($ticket) }} }">
            <div class="ticket-no-print flex w-full items-center justify-between rounded-xl border border-slate-200 bg-white p-4">
                <div>
                    <h1 class="text-sm font-bold text-slate-800">Comprobante guardado</h1>
                    <p class="mt-1 text-xs text-slate-500">Puedes volver a imprimirlo cuando lo necesites.</p>
                </div>
                <button type="button" @click="window.print()"
                    class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
                    Imprimir comprobante
                </button>
            </div>

            {{-- Proceso secundario: anulación de la venta --}}
            @php
                $ultimaAnulacion = $venta->anulaciones->first();
                $puedeSolicitar = $venta->estado && $ultimaAnulacion?->estado !== 'pendiente';
            @endphp

            <div class="ticket-no-print w-full space-y-3">
                @if (session('success'))
                    <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="rounded-lg bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800">{{ session('error') }}</div>
                @endif

                @if (! $venta->estado)
                    <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                        <p class="font-semibold">Venta anulada</p>
                        @if ($ultimaAnulacion?->estado === 'aprobada')
                            <p class="mt-1">Motivo: {{ $ultimaAnulacion->motivo }}</p>
                            <p class="mt-1 text-xs text-red-700">
                                Solicitada por {{ $ultimaAnulacion->solicitante->name }} · aprobada por {{ $ultimaAnulacion->atendidoPor?->name }}
                                el {{ $ultimaAnulacion->atendido_at?->format('d/m/Y H:i') }}. El stock fue repuesto.
                            </p>
                        @endif
                    </div>
                @elseif ($ultimaAnulacion?->estado === 'pendiente')
                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                        <p class="font-semibold">Anulación pendiente de aprobación</p>
                        <p class="mt-1">Solicitada por {{ $ultimaAnulacion->solicitante->name }} el {{ $ultimaAnulacion->created_at->format('d/m/Y H:i') }}: {{ $ultimaAnulacion->motivo }}</p>
                        @if (auth()->user()->role === 'administrador')
                            <a href="{{ route('admin.anulaciones.show', $ultimaAnulacion) }}" class="mt-2 inline-block font-semibold underline">Revisar solicitud</a>
                        @endif
                    </div>
                @elseif ($ultimaAnulacion?->estado === 'rechazada')
                    <div class="rounded-xl border border-slate-200 bg-white p-4 text-sm text-slate-700">
                        <p class="font-semibold">Última solicitud de anulación rechazada</p>
                        <p class="mt-1">{{ $ultimaAnulacion->atendidoPor?->name }}: {{ $ultimaAnulacion->respuesta }}</p>
                    </div>
                @endif

                @if ($puedeSolicitar)
                    <div class="flex justify-end">
                        <a href="{{ route('admin.ventas.anulacion.create', $venta) }}"
                            class="rounded-lg border border-red-200 bg-white px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50 transition">
                            Solicitar anulación
                        </a>
                    </div>
                @endif
            </div>

            <x-ticket />
        </div>
    </div>
</x-app-layout>
