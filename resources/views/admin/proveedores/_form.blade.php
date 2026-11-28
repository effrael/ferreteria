@php
    $campos = [
        ['name' => 'ruc', 'label' => 'RUC', 'required' => true, 'placeholder' => '20123456789', 'attrs' => 'maxlength=11 inputmode=numeric autofocus'],
        ['name' => 'razon_social', 'label' => 'Razón social', 'required' => true, 'placeholder' => 'Ej. Distribuidora Lima S.A.C.'],
        ['name' => 'contacto', 'label' => 'Persona de contacto', 'placeholder' => 'Ej. Juan Pérez'],
        ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'placeholder' => 'ventas@proveedor.com'],
        ['name' => 'telefono', 'label' => 'Teléfono', 'type' => 'tel', 'placeholder' => '987 654 321'],
        ['name' => 'direccion', 'label' => 'Dirección'],
    ];
    $clases = fn ($campo) => 'w-full rounded-lg border px-3 py-2 text-sm text-slate-700 focus:border-[var(--color-primary)] focus:ring-1 focus:ring-[var(--color-primary)] focus:outline-none '
        . ($errors->has($campo) ? 'border-red-500' : 'border-slate-200');
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    @foreach ($campos as $c)
        <div>
            <label for="{{ $c['name'] }}" class="block text-sm font-medium text-slate-700 mb-1">
                {{ $c['label'] }} @if ($c['required'] ?? false)<span class="text-red-500">*</span>@endif
            </label>
            <input type="{{ $c['type'] ?? 'text' }}" id="{{ $c['name'] }}" name="{{ $c['name'] }}"
                value="{{ old($c['name'], $proveedor->{$c['name']}) }}"
                placeholder="{{ $c['placeholder'] ?? '' }}" {!! $c['attrs'] ?? '' !!}
                class="{{ $clases($c['name']) }}">
            @error($c['name'])
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    @endforeach
</div>

<div>
    <label for="descripcion" class="block text-sm font-medium text-slate-700 mb-1">Descripción</label>
    <textarea id="descripcion" name="descripcion" rows="3"
        placeholder="Qué productos o servicios ofrece este proveedor"
        class="{{ $clases('descripcion') }}">{{ old('descripcion', $proveedor->descripcion) }}</textarea>
    @error('descripcion')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
        <input type="hidden" name="estado" value="0">
        <input type="checkbox" name="estado" value="1" @checked(old('estado', $proveedor->estado))
            class="rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]">
        Proveedor activo
    </label>
</div>

<div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
    <a href="{{ route('admin.proveedores.index') }}"
        class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
        Cancelar
    </a>
    <button type="submit"
        class="rounded-lg bg-[var(--color-primary)] px-5 py-2 text-sm font-semibold text-white shadow-xs hover:opacity-90 transition cursor-pointer">
        {{ $textoBoton }}
    </button>
</div>
