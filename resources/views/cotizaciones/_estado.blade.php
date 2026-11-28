{{-- Estado de una cotización. Uso: @include('cotizaciones._estado', ['cotizacion' => $c]) --}}
@if (! $cotizacion->esEditable())
    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">Convertida en venta</span>
@elseif ($cotizacion->estaVigente())
    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Vigente</span>
@else
    <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700">Vencida</span>
@endif
