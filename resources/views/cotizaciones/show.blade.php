<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">{{ __('Cotización') }} {{ $cotizacion->codigo }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            @include('cotizaciones._alertas')

            @php
                // Solo importa mientras siga siendo una cotización (aún no se convirtió en venta).
                $revisarStock = $cotizacion->esEditable();
                $sinStock = $revisarStock
                    ? $cotizacion->detalles->filter(fn ($d) => $d->cantidad > (int) ($d->producto->stock ?? 0))
                    : collect();
            @endphp

            @if ($sinStock->isNotEmpty())
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <p class="font-semibold">No hay stock suficiente para atender esta cotización:</p>
                    <ul class="mt-1 list-disc pl-5 space-y-0.5">
                        @foreach ($sinStock as $d)
                            <li>
                                {{ $d->producto->nombre }}:
                                @if ((int) $d->producto->stock <= 0)
                                    stock agotado.
                                @else
                                    se cotizaron {{ $d->cantidad }} y solo hay {{ $d->producto->stock }} disponibles.
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-xl border border-slate-200 bg-white p-6 space-y-5">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-xs text-slate-400">Cliente</p>
                        <p class="font-semibold text-slate-800">{{ $cotizacion->cliente_nombre }}</p>
                        <p class="text-xs text-slate-500">
                            {{ $cotizacion->cliente_documento ?: 'Sin documento' }}
                            @if ($cotizacion->cliente_contacto) · {{ $cotizacion->cliente_contacto }} @endif
                        </p>
                    </div>
                    <div class="text-right text-sm text-slate-500">
                        <p>{{ $cotizacion->created_at->format('d/m/Y H:i') }}</p>
                        <p>Vendedor: {{ $cotizacion->vendedor->name }}</p>
                        <p class="mt-1">
                            @include('cotizaciones._estado')
                        </p>
                    </div>
                </div>

                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-3 py-2">Código</th>
                            <th class="px-3 py-2">Producto</th>
                            <th class="px-3 py-2 text-right">Cant.</th>
                            @if ($revisarStock)
                                <th class="px-3 py-2">Stock</th>
                            @endif
                            <th class="px-3 py-2 text-right">P. unitario</th>
                            <th class="px-3 py-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($cotizacion->detalles as $d)
                            @php $stock = (int) ($d->producto->stock ?? 0); $falta = $revisarStock && $d->cantidad > $stock; @endphp
                            <tr @class(['bg-red-50' => $falta])>
                                <td class="px-3 py-2 text-slate-500">{{ $d->producto->codigo ?? '-' }}</td>
                                <td class="px-3 py-2 font-medium text-slate-800">{{ $d->producto->nombre }}</td>
                                <td @class(['px-3 py-2 text-right', 'font-semibold text-red-600' => $falta])>{{ $d->cantidad }}</td>
                                @if ($revisarStock)
                                    <td class="px-3 py-2">
                                        @if ($stock <= 0)
                                            <span class="inline-flex rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-700">Stock agotado</span>
                                        @elseif ($falta)
                                            <span class="inline-flex rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-700">No se dispone del stock ({{ $stock }} disponibles)</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700">Disponible ({{ $stock }})</span>
                                        @endif
                                    </td>
                                @endif
                                <td class="px-3 py-2 text-right">S/ {{ number_format($d->precio, 2) }}</td>
                                <td class="px-3 py-2 text-right">S/ {{ number_format($d->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <dl class="ml-auto w-full max-w-xs space-y-1 text-sm">
                    <div class="flex justify-between"><dt class="text-slate-500">Subtotal</dt><dd>S/ {{ number_format($cotizacion->subtotal, 2) }}</dd></div>
                    @if ($cotizacion->descuento > 0)
                        <div class="flex justify-between"><dt class="text-slate-500">Descuento</dt><dd>- S/ {{ number_format($cotizacion->descuento, 2) }}</dd></div>
                    @endif
                    @if ($cotizacion->envio > 0)
                        <div class="flex justify-between"><dt class="text-slate-500">Envío</dt><dd>S/ {{ number_format($cotizacion->envio, 2) }}</dd></div>
                    @endif
                    <div class="flex justify-between"><dt class="text-slate-500">IGV (18 %)</dt><dd>S/ {{ number_format($cotizacion->igv, 2) }}</dd></div>
                    <div class="flex justify-between border-t border-slate-200 pt-2 text-base font-bold">
                        <dt>Total</dt><dd class="text-[var(--color-primary)]">S/ {{ number_format($cotizacion->total, 2) }}</dd>
                    </div>
                </dl>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.cotizaciones.index') }}"
                    class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Volver al listado</a>

                @if ($cotizacion->esEditable())
                    <a href="{{ route('admin.cotizaciones.edit', $cotizacion) }}"
                        class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Editar</a>
                @endif
                <a href="{{ route('admin.cotizaciones.imprimir', $cotizacion) }}" target="_blank"
                    class="rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">Imprimir / Descargar PDF</a>

                @if ($cotizacion->esEditable())
                    @if ($sinStock->isEmpty())
                        <a href="{{ route('admin.vender.index', ['cotizacion' => $cotizacion->id]) }}"
                            class="ml-auto inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272" />
                            </svg>
                            Registrar venta
                        </a>
                    @else
                        <span class="ml-auto inline-flex cursor-not-allowed items-center gap-2 rounded-lg bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-500"
                            title="Hay productos sin stock suficiente. Edita la cotización para poder venderla.">
                            Registrar venta (sin stock suficiente)
                        </span>
                    @endif
                @elseif ($cotizacion->venta)
                    <a href="{{ route('admin.ventas.show', $cotizacion->venta) }}"
                        class="ml-auto rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Ver venta {{ $cotizacion->venta->numero }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
