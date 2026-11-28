
<div {{ $attributes->merge(['class' => 'lg:col-span-5 xl:col-span-4 flex flex-col h-full min-h-0']) }}>

    <!-- Encabezado del carrito -->
    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
        <div class="flex items-center gap-2.5">
            <svg class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
            </svg>
            <h3 class="text-sm font-bold uppercase tracking-wide text-slate-800">Venta actual</h3>
            <span x-show="carrito.length > 0"
                class="rounded-full bg-primary/10 border border-primary/25 px-2 py-0.5 text-[11px] font-bold text-primary"
                x-text="carrito.length"></span>
        </div>

        <button type="button" x-show="carrito.length > 0" @click="carrito = []"
            class="inline-flex items-center gap-1 text-xs font-medium text-slate-400 hover:text-red-500 transition cursor-pointer">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
            Vaciar
        </button>
    </div>

    <!-- Listado de productos del carrito -->
    <div class="min-h-0 flex-1 overflow-y-auto px-4 py-3">

        <!-- Estado vacío -->
        <div x-show="carrito.length === 0" class="flex h-full flex-col items-center justify-center px-6 text-center">
            <div class="flex h-16 w-16 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-slate-300">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                </svg>
            </div>
            <p class="mt-4 text-sm font-semibold text-slate-600">Aún no hay productos</p>
            <p class="mt-1 text-xs text-slate-400">Busca o selecciona un producto para empezar la venta.</p>
        </div>

        <!-- Items -->
        <div class="space-y-2.5">
            <template x-for="(item, index) in carrito" :key="item.id">
                <div class="flex items-center gap-3 rounded-xl border border-slate-200/90 bg-white p-3 shadow-2xs">

                    <!-- Imagen circular o ícono cubo por defecto -->
                    <div class="shrink-0 flex h-11 w-11 items-center justify-center overflow-hidden rounded-full border border-slate-200 bg-slate-50">
                        <template x-if="item.imagen">
                            <img :src="'/storage/' + item.imagen" :alt="item.nombre"
                                class="h-11 w-11 rounded-full object-cover">
                        </template>
                        <template x-if="!item.imagen">
                            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                            </svg>
                        </template>
                    </div>

                    <!-- Nombre, precio unitario y unidad de medida -->
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-semibold uppercase tracking-wide text-slate-800"
                            x-text="item.nombre"></p>
                        <p class="mt-0.5 text-[11px] text-slate-500">
                            <span x-text="'S/ ' + item.precio.toFixed(2)"></span>
                            <span class="text-slate-300">·</span>
                            <span class="uppercase" x-text="item.unidad"></span>
                        </p>
                    </div>

                    <!-- Controles de cantidad -->
                    <div class="shrink-0 flex items-center gap-1 rounded-lg border border-slate-200 bg-slate-50 p-0.5">
                        <button type="button" @click="cambiarCantidad(index, -1)"
                            class="flex h-6 w-6 items-center justify-center rounded-md text-slate-600 hover:bg-white hover:text-primary transition cursor-pointer">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15" />
                            </svg>
                        </button>
                        <span class="w-7 text-center text-xs font-bold text-slate-800" x-text="item.cantidad"></span>
                        <button type="button" @click="cambiarCantidad(index, 1)" :disabled="item.cantidad >= item.stock"
                            class="flex h-6 w-6 items-center justify-center rounded-md text-slate-600 hover:bg-white hover:text-primary disabled:opacity-30 transition cursor-pointer">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </button>
                    </div>

                    <!-- Subtotal y quitar -->
                    <div class="shrink-0 w-20 text-right">
                        <p class="text-xs font-bold text-slate-900"
                            x-text="'S/ ' + (item.precio * item.cantidad).toFixed(2)"></p>
                        <button type="button" @click="eliminarItem(index)"
                            class="mt-0.5 text-[11px] font-medium text-slate-400 hover:text-red-500 transition cursor-pointer">
                            Quitar
                        </button>
                    </div>

                </div>
            </template>
        </div>
    </div>

    <!-- Totales y acción de cobro -->
    <div class="max-h-[58vh] shrink-0 overflow-y-auto border-t border-slate-100 bg-slate-50/60 px-5 py-4">

        <dl class="space-y-1.5 text-sm">
            <div class="flex items-center justify-between text-slate-600">
                <dt>Subtotal</dt>
                <dd class="font-medium" x-text="'S/ ' + subtotal.toFixed(2)"></dd>
            </div>
            <div class="flex items-center justify-between text-slate-600">
                <dt>IGV (18%)</dt>
                <dd class="font-medium" x-text="'S/ ' + igv.toFixed(2)"></dd>
            </div>
            <div class="mt-2.5 flex items-center justify-between border-t border-slate-200 pt-2.5">
                <dt class="text-sm font-bold uppercase tracking-wide text-slate-800">Total</dt>
                <dd class="text-xl font-extrabold text-primary" x-text="'S/ ' + totalVenta.toFixed(2)"></dd>
            </div>
        </dl>

        <section class="mt-4 space-y-3 rounded-xl border border-slate-200 bg-white p-3.5">
            <div>
                <label for="tipo_comprobante" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">
                    Tipo de comprobante
                </label>
                <select id="tipo_comprobante" x-model="tipoComprobante"
                    class="block w-full rounded-lg border-slate-200 bg-white text-sm text-slate-700 focus:border-primary focus:ring-primary">
                    <option value="nota_venta">Nota de Venta</option>
                    <option value="boleta">Boleta</option>
                    <option value="factura">Factura</option>
                </select>
                <p class="mt-1 text-[11px] text-slate-400" x-show="tipoComprobante === 'nota_venta'">
                    Público General por defecto.
                </p>
            </div>

            <div>
                <label for="buscar_cliente" class="mb-1.5 block text-xs font-semibold text-slate-700">
                    Buscar cliente
                </label>
                <input id="buscar_cliente" type="search" x-model="busquedaCliente"
                    placeholder="Nombre o DNI / RUC"
                    class="block w-full rounded-lg border-slate-200 text-sm text-slate-700 placeholder-slate-400 focus:border-primary focus:ring-primary">
                <div x-show="clientesFiltrados.length > 0" x-cloak
                    class="mt-1 max-h-36 overflow-y-auto rounded-lg border border-slate-200 bg-white shadow-sm">
                    <template x-for="cliente in clientesFiltrados" :key="cliente.id">
                        <button type="button" @click="seleccionarCliente(cliente)"
                            class="flex w-full items-center justify-between gap-2 px-3 py-2 text-left text-xs hover:bg-slate-50">
                            <span class="font-medium text-slate-700" x-text="cliente.name"></span>
                            <span class="text-slate-400" x-text="cliente.documento || 'Sin documento'"></span>
                        </button>
                    </template>
                </div>
                <button type="button" x-show="busquedaCliente.trim() !== '' && clientesFiltrados.length === 0"
                    @click="prepararClienteNuevo()"
                    class="mt-2 text-xs font-semibold text-primary hover:underline">
                    Registrar «<span x-text="busquedaCliente"></span>»
                </button>
                <p x-show="clienteId" class="mt-1 text-[11px] text-emerald-700">
                    Cliente seleccionado
                </p>
            </div>

            <button type="button" @click="datosClienteAbiertos = !datosClienteAbiertos"
                x-show="tipoComprobante === 'nota_venta' && !datosClienteAbiertos"
                class="text-xs font-semibold text-primary hover:underline">
                Agregar datos del cliente
            </button>

            <div x-show="tipoComprobante !== 'nota_venta' || datosClienteAbiertos" x-cloak class="space-y-3">
                <div>
                    <label for="cliente_documento" class="mb-1.5 block text-xs font-semibold text-slate-700"
                        x-text="tipoComprobante === 'factura' ? 'RUC (11 dígitos)' : tipoComprobante === 'boleta' ? 'DNI (8 dígitos)' : 'DNI / RUC'">
                    </label>
                    <input id="cliente_documento" type="text" inputmode="numeric" maxlength="11"
                        x-model="clienteDocumento" @input="clienteId = ''"
                        :required="tipoComprobante !== 'nota_venta'"
                        class="block w-full rounded-lg border-slate-200 text-sm text-slate-700 focus:border-primary focus:ring-primary">
                </div>

                <div>
                    <label for="cliente_nombre" class="mb-1.5 block text-xs font-semibold text-slate-700"
                        x-text="tipoComprobante === 'factura' ? 'Razón social' : 'Nombre del cliente'">
                    </label>
                    <input id="cliente_nombre" type="text" maxlength="150" x-model="clienteNombre"
                        @input="clienteId = ''" :required="tipoComprobante !== 'nota_venta'"
                        class="block w-full rounded-lg border-slate-200 text-sm text-slate-700 focus:border-primary focus:ring-primary">
                </div>

                <div x-show="tipoComprobante === 'factura' || clienteDireccion !== ''" x-cloak>
                    <label for="cliente_direccion" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Dirección
                    </label>
                    <input id="cliente_direccion" type="text" maxlength="255" x-model="clienteDireccion"
                        @input="clienteId = ''" :required="tipoComprobante === 'factura'"
                        class="block w-full rounded-lg border-slate-200 text-sm text-slate-700 focus:border-primary focus:ring-primary">
                </div>

                <button type="button" @click="guardarCliente()"
                    :disabled="!clienteNombre.trim() || clienteGuardando"
                    class="inline-flex w-full items-center justify-center rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50">
                    <span x-text="clienteGuardando ? 'Registrando cliente...' : 'Guardar cliente para próximas ventas'"></span>
                </button>
                <p x-show="mensajeCliente" x-text="mensajeCliente" role="status"
                    class="text-xs text-slate-600"></p>
            </div>
        </section>

        <!-- Método de pago: se llena con los métodos activos (admin > Métodos de pago) -->
        <div class="mt-4">
            <label for="metodo_pago_id" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600">
                Método de pago
            </label>
            <select id="metodo_pago_id" x-model="metodoPagoId"
                @change="alCambiarMetodoPago()"
                class="block w-full rounded-lg border-slate-200 bg-white text-sm text-slate-700 focus:border-primary focus:ring-primary">
                <option value="">Selecciona un método de pago</option>
                <template x-for="metodo in metodosPago" :key="metodo.id">
                    <option :value="metodo.id" x-text="metodo.nombre"></option>
                </template>
            </select>
            <p x-show="metodosPago.length === 0" class="mt-1.5 text-xs text-red-500">
                No hay métodos de pago activos. Registra uno en Administración.
            </p>
        </div>

        <div x-show="tipoPagoSeleccionado === 'efectivo'" x-cloak
            class="mt-3 rounded-xl border border-slate-200 bg-white p-3.5">
            <label for="monto_recibido" class="mb-1.5 block text-xs font-semibold text-slate-700">
                Monto recibido (S/)
            </label>
            <input id="monto_recibido" type="number" min="0" step="0.01" x-model.number="montoRecibido"
                class="block w-full rounded-lg border-slate-200 text-sm text-slate-700 focus:border-primary focus:ring-primary">
            <div class="mt-2 flex flex-wrap gap-1.5">
                <template x-for="monto in [10, 20, 50, 100]" :key="monto">
                    <button type="button" @click="montoRecibido = monto"
                        class="rounded-md border border-slate-200 px-2.5 py-1 text-[11px] font-medium text-slate-600 hover:border-primary/30 hover:bg-primary/5 hover:text-primary">
                        S/ <span x-text="monto"></span>
                    </button>
                </template>
                <button type="button" @click="montoRecibido = Number(totalVenta.toFixed(2))"
                    class="rounded-md border border-primary/25 bg-primary/5 px-2.5 py-1 text-[11px] font-semibold text-primary">
                    Exacto
                </button>
            </div>
            <p class="mt-2 flex items-center justify-between text-xs text-slate-500">
                <span>Vuelto</span>
                <span class="font-semibold text-slate-800" x-text="'S/ ' + vuelto.toFixed(2)"></span>
            </p>
        </div>

        <div x-show="tipoPagoSeleccionado === 'billetera'" x-cloak
            class="mt-3 rounded-xl border border-slate-200 bg-white p-3.5">
            <div class="flex flex-col space-y-3 rounded-xl border border-slate-200 bg-slate-50/70 p-3.5">
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Monto exacto a pagar</p>
                        <p class="mt-1 text-2xl font-bold tracking-tight text-slate-900"
                            x-text="'S/ ' + totalVenta.toFixed(2)"></p>
                    </div>
                    <button type="button" @click="qrAmpliado = true"
                        class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75h6v6h-6v-6zm10.5 0h6v6h-6v-6zm-10.5 10.5h6v6h-6v-6zm10.5 0h6v6h-6v-6z" />
                        </svg>
                        Ampliar QR
                    </button>
                </div>

                <div class="mx-auto flex h-40 w-40 items-center justify-center rounded-xl border-2 bg-white p-2"
                        :class="esYape ? 'border-violet-300' : 'border-teal-300'">
                    <template x-if="metodoPagoSeleccionado?.imagen_qr">
                        <img :src="metodoPagoSeleccionado.imagen_qr"
                            :alt="'QR de ' + metodoPagoSeleccionado.nombre"
                            class="h-full w-full rounded-lg object-contain">
                    </template>
                    <img x-show="!metodoPagoSeleccionado?.imagen_qr"
                        src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=FERRETERIA-EJJ-PAGO"
                        alt="QR de pago" class="w-36 h-36 mx-auto rounded-lg">
                </div>

                <div class="w-full rounded-lg border border-slate-200 bg-white p-3">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">
                        Número de celular
                    </p>
                    <div class="mt-1 flex items-center gap-2">
                        <p class="min-w-0 flex-1 whitespace-nowrap text-sm font-semibold text-slate-800"
                            x-text="celularQr"></p>
                        <button type="button"
                            @click="copiarTexto(celularQr, 'celular')"
                            class="shrink-0 rounded-md border border-slate-200 px-2.5 py-1.5 text-[11px] font-medium text-slate-600 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40">
                            <span x-text="copiadoCampo === 'celular' ? '¡Copiado!' : 'Copiar'"></span>
                        </button>
                    </div>
                </div>
            </div>
            <label for="numero_operacion_billetera" class="mb-1.5 mt-3 block text-xs font-semibold text-slate-700">
                N° de operación
            </label>
            <input id="numero_operacion_billetera" type="text" x-model="numeroOperacion" maxlength="100"
                required
                placeholder="Ingresa el número de operación"
                class="block w-full rounded-lg border-slate-200 text-sm text-slate-700 focus:border-primary focus:ring-primary">
            <label for="titular_pago" class="mb-1.5 mt-3 block text-xs font-semibold text-slate-700">
                Titular que realizó el pago <span class="font-normal text-slate-400">(opcional)</span>
            </label>
            <input id="titular_pago" type="text" x-model="titularPago" maxlength="100"
                placeholder="Nombre de quien envió el Yape / Plin"
                class="block w-full rounded-lg border-slate-200 text-sm text-slate-700 focus:border-primary focus:ring-primary">
        </div>

        <div x-show="qrAmpliado" x-cloak @click.self="qrAmpliado = false"
            @keydown.escape.window="qrAmpliado = false"
            class="fixed inset-0 z-[60] flex items-center justify-center overflow-y-auto bg-slate-950/70 p-4"
            role="dialog" aria-modal="true" aria-labelledby="qr-ampliado-titulo">
            <div class="my-auto w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-2xl sm:p-8">
                <div class="flex items-start justify-between gap-4 text-left">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Escanea para pagar</p>
                        <h2 id="qr-ampliado-titulo" class="mt-1 text-lg font-bold text-slate-900"
                            x-text="metodoPagoSeleccionado?.nombre"></h2>
                    </div>
                    <button type="button" @click="qrAmpliado = false" aria-label="Cerrar QR ampliado"
                        class="rounded-lg border border-slate-200 p-2 text-slate-500 hover:bg-slate-50 hover:text-slate-800">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <p class="mt-5 text-xs font-semibold uppercase tracking-wide text-slate-500">Monto exacto</p>
                <p class="mt-1 text-5xl font-bold tracking-tight text-slate-900 sm:text-6xl"
                    x-text="'S/ ' + totalVenta.toFixed(2)"></p>
                <div class="mx-auto mt-5 flex h-72 w-72 items-center justify-center rounded-2xl border-2 bg-white p-3"
                    :class="esYape ? 'border-violet-300' : 'border-teal-300'">
                    <img x-show="metodoPagoSeleccionado?.imagen_qr"
                        :src="metodoPagoSeleccionado?.imagen_qr"
                        :alt="'QR de ' + (metodoPagoSeleccionado?.nombre ?? 'billetera digital')"
                        class="h-full w-full object-contain">
                    <img x-show="!metodoPagoSeleccionado?.imagen_qr"
                        src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=FERRETERIA-EJJ-PAGO"
                        alt="QR de pago" class="w-56 h-56 mx-auto rounded-lg">
                </div>
                <p class="mt-4 text-sm font-semibold text-slate-800">{{ config('app.name') }}</p>
            </div>
        </div>

        <div x-show="tipoPagoSeleccionado === 'transferencia'" x-cloak
            class="mt-3 rounded-xl border border-slate-200 bg-white p-3.5">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Paso 1 · Elige el banco destino</p>
                <div class="mt-2 grid grid-cols-2 gap-2">
                    <template x-for="banco in bancosTransferencia" :key="banco">
                        <button type="button" @click="seleccionarBancoDestino(banco)"
                            :aria-pressed="bancoDestino === banco"
                            :class="bancoDestino === banco
                                ? 'border-primary bg-primary/5 text-primary ring-1 ring-primary/20'
                                : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300 hover:bg-slate-50'"
                            class="rounded-lg border px-3 py-2.5 text-sm font-semibold transition">
                            <span x-text="banco"></span>
                        </button>
                    </template>
                </div>

                <div x-show="bancoDestino && cuentaBancariaSeleccionada" x-cloak
                    class="mt-3 space-y-2 rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-xs font-semibold text-slate-700"
                            x-text="cuentaBancariaSeleccionada?.tipo_cuenta === 'corriente' ? 'Cuenta Corriente' : 'Cuenta de Ahorros'"></p>
                        <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-semibold uppercase text-slate-500"
                            x-text="bancoDestino"></span>
                    </div>
                    <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2">
                        <div class="min-w-0 flex-1">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Número de cuenta</p>
                            <p class="break-all text-sm font-semibold text-slate-800"
                                x-text="cuentaBancariaSeleccionada?.numero"></p>
                        </div>
                        <button type="button" @click="copiarTexto(cuentaBancariaSeleccionada?.numero, 'cuenta')"
                            class="shrink-0 rounded-md border border-slate-200 px-2.5 py-1.5 text-[11px] font-medium text-slate-600 hover:bg-slate-50">
                            <span x-text="copiadoCampo === 'cuenta' ? '¡Copiado!' : 'Copiar'"></span>
                        </button>
                    </div>
                    <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2">
                        <div class="min-w-0 flex-1">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">CCI · 20 dígitos</p>
                            <p class="break-all text-sm font-semibold text-slate-800"
                                x-text="cuentaBancariaSeleccionada?.cci"></p>
                        </div>
                        <button type="button" @click="copiarTexto(cuentaBancariaSeleccionada?.cci, 'cci')"
                            class="shrink-0 rounded-md border border-slate-200 px-2.5 py-1.5 text-[11px] font-medium text-slate-600 hover:bg-slate-50">
                            <span x-text="copiadoCampo === 'cci' ? '¡Copiado!' : 'Copiar'"></span>
                        </button>
                    </div>
                    <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2">
                        <div class="min-w-0 flex-1">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Titular</p>
                            <p class="break-words text-sm font-semibold text-slate-800"
                                x-text="cuentaBancariaSeleccionada?.titular"></p>
                        </div>
                        <button type="button" @click="copiarTexto(cuentaBancariaSeleccionada?.titular, 'titular')"
                            class="shrink-0 rounded-md border border-slate-200 px-2.5 py-1.5 text-[11px] font-medium text-slate-600 hover:bg-slate-50">
                            <span x-text="copiadoCampo === 'titular' ? '¡Copiado!' : 'Copiar'"></span>
                        </button>
                    </div>
                </div>
                <p x-show="bancoDestino && !cuentaBancariaSeleccionada" x-cloak
                    class="mt-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800">
                    Este banco aún no tiene una cuenta configurada. Solicita al administrador que la complete en Métodos de pago.
                </p>
            </div>

            <div class="mt-3 rounded-xl border border-primary/20 bg-primary/5 p-3.5">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-600">Paso 2 · Monto exacto a transferir</p>
                <p class="mt-1 text-2xl font-bold tracking-tight text-primary"
                    x-text="'S/ ' + totalVenta.toFixed(2)"></p>
            </div>

            <div class="mt-3 space-y-3">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Paso 3 · Confirma tu transferencia</p>
                <div>
                    <label for="numero_operacion_transferencia" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        N° de operación / constancia <span class="text-red-500">*</span>
                    </label>
                    <input id="numero_operacion_transferencia" type="text" x-model="numeroOperacion" maxlength="100"
                        required placeholder="Ingresa el número de constancia"
                        class="block w-full rounded-lg border-slate-200 text-sm text-slate-700 focus:border-primary focus:ring-primary">
                </div>
                <div>
                    <label for="banco_origen" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Banco de origen <span class="font-normal text-slate-400">(opcional)</span>
                    </label>
                    <select id="banco_origen" x-model="bancoOrigen"
                        class="block w-full rounded-lg border-slate-200 bg-white text-sm text-slate-700 focus:border-primary focus:ring-primary">
                        <option value="">Selecciona un banco</option>
                        <template x-for="banco in bancosTransferencia" :key="banco">
                            <option :value="banco" x-text="banco"></option>
                        </template>
                        <option value="Otro">Otro</option>
                    </select>
                </div>
                <div>
                    <label for="comprobante_pago" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Captura del comprobante <span class="font-normal text-slate-400">(opcional)</span>
                    </label>
                    <input id="comprobante_pago" x-ref="comprobantePago" type="file"
                        accept="image/jpeg,image/png,image/webp"
                        @change="comprobantePago = $event.target.files?.[0] ?? null"
                        class="block w-full rounded-lg border border-slate-200 bg-white text-xs text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-slate-700 hover:file:bg-slate-200">
                    <p class="mt-1 text-[11px] text-slate-400">JPG, PNG o WebP · máximo 2 MB</p>
                </div>
            </div>
        </div>

        <div x-show="tipoPagoSeleccionado === 'tarjeta'" x-cloak
            class="mt-3 rounded-xl border border-slate-200 bg-white p-3.5">
            <label for="numero_operacion_tarjeta" class="mb-1.5 block text-xs font-semibold text-slate-700">
                N° de voucher / referencia
            </label>
            <input id="numero_operacion_tarjeta" type="text" x-model="numeroOperacion" maxlength="100"
                placeholder="Ingresa el número de voucher"
                class="block w-full rounded-lg border-slate-200 text-sm text-slate-700 focus:border-primary focus:ring-primary">
        </div>

        <p x-show="metodoPagoId && !tipoPagoSeleccionado" class="mt-2 text-xs text-amber-700">
            Configura el tipo de este método de pago para poder cobrar.
        </p>

        <button type="button" @click="cobrar()"
            :disabled="carrito.length === 0 || !metodoPagoId || !datosPagoValidos || !datosClienteValidos || procesando"
            class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-4 py-3 text-sm font-bold text-white shadow-lg shadow-primary/25 hover:bg-primary/90 disabled:cursor-not-allowed disabled:bg-slate-300 disabled:shadow-none transition cursor-pointer">
            <!-- Spinner mientras se registra, check cuando está en reposo -->
            <svg x-show="procesando" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
            </svg>
            <svg x-show="!procesando" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>
            <span x-text="procesando ? 'Registrando...' : 'Cobrar venta'"></span>
        </button>
    </div>
</div>
