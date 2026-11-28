{{-- Proceso secundario, paso 1: el vendedor solicita anular una venta. --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Solicitar anulación de {{ $venta->numero }}
            </h2>
            <a href="{{ route('admin.ventas.show', $venta) }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                ← Volver a la venta
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @include('admin.anulaciones._resumen_venta', ['venta' => $venta])

            <div class="rounded-lg bg-sky-50 border border-sky-200 px-4 py-3 text-sm text-sky-800">
                Un administrador revisará tu solicitud. Si la aprueba, la venta quedará <strong>anulada</strong>
                y los productos volverán al stock.
            </div>

            <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs p-6 sm:p-8">
                <form action="{{ route('admin.ventas.anulacion.store', $venta) }}" method="POST" novalidate class="space-y-5">
                    @csrf
                    <div>
                        <label for="motivo" class="block text-sm font-medium text-slate-700 mb-1">
                            Motivo de la anulación <span class="text-red-500">*</span>
                        </label>
                        <textarea id="motivo" name="motivo" rows="4" autofocus maxlength="500"
                            placeholder="Ej. El cliente devolvió el producto porque llegó dañado."
                            @class([
                                'w-full rounded-lg border px-3 py-2 text-sm text-slate-700 focus:border-[var(--color-primary)] focus:ring-1 focus:ring-[var(--color-primary)] focus:outline-none',
                                'border-red-500' => $errors->has('motivo'),
                                'border-slate-200' => ! $errors->has('motivo'),
                            ])>{{ old('motivo') }}</textarea>
                        @error('motivo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('admin.ventas.show', $venta) }}"
                            class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                            Cancelar
                        </a>
                        <button type="submit"
                            class="rounded-lg bg-red-600 px-5 py-2 text-sm font-semibold text-white shadow-xs hover:bg-red-700 transition cursor-pointer">
                            Enviar solicitud
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
