{{--
    Espacio reservado para una imagen que todavía no está.
    Uso: <x-imagen-pendiente texto="Captura del punto de venta" detalle="1600 × 1000 px" class="aspect-[16/10]" />
    Cuando tengas la imagen, reemplaza este componente por un <img>.
--}}
@props(['texto', 'detalle' => null])

<div {{ $attributes->merge(['class' => 'flex w-full flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-primary/25 bg-white/70 p-6 text-center']) }}
    role="img" aria-label="Imagen pendiente: {{ $texto }}">
    <svg class="h-8 w-8 text-primary/40" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
    </svg>
    <p class="text-[11px] font-bold uppercase tracking-wider text-primary/60">Imagen aquí</p>
    <p class="max-w-xs text-sm font-semibold text-slate-600">{{ $texto }}</p>
    @if ($detalle)
        <p class="text-xs text-slate-400">{{ $detalle }}</p>
    @endif
</div>
