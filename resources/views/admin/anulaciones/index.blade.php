{{-- Proceso secundario, paso 2: bandeja de solicitudes de anulación (administrador). --}}
<x-app-layout>
    <x-slot name="header">
        {{ __('Anulaciones de ventas') }}
    </x-slot>

    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @if (session('success'))
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Filtro por estado --}}
            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                @foreach ($filtros as $clave => $etiqueta)
                    <a href="{{ route('admin.anulaciones.index', $clave === 'pendiente' ? [] : ['estado' => $clave]) }}"
                        @class([
                            'shrink-0 rounded-full border px-4 py-1.5 text-xs transition',
                            'bg-primary/10 border-primary/30 text-primary font-semibold' => $filtro === $clave,
                            'bg-white border-slate-200 text-slate-600 hover:bg-slate-50' => $filtro !== $clave,
                        ])>
                        {{ $etiqueta }}
                        @if ($clave === 'pendiente' && $pendientes > 0)
                            <span class="ml-1 rounded-full bg-amber-500 px-1.5 text-[10px] font-bold text-white">{{ $pendientes }}</span>
                        @endif
                    </a>
                @endforeach
            </div>

            <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200/80 text-left text-sm">
                        <thead class="bg-white">
                            <tr>
                                <th class="py-3.5 pl-6 pr-3 text-[11px] font-semibold tracking-wider text-slate-500 whitespace-nowrap">N°</th>
                                <th class="px-3 py-3.5 text-[11px] font-semibold tracking-wider text-slate-500 whitespace-nowrap">Comprobante</th>
                                <th class="px-3 py-3.5 text-[11px] font-semibold tracking-wider text-slate-500 whitespace-nowrap">Cliente</th>
                                <th class="px-3 py-3.5 text-[11px] font-semibold tracking-wider text-slate-500 whitespace-nowrap text-right">Total</th>
                                <th class="px-3 py-3.5 text-[11px] font-semibold tracking-wider text-slate-500 whitespace-nowrap">Solicitado por</th>
                                <th class="px-3 py-3.5 text-[11px] font-semibold tracking-wider text-slate-500 whitespace-nowrap">Motivo</th>
                                <th class="px-3 py-3.5 text-[11px] font-semibold tracking-wider text-slate-500 whitespace-nowrap">Fecha</th>
                                <th class="px-3 py-3.5 text-[11px] font-semibold tracking-wider text-slate-500 whitespace-nowrap">Estado</th>
                                <th class="relative py-3.5 pl-3 pr-6 text-right"><span class="sr-only">Acciones</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($solicitudes as $item)
                                <tr class="odd:bg-slate-50/70 even:bg-white hover:bg-slate-100/70 transition-colors">
                                    <td class="whitespace-nowrap py-3.5 pl-6 pr-3 text-[13px] text-slate-700">{{ $solicitudes->firstItem() + $loop->index }}</td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px] font-medium text-slate-800">{{ $item->venta->numero }}</td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px] text-slate-600">{{ $item->venta->cliente?->name ?? $item->venta->cliente_nombre ?? 'Público general' }}</td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px] text-slate-800 text-right tabular-nums">S/ {{ number_format((float) $item->venta->total, 2) }}</td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px] text-slate-600">{{ $item->solicitante->name }}</td>
                                    <td class="px-3 py-3.5 text-[13px] text-slate-600 max-w-xs"><p class="line-clamp-2">{{ $item->motivo }}</p></td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px] text-slate-600">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px]">@include('admin.anulaciones._estado', ['estado' => $item->estado])</td>
                                    <td class="whitespace-nowrap py-3.5 pl-3 pr-6 text-right">
                                        <a href="{{ route('admin.anulaciones.show', $item) }}"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-[var(--color-primary)] hover:bg-slate-200/70 transition">
                                            {{ $item->estaPendiente() ? 'Revisar' : 'Ver' }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-16 text-center text-sm text-slate-400">
                                        {{ $filtro === 'pendiente' ? 'No hay solicitudes pendientes.' : 'No hay solicitudes en este estado.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($solicitudes->hasPages())
                    <div class="border-t border-slate-200/80 bg-slate-50/60 px-6 py-3.5 [&_nav]:m-0!">
                        {{ $solicitudes->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
