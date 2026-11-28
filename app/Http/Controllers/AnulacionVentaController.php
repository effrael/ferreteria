<?php

namespace App\Http\Controllers;

use App\Models\AnulacionVenta;
use App\Models\Producto;
use App\Models\Ventas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Proceso secundario: anulación de ventas.
 *
 *  1. Vendedor o administrador: desde el detalle de una venta válida, solicita la anulación con un motivo.
 *  2. Administrador: revisa la bandeja de solicitudes pendientes.
 *  3. Administrador: aprueba (la venta queda anulada y se repone el stock) o rechaza (con un motivo).
 */
class AnulacionVentaController extends Controller
{
    /**
     * Paso 1: formulario para solicitar la anulación.
     */
    public function create(Ventas $venta): View|RedirectResponse
    {
        if ($error = $this->motivoNoSePuedeSolicitar($venta)) {
            return redirect()->route('admin.ventas.show', $venta)->with('error', $error);
        }

        $venta->load(['detalles.producto:id,nombre', 'cliente:id,name', 'vendedor:id,name']);

        return view('admin.anulaciones.create', compact('venta'));
    }

    /**
     * Paso 1: registra la solicitud en estado pendiente.
     */
    public function store(Request $request, Ventas $venta): RedirectResponse
    {
        $datos = $request->validate([
            'motivo' => ['required', 'string', 'min:10', 'max:500'],
        ], [
            'motivo.min' => 'Explica el motivo con al menos 10 caracteres.',
        ]);

        DB::transaction(function () use ($venta, $datos, $request) {
            // Bloquea la venta: dos solicitudes enviadas a la vez no pueden quedar ambas pendientes.
            $venta = Ventas::lockForUpdate()->findOrFail($venta->id);

            if ($error = $this->motivoNoSePuedeSolicitar($venta)) {
                throw ValidationException::withMessages(['motivo' => $error]);
            }

            $venta->anulaciones()->create([
                'solicitado_por' => $request->user()->id,
                'motivo' => $datos['motivo'],
                'estado' => AnulacionVenta::PENDIENTE,
            ]);
        });

        return redirect()->route('admin.ventas.show', $venta)
            ->with('success', 'Solicitud de anulación enviada. Un administrador la revisará.');
    }

    /**
     * Paso 2: bandeja de solicitudes (solo administrador).
     */
    public function index(Request $request): View
    {
        $filtros = ['pendiente' => 'Pendientes', 'aprobada' => 'Aprobadas', 'rechazada' => 'Rechazadas', 'todas' => 'Todas'];
        $filtro = array_key_exists($request->input('estado'), $filtros) ? $request->input('estado') : 'pendiente';

        $solicitudes = AnulacionVenta::with(['venta:id,numero,total,cliente_nombre,cliente_id,created_at', 'venta.cliente:id,name', 'solicitante:id,name'])
            ->when($filtro !== 'todas', fn ($q) => $q->where('estado', $filtro))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $pendientes = AnulacionVenta::where('estado', AnulacionVenta::PENDIENTE)->count();

        return view('admin.anulaciones.index', compact('solicitudes', 'filtros', 'filtro', 'pendientes'));
    }

    /**
     * Paso 3: detalle de la solicitud para aprobarla o rechazarla.
     */
    public function show(AnulacionVenta $anulacion): View
    {
        $anulacion->load(['venta.detalles.producto:id,nombre,stock', 'venta.cliente:id,name', 'venta.vendedor:id,name', 'venta.metodoPago:id,nombre', 'solicitante:id,name', 'atendidoPor:id,name']);

        return view('admin.anulaciones.show', compact('anulacion'));
    }

    /**
     * Paso 3a: aprueba. La venta queda anulada y cada producto recupera lo vendido.
     */
    public function aprobar(Request $request, AnulacionVenta $anulacion): RedirectResponse
    {
        $datos = $request->validate([
            'respuesta' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($anulacion, $datos, $request) {
            $anulacion = AnulacionVenta::lockForUpdate()->findOrFail($anulacion->id);
            $venta = Ventas::lockForUpdate()->findOrFail($anulacion->venta_id);

            $this->asegurarPendiente($anulacion);

            if (! $venta->estado) {
                throw ValidationException::withMessages(['respuesta' => 'Esta venta ya estaba anulada.']);
            }

            // Repone el stock: lo inverso de lo que hizo la venta al cobrarse.
            $cantidades = $venta->detalles()->get()->groupBy('producto_id')->map->sum('cantidad');
            $productos = Producto::whereIn('id', $cantidades->keys())->lockForUpdate()->get();

            foreach ($productos as $producto) {
                $producto->increment('stock', $cantidades[$producto->id]);
            }

            $venta->update(['estado' => false]);

            $anulacion->update([
                'estado' => AnulacionVenta::APROBADA,
                'atendido_por' => $request->user()->id,
                'respuesta' => $datos['respuesta'] ?? null,
                'atendido_at' => now(),
            ]);
        });

        return redirect()->route('admin.anulaciones.show', $anulacion)
            ->with('success', "Anulación aprobada: la venta {$anulacion->venta->numero} quedó anulada y se repuso el stock.");
    }

    /**
     * Paso 3b: rechaza. La venta sigue válida; el motivo del rechazo es obligatorio.
     */
    public function rechazar(Request $request, AnulacionVenta $anulacion): RedirectResponse
    {
        $datos = $request->validate([
            'respuesta' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'respuesta.required' => 'Indica por qué se rechaza la solicitud.',
        ], [
            'respuesta' => 'motivo del rechazo',
        ]);

        DB::transaction(function () use ($anulacion, $datos, $request) {
            $anulacion = AnulacionVenta::lockForUpdate()->findOrFail($anulacion->id);

            $this->asegurarPendiente($anulacion);

            $anulacion->update([
                'estado' => AnulacionVenta::RECHAZADA,
                'atendido_por' => $request->user()->id,
                'respuesta' => $datos['respuesta'],
                'atendido_at' => now(),
            ]);
        });

        return redirect()->route('admin.anulaciones.show', $anulacion)
            ->with('success', 'Solicitud rechazada. La venta sigue válida.');
    }

    /**
     * Por qué no se puede solicitar la anulación de esta venta (null = sí se puede).
     */
    private function motivoNoSePuedeSolicitar(Ventas $venta): ?string
    {
        if (! $venta->estado) {
            return 'Esta venta ya está anulada.';
        }

        if ($venta->tieneAnulacionPendiente()) {
            return 'Esta venta ya tiene una solicitud de anulación pendiente.';
        }

        return null;
    }

    private function asegurarPendiente(AnulacionVenta $anulacion): void
    {
        if (! $anulacion->estaPendiente()) {
            throw ValidationException::withMessages([
                'respuesta' => 'Esta solicitud ya fue atendida.',
            ]);
        }
    }
}
