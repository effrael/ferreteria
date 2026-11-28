{{-- Etiqueta de color según el estado de la solicitud. Recibe $estado. --}}
@php
    $estilos = [
        'pendiente' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'aprobada' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'rechazada' => 'bg-slate-100 text-slate-600 ring-slate-200',
    ];
@endphp
<span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $estilos[$estado] ?? $estilos['rechazada'] }}">
    {{ ucfirst($estado) }}
</span>
