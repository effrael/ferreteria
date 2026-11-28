@php
    $campos = [
        ['name' => 'nombre', 'label' => 'Nombre del negocio', 'required' => true, 'placeholder' => 'Ej. Ferretería El Constructor', 'attrs' => 'autofocus'],
        ['name' => 'ruc', 'label' => 'RUC', 'placeholder' => '20123456789', 'attrs' => 'maxlength=11 inputmode=numeric'],
        ['name' => 'telefono', 'label' => 'Teléfono', 'type' => 'tel', 'placeholder' => '987 654 321'],
        ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'placeholder' => 'contacto@negocio.com'],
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
                value="{{ old($c['name'], $negocio->{$c['name']}) }}"
                placeholder="{{ $c['placeholder'] ?? '' }}" {!! $c['attrs'] ?? '' !!}
                class="{{ $clases($c['name']) }}">
            @error($c['name'])
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    @endforeach
</div>

<div>
    <label for="direccion" class="block text-sm font-medium text-slate-700 mb-1">Dirección</label>
    <input type="text" id="direccion" name="direccion" value="{{ old('direccion', $negocio->direccion) }}"
        placeholder="Av. Los Próceres 123, San Juan de Lurigancho" class="{{ $clases('direccion') }}">
    @error('direccion')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

{{-- Suscripción: la fecha de fin se calcula sola (aquí solo se muestra la vista previa) --}}
<div class="pt-5 border-t border-slate-100 space-y-4"
    x-data="{
        tipo: {{ Js::from(old('tipo_suscripcion', $negocio->tipo_suscripcion ?? 'mensual')) }},
        inicio: {{ Js::from(old('suscripcion_inicio', $negocio->suscripcion_inicio?->format('Y-m-d') ?? today()->format('Y-m-d'))) }},
        get fin() {
            if (!this.inicio) return '—';
            const [a, m, d] = this.inicio.split('-').map(Number);
            const meses = this.tipo === 'anual' ? 12 : 1;
            const ultimoDia = new Date(a, m - 1 + meses + 1, 0).getDate();
            const f = new Date(a, m - 1 + meses, Math.min(d, ultimoDia));
            f.setDate(f.getDate() - 1);
            return f.toLocaleDateString('es-PE', { day: '2-digit', month: '2-digit', year: 'numeric' });
        },
    }">
    <div>
        <h3 class="text-sm font-bold text-slate-800">Suscripción</h3>
        <p class="text-xs text-slate-500">La fecha de fin se calcula automáticamente según el tipo.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div>
            <label for="tipo_suscripcion" class="block text-sm font-medium text-slate-700 mb-1">Tipo <span class="text-red-500">*</span></label>
            <select id="tipo_suscripcion" name="tipo_suscripcion" x-model="tipo" class="{{ $clases('tipo_suscripcion') }}">
                @foreach (\App\Models\Negocio::TIPOS_SUSCRIPCION as $valor => $texto)
                    <option value="{{ $valor }}">{{ $texto }}</option>
                @endforeach
            </select>
            @error('tipo_suscripcion') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="suscripcion_inicio" class="block text-sm font-medium text-slate-700 mb-1">Inicia <span class="text-red-500">*</span></label>
            <input type="date" id="suscripcion_inicio" name="suscripcion_inicio" x-model="inicio" class="{{ $clases('suscripcion_inicio') }}">
            @error('suscripcion_inicio') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <span class="block text-sm font-medium text-slate-700 mb-1">Termina</span>
            <p class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm font-semibold text-slate-700" x-text="fin"></p>
        </div>
    </div>
</div>

<div>
    <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
        <input type="hidden" name="estado" value="0">
        <input type="checkbox" name="estado" value="1" @checked(old('estado', $negocio->estado))
            class="rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]">
        Negocio activo <span class="text-xs text-slate-400">(si está inactivo, su personal no puede iniciar sesión)</span>
    </label>
</div>

@if ($conAdministrador ?? false)
    <div class="pt-5 border-t border-slate-100 space-y-5">
        <div>
            <h3 class="text-sm font-bold text-slate-800">Administrador del negocio</h3>
            <p class="text-xs text-slate-500">Con esta cuenta el negocio entra al sistema y registra a su personal.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="admin_nombre" class="block text-sm font-medium text-slate-700 mb-1">Nombre <span class="text-red-500">*</span></label>
                <input type="text" id="admin_nombre" name="admin_nombre" value="{{ old('admin_nombre') }}" class="{{ $clases('admin_nombre') }}">
                @error('admin_nombre') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="admin_email" class="block text-sm font-medium text-slate-700 mb-1">Correo (usuario) <span class="text-red-500">*</span></label>
                <input type="email" id="admin_email" name="admin_email" value="{{ old('admin_email') }}" class="{{ $clases('admin_email') }}">
                @error('admin_email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="admin_password" class="block text-sm font-medium text-slate-700 mb-1">Contraseña <span class="text-red-500">*</span></label>
                <input type="password" id="admin_password" name="admin_password" autocomplete="new-password" class="{{ $clases('admin_password') }}">
                @error('admin_password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="admin_password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirmar contraseña <span class="text-red-500">*</span></label>
                <input type="password" id="admin_password_confirmation" name="admin_password_confirmation" autocomplete="new-password" class="{{ $clases('admin_password') }}">
            </div>
        </div>
    </div>
@endif

<div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
    <a href="{{ $negocio->exists ? route('admin.negocios.show', $negocio) : route('admin.negocios.index') }}"
        class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
        Cancelar
    </a>
    <button type="submit"
        class="rounded-lg bg-[var(--color-primary)] px-5 py-2 text-sm font-semibold text-white shadow-xs hover:opacity-90 transition cursor-pointer">
        {{ $textoBoton }}
    </button>
</div>
