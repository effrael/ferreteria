<?php

namespace App\Http\Controllers;

use App\Models\Negocio;
use App\Models\Categoria;
use App\Models\Cotizacion;
use App\Models\Producto;
use App\Models\User;
use App\Models\Ventas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class VentasController extends Controller
{
    /**
     * Listado de comprobantes de venta, filtrable por periodo y búsqueda.
     */
    public function index(Request $request): View
    {
        $periodos = ['todos' => 'Todas', 'diario' => 'Hoy', 'semanal' => 'Semana', 'mensual' => 'Mes', 'anual' => 'Año'];
        $periodo = (string) $request->input('periodo', 'todos');
        $periodo = isset($periodos[$periodo]) ? $periodo : 'todos';
        $buscar = trim((string) $request->input('buscar'));

        $query = Ventas::with(['cliente:id,name', 'vendedor:id,name'])
            ->when($periodo === 'diario', fn ($q) => $q->whereDate('created_at', today()))
            ->when($periodo === 'semanal', fn ($q) => $q->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]))
            ->when($periodo === 'mensual', fn ($q) => $q->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]))
            ->when($periodo === 'anual', fn ($q) => $q->whereBetween('created_at', [now()->startOfYear(), now()->endOfYear()]))
            ->when($buscar !== '', function ($q) use ($buscar) {
                $q->where(function ($q) use ($buscar) {
                    $q->where('numero', 'like', "%{$buscar}%")
                        ->orWhere('cliente_nombre', 'like', "%{$buscar}%")
                        ->orWhere('cliente_documento', 'like', "%{$buscar}%")
                        ->orWhereHas('cliente', fn ($c) => $c->where('name', 'like', "%{$buscar}%"));
                });
            });

        // Total del periodo: solo ventas válidas (no anuladas).
        $totalPeriodo = (clone $query)->where('estado', true)->sum('total');

        $ventas = $query->latest()->paginate(10)->withQueryString();

        return view('admin.ventas.index', compact('ventas', 'periodos', 'periodo', 'buscar', 'totalPeriodo'));
    }

    public function show(Ventas $venta): View
    {
        $venta->load(['detalles.producto', 'cliente', 'cotizacion', 'anulaciones.solicitante:id,name', 'anulaciones.atendidoPor:id,name']);

        return view('admin.ventas.show', [
            'venta' => $venta,
            'ticket' => $this->datosComprobante($venta),
        ]);
    }

    /**
     * Punto de venta: la pantalla donde se registra la venta.
     * Con ?cotizacion={id} abre el carrito ya cargado con los productos y el cliente de esa cotización.
     */
    public function vender(Request $request): View|RedirectResponse
    {
        $desdeCotizacion = null;

        if ($request->filled('cotizacion')) {
            // El scope del negocio hace que una cotización de otro negocio "no exista" (404).
            $cotizacion = Cotizacion::with('detalles.producto')->findOrFail($request->integer('cotizacion'));

            if (! $cotizacion->esEditable()) {
                return redirect()->route('admin.cotizaciones.show', $cotizacion)
                    ->withErrors(['cotizacion' => "La cotización {$cotizacion->codigo} ya se convirtió en venta."]);
            }

            $desdeCotizacion = [
                'id' => $cotizacion->id,
                'codigo' => $cotizacion->codigo,
                'cliente_nombre' => $cotizacion->cliente_nombre === 'Público general' ? '' : (string) $cotizacion->cliente_nombre,
                'cliente_documento' => (string) $cotizacion->cliente_documento,
                'items' => $cotizacion->detalles->map(fn ($d) => [
                    'producto_id' => $d->producto_id,
                    'cantidad' => $d->cantidad,
                ])->values(),
                // Las ventas cobran el precio actual: se avisa si cambió desde que se cotizó.
                'precios_cambiaron' => $cotizacion->detalles->contains(
                    fn ($d) => $d->producto && bccomp((string) $d->precio, (string) $d->producto->precioventa, 2) !== 0
                ),
            ];
        }

        $productos = Producto::with('unidadmedida')
            ->where('estado', true)
            ->orderBy('nombre')
            ->get();

        $categorias = Categoria::orderBy('nombre')->get();

        $clientes = User::where('role', 'cliente')
            ->where('negocio_id', Negocio::actualId())
            ->where('estado', true)
            ->orderBy('name')
            ->get(['id', 'name', 'documento', 'direccion']);

        return view('vender', compact('productos', 'categorias', 'clientes', 'desdeCotizacion'));
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.producto_id' => ['required', 'integer', Rule::exists('productos', 'id')->where('negocio_id', Negocio::actualId())],
            'items.*.cantidad' => ['required', 'integer', 'min:1'],
            // Opcional: vacío = público general.
            'cliente_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', 'cliente')->where('estado', true)->where('negocio_id', Negocio::actualId()),
            ],
            'tipo_comprobante' => ['required', Rule::in(['nota_venta', 'boleta', 'factura'])],
            // Opcional: la venta viene de una cotización (se marca como convertida en venta).
            'cotizacion_id' => ['nullable', 'integer', Rule::exists('cotizaciones', 'id')->where('negocio_id', Negocio::actualId())],
            'cliente_documento' => [
                Rule::requiredIf(in_array($request->input('tipo_comprobante'), ['boleta', 'factura'], true)),
                'nullable',
                'string',
                'max:11',
                ...match ($request->input('tipo_comprobante')) {
                    'boleta' => ['regex:/^(\d{8}|\d{11})$/'],
                    'factura' => ['regex:/^\d{11}$/'],
                    default => [],
                },
            ],
            'cliente_nombre' => [
                Rule::requiredIf(in_array($request->input('tipo_comprobante'), ['boleta', 'factura'], true)),
                'nullable',
                'string',
                'max:150',
            ],
            'cliente_direccion' => [
                Rule::requiredIf($request->input('tipo_comprobante') === 'factura'),
                'nullable',
                'string',
                'max:255',
            ],
        ], [
            'cliente_id.exists' => 'El cliente seleccionado no está disponible.',
            'items.required' => 'No hay productos en la venta.',
            'cliente_documento.required' => 'Ingresa el documento del cliente para emitir el comprobante.',
            'cliente_documento.regex' => 'La boleta necesita un DNI de 8 dígitos o un RUC de 11; la factura, un RUC de 11 dígitos.',
            'cliente_nombre.required' => 'Ingresa el nombre o razón social del cliente.',
            'cliente_direccion.required' => 'Ingresa la dirección del cliente para emitir la factura.',
        ]);

        // Agrupamos por producto: si el carrito manda el mismo id dos veces,
        // se cobra y se descuenta una sola vez la suma de las cantidades.
        $cantidades = [];
        foreach ($datos['items'] as $item) {
            $id = (int) $item['producto_id'];
            $cantidades[$id] = ($cantidades[$id] ?? 0) + (int) $item['cantidad'];
        }

        $venta = DB::transaction(function () use ($cantidades, $request, $datos) {
            // Una cotización solo se puede convertir en venta una vez (lock: dos cajas a la vez).
            $cotizacion = ! empty($datos['cotizacion_id'])
                ? Cotizacion::lockForUpdate()->find($datos['cotizacion_id'])
                : null;

            if ($cotizacion && ! $cotizacion->esEditable()) {
                throw ValidationException::withMessages([
                    'cotizacion_id' => "La cotización {$cotizacion->codigo} ya se convirtió en venta.",
                ]);
            }

            // lockForUpdate bloquea estas filas hasta cerrar la transacción:
            // sin esto, dos cajas vendiendo a la vez pueden dejar el stock negativo.
            $productos = Producto::whereIn('id', array_keys($cantidades))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lineas = [];
            $subtotal = '0.00';

            foreach ($cantidades as $productoId => $cantidad) {
                $producto = $productos->get($productoId);

                if (! $producto->estado) {
                    throw ValidationException::withMessages([
                        'items' => "El producto {$producto->nombre} está inactivo.",
                    ]);
                }

                if ($producto->stock < $cantidad) {
                    throw ValidationException::withMessages([
                        'items' => "Stock insuficiente de {$producto->nombre}: quedan {$producto->stock}.",
                    ]);
                }

                // El precio se toma de la base de datos, nunca del navegador.
                $precio = $producto->precioventa;
                $lineaSubtotal = bcmul((string) $precio, (string) $cantidad, 2);
                $subtotal = bcadd($subtotal, $lineaSubtotal, 2);

                $lineas[] = [
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio' => $precio,
                    'subtotal' => $lineaSubtotal,
                ];
            }

            // IGV 18 % sobre el subtotal, redondeado a 2 decimales (igual que en cotizaciones).
            $igv = number_format(round((float) $subtotal * 0.18, 2), 2, '.', '');
            $total = bcadd($subtotal, $igv, 2);
            $cliente = ! empty($datos['cliente_id'])
                ? User::where('role', 'cliente')->where('negocio_id', Negocio::actualId())->find($datos['cliente_id'])
                : null;

            $venta = Ventas::create([
                'numero' => $this->siguienteNumero(),
                'user_id' => $request->user()->id,
                'cotizacion_id' => $cotizacion?->id,
                'cliente_id' => $datos['cliente_id'] ?? null, // null = público general
                'tipo_comprobante' => $datos['tipo_comprobante'],
                'cliente_documento' => ($datos['cliente_documento'] ?? null) ?: $cliente?->documento,
                'cliente_nombre' => ($datos['cliente_nombre'] ?? null) ?: ($cliente?->name ?? 'Público general'),
                'cliente_direccion' => ($datos['cliente_direccion'] ?? null) ?: $cliente?->direccion,
                'subtotal' => $subtotal,
                'igv' => $igv,
                'total' => $total,
                'estado' => true,
            ]);

            foreach ($lineas as $linea) {
                $venta->detalles()->create($linea);
                $productos->get($linea['producto_id'])->decrement('stock', $linea['cantidad']);
            }

            $cotizacion?->update(['estado' => 'pagada']); // "Convertida en venta"

            return $venta;
        });

        $venta->load(['detalles.producto', 'cliente', 'cotizacion']);

        return response()->json([
            'mensaje' => "Venta {$venta->numero} registrada por S/ {$venta->total}.",
            'venta' => $this->datosComprobante($venta),
        ], 201);
    }

    private function datosComprobante(Ventas $venta): array
    {
        $tipoComprobante = $venta->tipo_comprobante ?? 'nota_venta';

        return [
            'id' => $venta->id,
            'numero' => $venta->numero,
            'fecha' => $venta->created_at?->timezone('America/Lima')->format('d/m/Y H:i'),
            'ferreteria' => config('app.name'),
            'tipo_comprobante' => match ($tipoComprobante) {
                'boleta' => 'Boleta',
                'factura' => 'Factura',
                default => 'Nota de Venta',
            },
            'cliente_nombre' => $venta->cliente_nombre
                ?? $venta->cotizacion?->cliente_nombre
                ?? $venta->cliente?->name
                ?? 'Público general',
            'cliente_documento' => $venta->cliente_documento
                ?? $venta->cotizacion?->cliente_documento
                ?? $venta->cliente?->documento,
            'cliente_direccion' => $venta->cliente_direccion ?? $venta->cliente?->direccion,
            'detalles' => $venta->detalles->map(fn ($detalle) => [
                'nombre' => $detalle->producto?->nombre ?? 'Producto',
                'cantidad' => $detalle->cantidad,
                'precio' => $detalle->precio,
                'subtotal' => $detalle->subtotal,
            ])->values(),
            'subtotal' => $venta->subtotal,
            'descuento' => $venta->descuento,
            'envio' => $venta->envio,
            'igv' => $venta->igv,
            'total' => $venta->total,
            'metodo_pago' => $venta->metodo_pago ?? '—',
            'numero_operacion' => $venta->numero_operacion,
            'banco_destino' => $venta->banco_destino,
            'titular_pago' => $venta->titular_pago,
            'monto_recibido' => $venta->monto_recibido,
            'vuelto' => $venta->vuelto,
        ];
    }

    /**
     * Correlativo del comprobante: V-00000001, V-00000002, ...
     * Se llama dentro de la transacción del store().
     */
    private function siguienteNumero(): string
    {
        return Ventas::siguienteNumero();
    }
}
