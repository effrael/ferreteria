<div x-data="{ tipoPago: @js(old('tipo', $metodosPago->tipo)) }" class="space-y-5">
<div>
    <label for="nombre" class="block text-sm font-medium text-slate-700 mb-1">
        Nombre <span class="text-red-500">*</span>
    </label>
    <input type="text" id="nombre" name="nombre"
           value="{{ old('nombre', $metodosPago->nombre) }}" autofocus
           @class([
               'w-full rounded-lg border px-3 py-2 text-sm text-slate-700 focus:border-[var(--color-primary)] focus:ring-1 focus:ring-[var(--color-primary)] focus:outline-none',
               'border-red-500' => $errors->has('nombre'),
               'border-slate-200' => ! $errors->has('nombre'),
           ])>
    @error('nombre')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <div>
        <label for="tipo" class="mb-1 block text-sm font-medium text-slate-700">Tipo de método</label>
        <select id="tipo" name="tipo" x-model="tipoPago"
            class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-[var(--color-primary)] focus:ring-1 focus:ring-[var(--color-primary)] focus:outline-none">
            <option value="">Selecciona un tipo</option>
            @foreach ([
                'efectivo' => 'Efectivo',
                'billetera' => 'Billetera digital (Yape / Plin)',
                'transferencia' => 'Transferencia',
                'tarjeta' => 'Tarjeta',
            ] as $valor => $etiqueta)
                <option value="{{ $valor }}" @selected(old('tipo', $metodosPago->tipo) === $valor)>
                    {{ $etiqueta }}
                </option>
            @endforeach
        </select>
        @error('tipo')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="numero_cuenta" class="mb-1 block text-sm font-medium text-slate-700">
            Celular / número de cuenta / CCI
        </label>
        <input type="text" id="numero_cuenta" name="numero_cuenta"
            value="{{ old('numero_cuenta', $metodosPago->numero_cuenta) }}" maxlength="100"
            placeholder="Ej. celular de Yape o CCI"
            class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-[var(--color-primary)] focus:ring-1 focus:ring-[var(--color-primary)] focus:outline-none">
        @error('numero_cuenta')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<section x-show="tipoPago === 'transferencia'" x-cloak
    class="space-y-4 rounded-xl border border-slate-200 bg-slate-50/70 p-4">
    <div>
        <h3 class="text-sm font-semibold text-slate-800">Cuentas bancarias destino</h3>
        <p class="mt-1 text-xs text-slate-500">Completa los datos de cada banco disponible en el Punto de venta. El CCI debe tener 20 dígitos.</p>
    </div>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        @foreach (['BCP', 'Interbank', 'BBVA', 'Scotiabank'] as $banco)
            <fieldset class="space-y-3 rounded-lg border border-slate-200 bg-white p-3">
                <legend class="px-1 text-xs font-bold uppercase tracking-wide text-slate-700">{{ $banco }}</legend>
                <div>
                    <label for="cuenta_{{ $loop->index }}_tipo" class="mb-1 block text-xs font-medium text-slate-600">
                        Tipo de cuenta
                    </label>
                    <select id="cuenta_{{ $loop->index }}_tipo"
                        name="cuentas_bancarias[{{ $banco }}][tipo_cuenta]"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-[var(--color-primary)] focus:ring-1 focus:ring-[var(--color-primary)] focus:outline-none">
                        <option value="">Selecciona el tipo</option>
                        <option value="corriente" @selected(old('cuentas_bancarias.'.$banco.'.tipo_cuenta', $metodosPago->cuentas_bancarias[$banco]['tipo_cuenta'] ?? '') === 'corriente')>
                            Cuenta Corriente
                        </option>
                        <option value="ahorros" @selected(old('cuentas_bancarias.'.$banco.'.tipo_cuenta', $metodosPago->cuentas_bancarias[$banco]['tipo_cuenta'] ?? '') === 'ahorros')>
                            Cuenta de Ahorros
                        </option>
                    </select>
                </div>
                <div>
                    <label for="cuenta_{{ $loop->index }}_numero" class="mb-1 block text-xs font-medium text-slate-600">
                        Número de cuenta
                    </label>
                    <input id="cuenta_{{ $loop->index }}_numero" type="text" maxlength="34"
                        name="cuentas_bancarias[{{ $banco }}][numero]"
                        value="{{ old('cuentas_bancarias.'.$banco.'.numero', $metodosPago->cuentas_bancarias[$banco]['numero'] ?? '') }}"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-[var(--color-primary)] focus:ring-1 focus:ring-[var(--color-primary)] focus:outline-none">
                </div>
                <div>
                    <label for="cuenta_{{ $loop->index }}_cci" class="mb-1 block text-xs font-medium text-slate-600">
                        CCI (20 dígitos)
                    </label>
                    <input id="cuenta_{{ $loop->index }}_cci" type="text" inputmode="numeric" maxlength="20"
                        pattern="[0-9]{20}" name="cuentas_bancarias[{{ $banco }}][cci]"
                        value="{{ old('cuentas_bancarias.'.$banco.'.cci', $metodosPago->cuentas_bancarias[$banco]['cci'] ?? '') }}"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-[var(--color-primary)] focus:ring-1 focus:ring-[var(--color-primary)] focus:outline-none">
                </div>
                <div>
                    <label for="cuenta_{{ $loop->index }}_titular" class="mb-1 block text-xs font-medium text-slate-600">
                        Titular
                    </label>
                    <input id="cuenta_{{ $loop->index }}_titular" type="text" maxlength="150"
                        name="cuentas_bancarias[{{ $banco }}][titular]"
                        value="{{ old('cuentas_bancarias.'.$banco.'.titular', $metodosPago->cuentas_bancarias[$banco]['titular'] ?? '') }}"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-[var(--color-primary)] focus:ring-1 focus:ring-[var(--color-primary)] focus:outline-none">
                </div>
            </fieldset>
        @endforeach
    </div>
</section>

<div>
    <label for="imagen_qr" class="mb-1 block text-sm font-medium text-slate-700">Imagen del QR</label>
    <input type="file" id="imagen_qr" name="imagen_qr" accept="image/jpeg,image/png,image/webp"
        class="block w-full rounded-lg border border-slate-200 bg-white text-sm text-slate-700 file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-slate-200">
    <p class="mt-1 text-xs text-slate-500">Opcional. Formatos JPG, PNG o WebP; máximo 2 MB. Úsala para Yape o Plin.</p>
    @if ($metodosPago->imagen_qr)
        <img src="{{ asset('storage/' . $metodosPago->imagen_qr) }}" alt="QR actual de {{ $metodosPago->nombre }}"
            class="mt-3 h-32 w-32 rounded-lg border border-slate-200 object-contain p-2">
    @endif
    @error('imagen_qr')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
        <input type="hidden" name="estado" value="0">
        <input type="checkbox" name="estado" value="1"
               @checked(old('estado', $metodosPago->estado))
               class="rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]">
        Método de pago activo
    </label>
</div>

<div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
    <a href="{{ route('admin.metodos-pago.index') }}"
       class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
        Cancelar
    </a>
    <button type="submit"
            class="rounded-lg bg-[var(--color-primary)] px-5 py-2 text-sm font-semibold text-white shadow-xs hover:opacity-90 transition cursor-pointer">
        {{ $textoBoton }}
    </button>
</div>
</div>