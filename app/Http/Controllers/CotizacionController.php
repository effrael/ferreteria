<?php

namespace App\Http\Controllers;

use App\Models\Negocio;
use App\Models\Cotizacion;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Cotizaciones: propuestas de precio para un cliente.
 * Es solo un CRUD + documento imprimible (PDF desde el navegador).
 * NO cobra ni descuenta stock: eso lo hace el módulo de Ventas.
 */
class CotizacionController extends Controller
{
    // IGV del 18 %. Se aplica sobre (subtotal - descuento).
    private const IGV = 0.18;

    // Días que el precio cotizado se mantiene válido (se muestra en el documento).
    public const DIAS_VIGENCIA = 7;

    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar', ''));

        $cotizaciones = Cotizacion::with('vendedor')
            ->when($buscar !== '', fn ($q) => $q->where(function ($q) use ($buscar) {
                $q->where('codigo', 'like', "%{$buscar}%")
                    ->orWhere('cliente_nombre', 'like', "%{$buscar}%")
                    ->orWhere('cliente_documento', 'like', "%{$buscar}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('cotizaciones.index', compact('cotizaciones', 'buscar'));
    }

    public function create(): View
    {
        return view('cotizaciones.create', $this->datosFormulario() + [
            'codigo' => Cotizacion::siguienteCodigo(),
            'cotizacion' => null,
            'itemsIniciales' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);

        $cotizacion = DB::transaction(function () use ($datos, $request) {
            [$cabecera, $lineas] = $this->calcular($datos);

            $cotizacion = Cotizacion::create($cabecera + [
                'codigo' => Cotizacion::siguienteCodigo(),
                'user_id' => $request->user()->id,
                'estado' => 'borrador',
            ]);

            $cotizacion->detalles()->createMany($lineas);

            return $cotizacion;
        });

        return redirect()->route('admin.cotizaciones.show', $cotizacion)
            ->with('success', "Cotización {$cotizacion->codigo} guardada correctamente.");
    }

    public function show(Cotizacion $cotizacion): View
    {
        $cotizacion->load(['detalles.producto', 'vendedor', 'venta']);

        return view('cotizaciones.show', compact('cotizacion'));
    }

    public function edit(Cotizacion $cotizacion): View|RedirectResponse
    {
        if (! $cotizacion->esEditable()) {
            return redirect()->route('admin.cotizaciones.show', $cotizacion)
                ->withErrors(['cotizacion' => 'Esta cotización ya no se puede editar.']);
        }

        $cotizacion->load('detalles.producto');

        $itemsIniciales = $cotizacion->detalles->map(fn ($d) => [
            'producto_id' => $d->producto_id,
            'nombre' => $d->producto?->nombre ?? 'Producto',
            'precio' => (float) ($d->producto?->precioventa ?? $d->precio),
            'cantidad' => $d->cantidad,
            'stock' => (int) ($d->producto?->stock ?? 0),
        ])->values();

        return view('cotizaciones.create', $this->datosFormulario() + [
            'codigo' => $cotizacion->codigo,
            'cotizacion' => $cotizacion,
            'itemsIniciales' => $itemsIniciales,
        ]);
    }

    public function update(Request $request, Cotizacion $cotizacion): RedirectResponse
    {
        if (! $cotizacion->esEditable()) {
            return redirect()->route('admin.cotizaciones.show', $cotizacion)
                ->withErrors(['cotizacion' => 'Esta cotización ya no se puede editar.']);
        }

        $datos = $this->validar($request);

        DB::transaction(function () use ($datos, $cotizacion) {
            [$cabecera, $lineas] = $this->calcular($datos);

            $cotizacion->update($cabecera);
            $cotizacion->detalles()->delete();
            $cotizacion->detalles()->createMany($lineas);
        });

        return redirect()->route('admin.cotizaciones.show', $cotizacion)
            ->with('success', "Cotización {$cotizacion->codigo} actualizada.");
    }

    public function destroy(Cotizacion $cotizacion): RedirectResponse
    {
        if (! $cotizacion->esEditable()) {
            return redirect()->route('admin.cotizaciones.index')
                ->withErrors(['cotizacion' => 'Esta cotización ya no se puede eliminar.']);
        }

        $codigo = $cotizacion->codigo;
        $cotizacion->delete(); // los detalles se borran solos (cascadeOnDelete)

        return redirect()->route('admin.cotizaciones.index')
            ->with('success', "Cotización {$codigo} eliminada.");
    }

    /**
     * Documento para el cliente: página HTML limpia que se imprime
     * o se guarda como PDF desde el navegador (Ctrl + P → Guardar como PDF).
     */
    public function imprimir(Cotizacion $cotizacion): View
    {
        $cotizacion->load(['detalles.producto.unidadmedida', 'vendedor']);

        return view('cotizaciones.documento', [
            'cotizacion' => $cotizacion,
            'diasVigencia' => self::DIAS_VIGENCIA,
        ]);
    }

    /* ---------------------------------------------------------------- */

    private function datosFormulario(): array
    {
        // Una cotización no reserva stock, pero no puede pedir más de lo disponible:
        // se envía el stock para que el formulario lo limite (y el servidor lo vuelve a validar).
        $productos = Producto::with('unidadmedida')
            ->where('estado', true)
            ->orderBy('nombre')
            ->get();

        // Clientes = usuarios con rol 'cliente' y activos (módulo Clientes).
        $clientes = User::where('role', 'cliente')
            ->where('negocio_id', Negocio::actualId())
            ->where('estado', true)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'documento']);

        return compact('productos', 'clientes');
    }

    private function validar(Request $request): array
    {
        $datos = $request->validate([
            'cliente_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', 'cliente')->where('estado', true)->where('negocio_id', Negocio::actualId()),
            ],
            'cliente_documento' => ['nullable', 'string', 'max:20'],
            'cliente_nombre' => ['nullable', 'string', 'max:150'],
            'cliente_contacto' => ['nullable', 'string', 'max:150'],
            'descuento' => ['nullable', 'numeric', 'min:0'],
            'envio' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.producto_id' => ['required', 'integer', Rule::exists('productos', 'id')->where('negocio_id', Negocio::actualId())],
            'items.*.cantidad' => ['required', 'integer', 'min:1'],
        ], [
            'items.required' => 'Agrega al menos un producto a la cotización.',
            'cliente_id.exists' => 'El cliente seleccionado no está disponible.',
        ]);

        // Si se eligió un cliente registrado, sus datos salen de la BD, no del navegador.
        if (! empty($datos['cliente_id'])) {
            $cliente = User::find($datos['cliente_id']);
            $datos['cliente_nombre'] = $cliente->name;
            $datos['cliente_documento'] = $datos['cliente_documento'] ?: $cliente->documento;
            $datos['cliente_contacto'] = $datos['cliente_contacto'] ?: $cliente->email;
        }

        return $datos;
    }

    /**
     * Calcula líneas y totales. El precio SIEMPRE se toma de la base de datos.
     *
     * @return array{0: array, 1: array}
     */
    private function calcular(array $datos): array
    {
        // Si el mismo producto llega dos veces, sumamos las cantidades.
        $cantidades = [];
        foreach ($datos['items'] as $item) {
            $id = (int) $item['producto_id'];
            $cantidades[$id] = ($cantidades[$id] ?? 0) + (int) $item['cantidad'];
        }

        $productos = Producto::whereIn('id', array_keys($cantidades))->get()->keyBy('id');

        $lineas = [];
        $subtotal = 0.0;

        foreach ($cantidades as $productoId => $cantidad) {
            $producto = $productos->get($productoId);

            if (! $producto->estado) {
                throw ValidationException::withMessages([
                    'items' => "El producto {$producto->nombre} está inactivo.",
                ]);
            }

            // Solo se cotiza lo que se puede vender: la cantidad no puede superar el stock actual.
            if ($cantidad > $producto->stock) {
                throw ValidationException::withMessages([
                    'items' => $producto->stock > 0
                        ? "Stock insuficiente de {$producto->nombre}: pediste {$cantidad} y solo hay {$producto->stock} disponibles."
                        : "El producto {$producto->nombre} tiene el stock agotado.",
                ]);
            }

            $precio = (float) $producto->precioventa;
            $lineaSubtotal = round($precio * $cantidad, 2);
            $subtotal += $lineaSubtotal;

            $lineas[] = [
                'producto_id' => $producto->id,
                'cantidad' => $cantidad,
                'precio' => $precio,
                'subtotal' => $lineaSubtotal,
            ];
        }

        $subtotal = round($subtotal, 2);
        $descuento = round((float) ($datos['descuento'] ?? 0), 2);
        $envio = round((float) ($datos['envio'] ?? 0), 2);

        if ($descuento > $subtotal) {
            throw ValidationException::withMessages([
                'descuento' => 'El descuento no puede ser mayor al subtotal.',
            ]);
        }

        $igv = round(($subtotal - $descuento) * self::IGV, 2);
        $total = round($subtotal - $descuento + $envio + $igv, 2);

        $cabecera = [
            'cliente_documento' => $datos['cliente_documento'] ?? null,
            'cliente_nombre' => ($datos['cliente_nombre'] ?? null) ?: 'Público general',
            'cliente_contacto' => $datos['cliente_contacto'] ?? null,
            'subtotal' => $subtotal,
            'descuento' => $descuento,
            'envio' => $envio,
            'igv' => $igv,
            'total' => $total,
        ];

        return [$cabecera, $lineas];
    }
}
