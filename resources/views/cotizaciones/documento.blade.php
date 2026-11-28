<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- El título se usa como nombre del archivo al "Guardar como PDF" --}}
    <title>Cotizacion-{{ $cotizacion->codigo }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f1f5f9; font-family: Arial, Helvetica, sans-serif; color: #1e293b; font-size: 13px; }
        .hoja { max-width: 800px; margin: 24px auto; background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        .barra { max-width: 800px; margin: 24px auto 0; display: flex; gap: 8px; justify-content: flex-end; }
        .btn { border: 1px solid #cbd5e1; background: #fff; color: #334155; padding: 8px 16px; border-radius: 6px; font-size: 13px; cursor: pointer; text-decoration: none; }
        .btn-primario { background: #0820d7; border-color: #0820d7; color: #fff; font-weight: bold; }
        .cabecera { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #0820d7; padding-bottom: 16px; }
        .empresa { font-size: 20px; font-weight: bold; }
        .muted { color: #64748b; }
        .caja-codigo { border: 1px solid #0820d7; border-radius: 6px; padding: 10px 16px; text-align: center; }
        .caja-codigo .tipo { font-size: 12px; font-weight: bold; color: #0820d7; letter-spacing: 1px; }
        .caja-codigo .numero { font-size: 16px; font-weight: bold; margin-top: 2px; }
        .datos { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 24px; margin: 20px 0; }
        .datos b { display: inline-block; min-width: 95px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th { background: #f8fafc; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b; padding: 8px; border-bottom: 1px solid #e2e8f0; }
        td { padding: 8px; border-bottom: 1px solid #f1f5f9; }
        .der { text-align: right; }
        .totales { margin-left: auto; width: 280px; margin-top: 16px; }
        .totales div { display: flex; justify-content: space-between; padding: 3px 0; }
        .totales .total { border-top: 2px solid #1e293b; margin-top: 6px; padding-top: 8px; font-size: 16px; font-weight: bold; }
        .notas { margin-top: 32px; padding: 12px 16px; background: #eef2ff; border-radius: 6px; font-size: 12px; line-height: 1.6; }
        .pie { margin-top: 32px; text-align: center; font-size: 11px; color: #94a3b8; }

        @media print {
            body { background: #fff; }
            .barra { display: none; }
            .hoja { margin: 0; padding: 0; box-shadow: none; max-width: none; }
            @page { size: A4; margin: 15mm; }
        }
    </style>
</head>
<body>
    <div class="barra">
        <a href="{{ route('admin.cotizaciones.show', $cotizacion) }}" class="btn">← Volver</a>
        <button type="button" onclick="window.print()" class="btn btn-primario">Imprimir / Guardar como PDF</button>
    </div>

    <div class="hoja">
        <div class="cabecera">
            <div>
                <div class="empresa">{{ config('app.name') }}</div>
                <div class="muted">Ferretería y materiales de construcción</div>
            </div>
            <div class="caja-codigo">
                <div class="tipo">COTIZACIÓN</div>
                <div class="numero">{{ $cotizacion->codigo }}</div>
            </div>
        </div>

        <div class="datos">
            <div><b>Cliente:</b> {{ $cotizacion->cliente_nombre }}</div>
            <div><b>Fecha:</b> {{ $cotizacion->created_at->timezone('America/Lima')->format('d/m/Y') }}</div>
            <div><b>DNI / RUC:</b> {{ $cotizacion->cliente_documento ?: '—' }}</div>
            <div><b>Válida hasta:</b> {{ $cotizacion->venceEl()->timezone('America/Lima')->format('d/m/Y') }}</div>
            <div><b>Contacto:</b> {{ $cotizacion->cliente_contacto ?: '—' }}</div>
            <div><b>Atendido por:</b> {{ $cotizacion->vendedor?->name ?? '—' }}</div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Código</th>
                    <th>Descripción</th>
                    <th>Unidad</th>
                    <th class="der">Cant.</th>
                    <th class="der">P. unitario</th>
                    <th class="der">Importe</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cotizacion->detalles as $d)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="muted">{{ $d->producto?->codigo }}</td>
                        <td>{{ $d->producto?->nombre ?? 'Producto' }}</td>
                        <td class="muted">{{ $d->producto?->unidadmedida?->nombre ?? '—' }}</td>
                        <td class="der">{{ $d->cantidad }}</td>
                        <td class="der">S/ {{ number_format($d->precio, 2) }}</td>
                        <td class="der">S/ {{ number_format($d->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totales">
            <div><span class="muted">Subtotal</span><span>S/ {{ number_format($cotizacion->subtotal, 2) }}</span></div>
            @if ($cotizacion->descuento > 0)
                <div><span class="muted">Descuento</span><span>- S/ {{ number_format($cotizacion->descuento, 2) }}</span></div>
            @endif
            @if ($cotizacion->envio > 0)
                <div><span class="muted">Envío</span><span>S/ {{ number_format($cotizacion->envio, 2) }}</span></div>
            @endif
            <div><span class="muted">IGV (18 %)</span><span>S/ {{ number_format($cotizacion->igv, 2) }}</span></div>
            <div class="total"><span>TOTAL</span><span>S/ {{ number_format($cotizacion->total, 2) }}</span></div>
        </div>

        <div class="notas">
            <b>Condiciones:</b><br>
            • Precios en soles, incluyen IGV.<br>
            • Cotización válida por {{ $diasVigencia }} días o hasta agotar stock.<br>
            • Este documento no es un comprobante de pago ni reserva mercadería.
        </div>

        <div class="pie">Documento generado el {{ now()->timezone('America/Lima')->format('d/m/Y H:i') }}</div>
    </div>
</body>
</html>
