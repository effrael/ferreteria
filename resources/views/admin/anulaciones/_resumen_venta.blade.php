{{-- Resumen de la venta y sus productos. Recibe $venta. --}}
<div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
        <div>
            <p class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Comprobante</p>
            <a href="{{ route('admin.ventas.show', $venta) }}" class="font-semibold text-[var(--color-primary)] hover:underline">{{ $venta->numero }}</a>
        </div>
        <div>
            <p class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Fecha</p>
            <p class="text-slate-700">{{ $venta->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <div>
            <p class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Cliente</p>
            <p class="text-slate-700">{{ $venta->cliente?->name ?? $venta->cliente_nombre ?? 'Público general' }}</p>
        </div>
        <div>
            <p class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Vendedor</p>
            <p class="text-slate-700">{{ $venta->vendedor?->name ?? '—' }}</p>
        </div>
    </div>

    <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
        <thead>
            <tr>
                <th class="py-3 pl-6 pr-3 text-[11px] font-semibold tracking-wider text-slate-500">Producto</th>
                <th class="px-3 py-3 text-[11px] font-semibold tracking-wider text-slate-500 text-right">Cantidad</th>
                <th class="px-3 py-3 text-[11px] font-semibold tracking-wider text-slate-500 text-right">Precio</th>
                <th class="py-3 pl-3 pr-6 text-[11px] font-semibold tracking-wider text-slate-500 text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($venta->detalles as $detalle)
                <tr class="odd:bg-slate-50/70">
                    <td class="py-3 pl-6 pr-3 text-[13px] text-slate-800">{{ $detalle->producto?->nombre ?? 'Producto eliminado' }}</td>
                    <td class="px-3 py-3 text-[13px] text-slate-700 text-right tabular-nums">{{ $detalle->cantidad }}</td>
                    <td class="px-3 py-3 text-[13px] text-slate-700 text-right tabular-nums">S/ {{ number_format((float) $detalle->precio, 2) }}</td>
                    <td class="py-3 pl-3 pr-6 text-[13px] text-slate-800 text-right tabular-nums">S/ {{ number_format((float) $detalle->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="border-t border-slate-200">
                <td colspan="3" class="py-3 pl-6 pr-3 text-right text-sm font-semibold text-slate-600">Total</td>
                <td class="py-3 pl-3 pr-6 text-right text-sm font-bold text-slate-900 tabular-nums">S/ {{ number_format((float) $venta->total, 2) }}</td>
            </tr>
        </tfoot>
    </table>
</div>
