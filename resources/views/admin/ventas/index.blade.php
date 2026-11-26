{{-- resources/views/admin/ventas/index.blade.php --}}
{{-- Listado de ventas: lee de la tabla ventas (VentasController@index). --}}

<x-app-layout>
    <x-slot name="header">
        {{ __('Ventas') }}
    </x-slot>

    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            {{-- ============================================== --}}
            {{-- Barra 1: periodos + total del periodo          --}}
            {{-- ============================================== --}}
            <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

                {{-- Píldoras de periodo (mantienen la búsqueda actual) --}}
                <div class="flex items-center gap-2 overflow-x-auto pb-1 xl:pb-0">
                    @foreach ($periodos as $clave => $etiqueta)
                        <a href="{{ route('admin.ventas.index', array_filter(['periodo' => $clave === 'todos' ? null : $clave, 'buscar' => $buscar ?: null])) }}"
                            @class([
                                'shrink-0 rounded-full border px-4 py-1.5 text-xs transition',
                                'bg-primary/10 border-primary/30 text-primary font-semibold' => $periodo === $clave,
                                'bg-white border-slate-200 text-slate-600 hover:bg-slate-50' => $periodo !== $clave,
                            ])>
                            {{ $etiqueta }}
                        </a>
                    @endforeach
                </div>

                {{-- Total del periodo (solo ventas válidas) --}}
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.7"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                    </svg>
                    <span class="text-xs text-slate-500">Total:</span>
                    <span class="text-sm font-bold tracking-tight text-slate-900">
                        S/ {{ number_format((float) $totalPeriodo, 2) }}
                    </span>
                </div>
            </div>

            {{-- ============================================== --}}
            {{-- Barra 2: buscador + crear venta                --}}
            {{-- ============================================== --}}
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
                <form method="GET" action="{{ route('admin.ventas.index') }}" class="relative flex-1 max-w-5xl">
                    @if ($periodo !== 'todos')
                        <input type="hidden" name="periodo" value="{{ $periodo }}">
                    @endif

                    <button type="submit" aria-label="Buscar"
                        class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 hover:text-slate-600 transition cursor-pointer">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </button>

                    <input type="search" name="buscar" value="{{ $buscar }}"
                        placeholder="Buscar por cliente o número de comprobante..."
                        class="block w-full rounded-lg border border-slate-200 bg-white py-2 pl-10 pr-10 text-sm text-slate-700 placeholder-slate-400 shadow-2xs focus:border-[var(--color-primary)] focus:ring-1 focus:ring-[var(--color-primary)] focus:outline-none">

                    @if ($buscar !== '')
                        <a href="{{ route('admin.ventas.index', $periodo !== 'todos' ? ['periodo' => $periodo] : []) }}"
                            aria-label="Limpiar búsqueda"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                    @endif
                </form>

                <div class="shrink-0">
                    <a href="{{ route('admin.vender.index') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white shadow-xs hover:opacity-90 transition cursor-pointer">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.4"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Crear venta
                    </a>
                </div>
            </div>

            {{-- ============================================== --}}
            {{-- Tabla de comprobantes                          --}}
            {{-- ============================================== --}}
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200/80 text-left text-sm">
                        <thead class="bg-white">
                            <tr>
                                <th scope="col"
                                    class="py-3.5 pl-6 pr-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500 whitespace-nowrap">
                                    Estado
                                </th>
                                @foreach (['Fecha', 'Número', 'Comprobante', 'Cliente', 'Método de pago', 'N° operación', 'Recibido / vuelto', 'Vendedor'] as $titulo)
                                    <th scope="col"
                                        class="px-3 py-3.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500 whitespace-nowrap">
                                        {{ $titulo }}
                                    </th>
                                @endforeach
                                <th scope="col"
                                    class="py-3.5 pl-3 pr-6 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500 whitespace-nowrap">
                                    Total
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($ventas as $venta)
                                <tr class="odd:bg-slate-50/70 even:bg-white hover:bg-slate-100/70 transition-colors">

                                    {{-- Estado: válida / anulada --}}
                                    <td class="whitespace-nowrap py-3.5 pl-6 pr-3 text-[13px]">
                                        <span class="inline-flex items-center gap-2">
                                            <span
                                                class="h-2.5 w-2.5 shrink-0 rounded-full {{ $venta->estado ? 'bg-emerald-500' : 'bg-red-400' }}"></span>
                                            <span class="{{ $venta->estado ? 'text-slate-700' : 'text-red-600' }}">
                                                {{ $venta->estado ? 'Válida' : 'Anulada' }}
                                            </span>
                                        </span>
                                    </td>

                                    {{-- Fecha --}}
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px] text-slate-700 tabular-nums">
                                        {{ $venta->created_at?->format('d-m-Y H:i') }}
                                    </td>

                                    {{-- Número de comprobante --}}
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px]">
                                        <span
                                            class="inline-flex items-center rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-xs font-semibold text-slate-600 tabular-nums">
                                            {{ $venta->numero }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px]">
                                        <a href="{{ route('admin.ventas.show', $venta) }}"
                                            class="font-semibold text-primary hover:underline">
                                            Abrir / imprimir
                                        </a>
                                    </td>

                                    {{-- Cliente (null = público general) --}}
                                    <td class="px-3 py-3.5 text-[13px] max-w-sm truncate">
                                        @if ($venta->cliente_nombre || $venta->cliente)
                                            <span class="font-medium text-primary">{{ $venta->cliente_nombre ?? $venta->cliente->name }}</span>
                                        @else
                                            <span class="text-slate-400">Público general</span>
                                        @endif
                                    </td>

                                    {{-- Método de pago: FK del punto de venta, o texto guardado por cotizaciones --}}
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px] text-slate-600">
                                        {{ $venta->metodoPago?->nombre ?? $venta->metodo_pago ?? '—' }}
                                    </td>

                                    {{-- Datos de la operación y el efectivo recibido --}}
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px] text-slate-600">
                                        {{ $venta->numero_operacion ?? '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px] text-slate-600">
                                        @if ($venta->monto_recibido !== null)
                                            <span class="block">S/ {{ number_format((float) $venta->monto_recibido, 2) }}</span>
                                            <span class="block text-xs text-slate-400">
                                                Vuelto: S/ {{ number_format((float) $venta->vuelto, 2) }}
                                            </span>
                                        @else
                                            —
                                        @endif
                                    </td>

                                    {{-- Vendedor --}}
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px] text-slate-600">
                                        {{ $venta->vendedor?->name ?? '—' }}
                                    </td>

                                    {{-- Total --}}
                                    <td
                                        class="whitespace-nowrap py-3.5 pl-3 pr-6 text-right text-[13px] font-semibold tabular-nums {{ $venta->estado ? 'text-slate-900' : 'text-slate-400 line-through' }}">
                                        S/ {{ number_format((float) $venta->total, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-6 py-16 text-center text-sm text-slate-400">
                                        @if ($buscar !== '')
                                            No se encontraron ventas para «{{ $buscar }}».
                                        @else
                                            No hay ventas registradas en este periodo.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pie de la tabla: conteo + paginación --}}
                @if ($ventas->total() > 0)
                    <div
                        class="flex flex-col gap-3 border-t border-slate-200/80 bg-slate-50/60 px-6 py-3.5 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs text-slate-500">
                            Mostrando
                            <span class="font-semibold text-slate-700">{{ $ventas->firstItem() }}</span>–<span
                                class="font-semibold text-slate-700">{{ $ventas->lastItem() }}</span>
                            de <span class="font-semibold text-slate-700">{{ $ventas->total() }}</span> ventas
                        </p>

                        @if ($ventas->hasPages())
                            <div class="[&_nav]:m-0!">
                                {{ $ventas->onEachSide(1)->links() }}
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
