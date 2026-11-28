<style>
    @media print {
        @page {
            size: 80mm auto;
            margin: 3mm;
        }

        body * {
            visibility: hidden !important;
        }

        #ticket-print,
        #ticket-print * {
            visibility: visible !important;
        }

        #ticket-print {
            position: absolute !important;
            inset: 0 auto auto 0 !important;
            width: 74mm !important;
            max-width: 74mm !important;
            margin: 0 !important;
            padding: 0 !important;
            border: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
        }

        .ticket-no-print {
            display: none !important;
        }

        .ticket-preview {
            max-height: none !important;
            overflow: visible !important;
            border: 0 !important;
            background: transparent !important;
            padding: 0 !important;
        }
    }
</style>

<article id="ticket-print" class="mx-auto w-full max-w-sm rounded-xl border border-dashed border-slate-300 bg-white p-5 font-mono text-xs text-slate-800 shadow-sm">
    <header class="border-b border-dashed border-slate-300 pb-3 text-center">
        <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-base font-black text-white">
            <span x-text="ticket.ferreteria ? ticket.ferreteria.slice(0, 1).toUpperCase() : 'F'"></span>
        </div>
        <h2 class="text-base font-bold uppercase tracking-wide" x-text="ticket.ferreteria"></h2>
        <p class="mt-1 text-[10px] uppercase tracking-[0.18em] text-slate-500" x-text="ticket.tipo_comprobante"></p>
        <p class="mt-2 text-sm font-bold" x-text="ticket.numero"></p>
        <p class="mt-1 text-[11px] text-slate-500" x-text="ticket.fecha"></p>
    </header>

    <section class="space-y-1 border-b border-dashed border-slate-300 py-3">
        <p><span class="text-slate-500">Cliente: </span><span class="font-semibold" x-text="ticket.cliente_nombre || 'Público general'"></span></p>
        <p><span class="text-slate-500">DNI / RUC: </span><span x-text="ticket.cliente_documento || '—'"></span></p>
        <p x-show="ticket.cliente_direccion"><span class="text-slate-500">Dirección: </span><span x-text="ticket.cliente_direccion"></span></p>
    </section>

    <section class="border-b border-dashed border-slate-300 py-3">
        <div class="mb-2 grid grid-cols-[1fr_auto] gap-2 text-[10px] font-bold uppercase text-slate-500">
            <span>Producto</span>
            <span>Importe</span>
        </div>
        <template x-for="(detalle, indice) in ticket.detalles" :key="`${ticket.id}-${indice}`">
            <div class="mb-2">
                <p class="break-words font-semibold" x-text="detalle.nombre"></p>
                <div class="flex justify-between gap-2 text-[11px] text-slate-600">
                    <span x-text="`${detalle.cantidad} x S/ ${Number(detalle.precio).toFixed(2)}`"></span>
                    <span x-text="`S/ ${Number(detalle.subtotal).toFixed(2)}`"></span>
                </div>
            </div>
        </template>
    </section>

    <section class="space-y-1.5 border-b border-dashed border-slate-300 py-3">
        <div class="flex justify-between"><span>Subtotal</span><span x-text="`S/ ${Number(ticket.subtotal).toFixed(2)}`"></span></div>
        <div x-show="Number(ticket.descuento) > 0" class="flex justify-between">
            <span>Descuento</span><span x-text="`- S/ ${Number(ticket.descuento).toFixed(2)}`"></span>
        </div>
        <div x-show="Number(ticket.envio) > 0" class="flex justify-between">
            <span>Envío</span><span x-text="`S/ ${Number(ticket.envio).toFixed(2)}`"></span>
        </div>
        <div class="flex justify-between"><span>IGV (18%)</span><span x-text="`S/ ${Number(ticket.igv).toFixed(2)}`"></span></div>
        <div class="flex justify-between border-t border-slate-200 pt-2 text-sm font-bold">
            <span>TOTAL</span><span x-text="`S/ ${Number(ticket.total).toFixed(2)}`"></span>
        </div>
    </section>

    <section class="space-y-1 border-b border-dashed border-slate-300 py-3">
        <p><span class="text-slate-500">Pago: </span><span x-text="ticket.metodo_pago"></span></p>
        <p x-show="ticket.banco_destino"><span class="text-slate-500">Banco destino: </span><span x-text="ticket.banco_destino"></span></p>
        <p x-show="ticket.numero_operacion"><span class="text-slate-500">N° operación: </span><span x-text="ticket.numero_operacion"></span></p>
        <p x-show="ticket.titular_pago"><span class="text-slate-500">Titular: </span><span x-text="ticket.titular_pago"></span></p>
        <p x-show="ticket.monto_recibido !== null"><span class="text-slate-500">Recibido: </span><span x-text="`S/ ${Number(ticket.monto_recibido).toFixed(2)}`"></span></p>
        <p x-show="Number(ticket.vuelto) > 0"><span class="text-slate-500">Vuelto: </span><span x-text="`S/ ${Number(ticket.vuelto).toFixed(2)}`"></span></p>
    </section>

    <footer class="pt-3 text-center text-[10px] text-slate-500">
        Gracias por su compra
    </footer>
</article>
