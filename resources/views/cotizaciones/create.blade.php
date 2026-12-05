<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.cotizaciones.index') }}" class="text-slate-600 hover:text-slate-900 transition">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">{{ __('Cotizaciones') }}</h2>
        </div>
    </x-slot>

    @php
        // Si el servidor rechazó el formulario (p. ej. por stock), se reconstruye el carrito
        // con lo que el usuario había enviado, para que no tenga que agregarlo todo de nuevo.
        $itemsCarrito = $itemsIniciales;
        if (is_array(old('items'))) {
            $porId = $productos->keyBy('id');
            $itemsCarrito = collect(old('items'))
                ->filter(fn ($i) => $porId->has((int) ($i['producto_id'] ?? 0)))
                ->map(fn ($i) => [
                    'producto_id' => (int) $i['producto_id'],
                    'nombre' => $porId[(int) $i['producto_id']]->nombre,
                    'precio' => (float) $porId[(int) $i['producto_id']]->precioventa,
                    'cantidad' => max(1, (int) ($i['cantidad'] ?? 1)),
                    'stock' => (int) $porId[(int) $i['producto_id']]->stock,
                ])->values();
        }
    @endphp

    <div class="py-6">
        <form method="POST" action="{{ $cotizacion ? route('admin.cotizaciones.update', $cotizacion) : route('admin.cotizaciones.store') }}"
            x-data="cotizador({{ Js::from($productos) }}, {{ Js::from($itemsCarrito) }})"
            class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            @csrf
            @if ($cotizacion)
                @method('PUT')
            @endif

            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-[var(--color-primary)]">Vendedor</p>
                <h1 class="text-2xl font-bold text-slate-900">{{ $cotizacion ? 'Editar cotización' : 'Generar cotización' }}</h1>
                <p class="text-sm text-slate-500">Prepara una propuesta de precios para tu cliente. No se cobra ni se descuenta stock. · {{ $codigo }}</p>
            </div>

            @include('cotizaciones._alertas')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">

                {{-- ============ COLUMNA IZQUIERDA ============ --}}
                <div class="lg:col-span-2 space-y-5">

                    {{-- 01. Información del cliente --}}
                    <section class="rounded-xl border border-slate-200 bg-white p-5 space-y-4"
                        x-data="{
                            clientes: {{ Js::from($clientes) }},
                            clienteId: '{{ old('cliente_id') }}',
                            documento: {{ Js::from(old('cliente_documento', $cotizacion?->cliente_documento ?? '')) }},
                            nombre: {{ Js::from(old('cliente_nombre', $cotizacion && $cotizacion->cliente_nombre !== 'Público general' ? $cotizacion->cliente_nombre : '')) }},
                            contacto: {{ Js::from(old('cliente_contacto', $cotizacion?->cliente_contacto ?? '')) }},
                            elegirCliente() {
                                const c = this.clientes.find(x => x.id == this.clienteId);
                                this.nombre = c ? c.name : '';
                                this.documento = c ? (c.documento ?? '') : '';
                                this.contacto = c ? (c.email ?? '') : '';
                            },
                        }">
                        <div>
                            <h3 class="text-sm font-bold text-slate-800">01. Información del cliente</h3>
                            <p class="text-xs text-slate-400">Elige un cliente registrado, escribe sus datos o déjalo como público general.</p>
                        </div>

                        {{-- Clientes registrados: usuarios con rol cliente y activos --}}
                        <div>
                            <label for="cliente_id" class="block text-xs font-medium text-slate-600 mb-1">Cliente</label>
                            <select id="cliente_id" name="cliente_id" x-model="clienteId" @change="elegirCliente()"
                                class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700">
                                <option value="">Público general / escribir datos manualmente</option>
                                <template x-for="c in clientes" :key="c.id">
                                    <option :value="c.id" x-text="c.name" :selected="c.id == clienteId"></option>
                                </template>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">DNI / RUC</label>
                                <input type="text" name="cliente_documento" maxlength="20" x-model="documento"
                                    class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-slate-600 mb-1">Nombre o razón social</label>
                                <input type="text" name="cliente_nombre" maxlength="150" x-model="nombre"
                                    :readonly="clienteId !== ''"
                                    :class="clienteId !== '' ? 'bg-slate-50 text-slate-500' : 'text-slate-700'"
                                    class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Información de contacto</label>
                            <input type="text" name="cliente_contacto" maxlength="150" x-model="contacto"
                                placeholder="Teléfono o correo electrónico"
                                class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 placeholder-slate-400">
                        </div>
                    </section>

                    {{-- 02. Agregar productos --}}
                    <section class="rounded-xl border border-slate-200 bg-white p-5 space-y-4">
                        <h3 class="text-sm font-bold text-slate-800">02. Agregar productos</h3>

                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Buscar por código o nombre</label>
                            <input type="text" x-model="busqueda" placeholder="Ej. martillo o MAR-001"
                                @keydown.enter.prevent="agregar()"
                                class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 placeholder-slate-400">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-slate-600 mb-1">Producto</label>
                                <select x-model="seleccionado"
                                    class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700">
                                    <template x-for="p in filtrados" :key="p.id">
                                        <option :value="p.id" x-text="p.stock > 0 ? p.nombre : p.nombre + ' (agotado)'"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Cantidad solicitada</label>
                                <input type="number" min="1" :max="disponible" x-model.number="cantidad"
                                    :class="excede ? 'border-red-400 bg-red-50 text-red-700' : 'border-slate-200 text-slate-700'"
                                    class="w-full rounded-lg border px-3 py-2 text-sm">
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <p class="text-xs text-slate-500" x-show="actual">
                                S/ <span x-text="actual ? parseFloat(actual.precioventa).toFixed(2) : ''"></span> / unidad ·
                                <template x-if="actual && actual.stock > 0">
                                    <span>Stock actual: <span x-text="actual.stock"></span>
                                        <span x-show="enCarrito > 0" x-text="'(' + enCarrito + ' ya en la cotización)'"></span>
                                    </span>
                                </template>
                                <template x-if="actual && actual.stock <= 0">
                                    <span class="font-semibold text-red-600">Stock agotado</span>
                                </template>
                            </p>
                            <p class="text-xs text-slate-400" x-show="!actual">No hay productos que coincidan.</p>

                            <button type="button" @click="agregar()" :disabled="!actual || disponible < 1 || excede"
                                class="shrink-0 rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90 disabled:opacity-40">
                                + Agregar producto
                            </button>
                        </div>
                        <p x-show="actual && excede" class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-700"
                            x-text="disponible > 0
                                ? 'No se dispone del stock: solo puedes agregar ' + disponible + ' unidad(es) más de ' + actual.nombre + '.'
                                : (actual && actual.stock > 0 ? 'Ya agregaste todo el stock disponible de ' + actual.nombre + '.' : 'Stock agotado: no se puede cotizar ' + (actual ? actual.nombre : '') + '.')"></p>
                        <p class="text-[11px] text-slate-400">Precios unitarios sin IGV. El impuesto se agrega solo en el resumen.</p>
                    </section>

                    {{-- Productos seleccionados --}}
                    <section class="rounded-xl border border-slate-200 bg-white p-5">
                        <h3 class="text-sm font-bold text-slate-800 mb-3">Productos seleccionados</h3>

                        <p x-show="items.length === 0" class="py-6 text-center text-sm text-slate-400">
                            Todavía no agregaste productos.
                        </p>

                        <div x-show="items.length > 0" class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="text-left text-xs uppercase text-slate-500">
                                    <tr>
                                        <th class="py-2">Producto</th>
                                        <th class="py-2 text-right">Cant.</th>
                                        <th class="py-2 text-right">Disponible</th>
                                        <th class="py-2 text-right">P. unitario</th>
                                        <th class="py-2 text-right">Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <template x-for="(it, i) in items" :key="it.producto_id">
                                        <tr :class="it.cantidad > it.stock ? 'bg-red-50' : ''">
                                            <td class="py-2 font-medium text-slate-800">
                                                <span x-text="it.nombre"></span>
                                                <span x-show="it.cantidad > it.stock" class="block text-xs font-semibold text-red-600"
                                                    x-text="it.stock > 0 ? 'No se dispone del stock (' + it.stock + ' disponibles)' : 'Stock agotado'"></span>
                                            </td>
                                            <td class="py-2 text-right" :class="it.cantidad > it.stock ? 'font-semibold text-red-600' : ''" x-text="it.cantidad"></td>
                                            <td class="py-2 text-right text-slate-500" x-text="it.stock"></td>
                                            <td class="py-2 text-right" x-text="'S/ ' + it.precio.toFixed(2)"></td>
                                            <td class="py-2 text-right" x-text="'S/ ' + (it.precio * it.cantidad).toFixed(2)"></td>
                                            <td class="py-2 text-right">
                                                <button type="button" @click="quitar(i)" class="text-xs text-red-600 hover:underline">Quitar</button>
                                                {{-- Estos inputs ocultos son los que viajan al servidor --}}
                                                <input type="hidden" :name="`items[${i}][producto_id]`" :value="it.producto_id">
                                                <input type="hidden" :name="`items[${i}][cantidad]`" :value="it.cantidad">
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>

                {{-- ============ COLUMNA DERECHA: RESUMEN ============ --}}
                <aside class="rounded-xl border border-slate-200 bg-white p-5 space-y-4 lg:sticky lg:top-20">
                    <h3 class="text-sm font-bold text-slate-800">Resumen de cotización</h3>

                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-slate-500">Subtotal</dt><dd x-text="'S/ ' + subtotal.toFixed(2)"></dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">IGV (18 %)</dt><dd x-text="'S/ ' + igv.toFixed(2)"></dd></div>
                        <div class="flex justify-between border-t border-slate-200 pt-3 text-base font-bold">
                            <dt>Total</dt>
                            <dd class="text-[var(--color-primary)]" x-text="'S/ ' + total.toFixed(2)"></dd>
                        </div>
                    </dl>

                    <p class="text-[11px] text-slate-400">IGV: 18 % sobre el subtotal de productos.</p>

                    <div class="space-y-2">
                        <p x-show="hayFaltantes" class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-700">
                            Hay productos que superan el stock disponible. Quítalos o ajusta la cotización para poder guardarla.
                        </p>
                        <button type="submit" :disabled="items.length === 0 || hayFaltantes"
                            class="w-full rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90 disabled:opacity-40">
                            {{ $cotizacion ? 'Guardar cambios' : 'Guardar cotización' }}
                        </button>
                        <a href="{{ $cotizacion ? route('admin.cotizaciones.show', $cotizacion) : route('admin.cotizaciones.index') }}" class="block text-center text-xs text-slate-400 hover:text-slate-600">Cancelar</a>
                    </div>
                </aside>
            </div>
        </form>
    </div>

    <script>
        function cotizador(productos, itemsIniciales) {
            return {
                productos: productos,
                busqueda: '',
                seleccionado: '',
                cantidad: 1,
                items: itemsIniciales || [],
                descuento: 0,
                envio: 0,

                init() {
                    this.seleccionado = this.filtrados[0] ? this.filtrados[0].id : '';
                    // Al escribir en el buscador, se selecciona el primer resultado.
                    this.$watch('busqueda', () => {
                        this.seleccionado = this.filtrados[0] ? this.filtrados[0].id : '';
                    });
                },

                get filtrados() {
                    const q = this.busqueda.toLowerCase().trim();
                    return this.productos.filter(p =>
                        q === '' ||
                        (p.nombre && p.nombre.toLowerCase().includes(q)) ||
                        (p.codigo && p.codigo.toLowerCase().includes(q))
                    );
                },

                get actual() {
                    return this.productos.find(p => p.id == this.seleccionado) || null;
                },

                // Unidades de este producto que ya están en la cotización.
                get enCarrito() {
                    const ya = this.actual ? this.items.find(i => i.producto_id === this.actual.id) : null;
                    return ya ? ya.cantidad : 0;
                },

                // Lo que todavía se puede agregar del producto seleccionado.
                get disponible() {
                    return this.actual ? Math.max(this.actual.stock - this.enCarrito, 0) : 0;
                },

                get excede() {
                    return !!this.actual && ((parseInt(this.cantidad) || 0) > this.disponible || this.disponible < 1);
                },

                get hayFaltantes() {
                    return this.items.some(i => i.cantidad > i.stock);
                },

                agregar() {
                    const p = this.actual;
                    const cant = parseInt(this.cantidad) || 0;
                    if (!p || cant < 1 || cant > this.disponible) return;

                    const ya = this.items.find(i => i.producto_id === p.id);
                    if (ya) {
                        ya.cantidad += cant;
                    } else {
                        this.items.push({
                            producto_id: p.id,
                            nombre: p.nombre,
                            precio: parseFloat(p.precioventa),
                            cantidad: cant,
                            stock: p.stock,
                        });
                    }
                    this.cantidad = 1;
                },

                quitar(i) { this.items.splice(i, 1); },

                get subtotal() { return this.items.reduce((s, i) => s + i.precio * i.cantidad, 0); },
                get desc() { return Math.min(Math.max(Number(this.descuento) || 0, 0), this.subtotal); },
                get env() { return Math.max(Number(this.envio) || 0, 0); },
                get igv() { return (this.subtotal - this.desc) * 0.18; },
                get total() { return this.subtotal - this.desc + this.env + this.igv; },
            };
        }
    </script>
</x-app-layout>
