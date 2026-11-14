<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\MetodosPago;
use App\Models\Producto;
use App\Models\User;
use App\Models\Ventas;
use Illuminate\Http\JsonResponse;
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

        $query = Ventas::with(['cliente:id,name', 'vendedor:id,name', 'metodoPago:id,nombre'])
            ->when($periodo === 'diario', fn ($q) => $q->whereDate('created_at', today()))
            ->when($periodo === 'semanal', fn ($q) => $q->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]))
            ->when($periodo === 'mensual', fn ($q) => $q->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]))
            ->when($periodo === 'anual', fn ($q) => $q->whereBetween('created_at', [now()->startOfYear(), now()->endOfYear()]))
            ->when($buscar !== '', function ($q) use ($buscar) {
                $q->where(function ($q) use ($buscar) {
                    $q->where('numero', 'like', "%{$buscar}%")
                      ->orWhereHas('cliente', fn ($c) => $c->where('name', 'like', "%{$buscar}%"));
                });
            });

        // Total del periodo: solo ventas válidas (no anuladas).
        $totalPeriodo = (clone $query)->where('estado', true)->sum('total');

        $ventas = $query->latest()->paginate(15)->withQueryString();

        return view('admin.ventas.index', compact('ventas', 'periodos', 'periodo', 'buscar', 'totalPeriodo'));
    }

    /**
     * Punto de venta: la pantalla donde se cobra.
     */
    public function vender(): View
    {
        $productos = Producto::with('unidadmedida')
            ->where('estado', true)
            ->orderBy('nombre')
            ->get();

        $categorias = Categoria::orderBy('nombre')->get();

        // Solo los métodos de pago activos se ofrecen en el select de cobro.
        $metodosPago = MetodosPago::where('estado', true)
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        // Clientes = usuarios con rol 'cliente' y activos.
        $clientes = User::where('role', 'cliente')
            ->where('estado', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('vender', compact('productos', 'categorias', 'metodosPago', 'clientes'));
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.producto_id' => ['required', 'integer', 'exists:productos,id'],
            'items.*.cantidad' => ['required', 'integer', 'min:1'],
            'metodo_pago_id' => [
                'required',
                'integer',
                Rule::exists('metodos_pagos', 'id')->where('estado', true),
            ],
            // Opcional: vacío = público general.
            'cliente_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', 'cliente')->where('estado', true),
            ],
        ], [
            'cliente_id.exists' => 'El cliente seleccionado no está disponible.',
            'items.required' => 'No hay productos en la venta.',
            'metodo_pago_id.required' => 'Selecciona un método de pago.',
            'metodo_pago_id.exists' => 'El método de pago seleccionado no está disponible.',
        ]);

        // Agrupamos por producto: si el carrito manda el mismo id dos veces,
        // se cobra y se descuenta una sola vez la suma de las cantidades.
        $cantidades = [];
        foreach ($datos['items'] as $item) {
            $id = (int) $item['producto_id'];
            $cantidades[$id] = ($cantidades[$id] ?? 0) + (int) $item['cantidad'];
        }

        $venta = DB::transaction(function () use ($cantidades, $request, $datos) {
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

            $venta = Ventas::create([
                'numero' => $this->siguienteNumero(),
                'user_id' => $request->user()->id,
                'cliente_id' => $datos['cliente_id'] ?? null, // null = público general
                'metodo_pago_id' => $datos['metodo_pago_id'],
                'subtotal' => $subtotal,
                'igv' => $igv,
                'total' => $total,
                'estado' => true,
            ]);

            foreach ($lineas as $linea) {
                $venta->detalles()->create($linea);
                $productos->get($linea['producto_id'])->decrement('stock', $linea['cantidad']);
            }

            return $venta;
        });

        return response()->json([
            'mensaje' => "Venta {$venta->numero} registrada por S/ {$venta->total}.",
            'venta' => [
                'id' => $venta->id,
                'numero' => $venta->numero,
                'total' => $venta->total,
            ],
        ], 201);
    }

    /**
     * Correlativo del comprobante: V-00000001, V-00000002, ...
     * Se llama dentro de la transacción del store().
     */
    private function siguienteNumero(): string
    {
        $ultimo = Ventas::lockForUpdate()->max('id') ?? 0;

        return 'V-' . str_pad((string) ($ultimo + 1), 8, '0', STR_PAD_LEFT);
    }
}
