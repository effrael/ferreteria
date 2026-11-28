{{-- Estado de la suscripción. Uso: @include('admin.negocios._suscripcion', ['negocio' => $item]) --}}
@php
    $estadoSus = $negocio->estadoSuscripcion();
    $dias = $negocio->diasRestantes();
@endphp
@if ($estadoSus === 'vigente')
    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700">Vigente</span>
@elseif ($estadoSus === 'por_vencer')
    <span class="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700">
        {{ $dias === 0 ? 'Vence hoy' : 'Vence en ' . $dias . ($dias === 1 ? ' día' : ' días') }}
    </span>
@else
    <span class="inline-flex items-center rounded-full bg-red-50 px-2 py-0.5 text-xs font-medium text-red-700">Vencida</span>
@endif
