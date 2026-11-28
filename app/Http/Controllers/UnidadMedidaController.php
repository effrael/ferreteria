<?php

namespace App\Http\Controllers;

use App\Models\Negocio;
use App\Models\UnidadMedida;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UnidadMedidaController extends Controller
{
    public function index(Request $request): View
    {
        $unidades = UnidadMedida::query()
            ->when($request->filled('buscar'), fn ($query) =>
                $query->where('nombre', 'like', '%' . $request->buscar . '%'))
            ->withCount('productos')
            ->with('productos:id,nombre,stock,unidad_id')
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('catalogos.index', [
            'items' => $unidades,
            'titulo' => 'Unidades de medida',
            'singular' => 'unidad de medida',
            'rutaBase' => 'admin.unidades',
            'placeholder' => 'Buscar unidad de medida...',
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $unidad = UnidadMedida::create($this->validar($request));

        // Creación rápida desde el formulario de inventario (fetch): devuelve el registro
        // para que el select lo agregue y lo deje seleccionado.
        if ($request->wantsJson()) {
            return response()->json($unidad, 201);
        }

        return redirect()->route('admin.unidades.index')
            ->with('success', 'Unidad de medida creada correctamente.');
    }

    public function cargarCatalogoEstandar(): RedirectResponse
    {
        $nombres = [
            'Unidad',
            'Metro',
            'Kilogramo',
            'Caja',
            'Rollo',
            'Saco',
            'Galón',
            'Plancha',
            'Litro',
            'Par',
        ];

        $creadas = 0;

        foreach ($nombres as $nombre) {
            if (UnidadMedida::firstOrCreate(['nombre' => $nombre])->wasRecentlyCreated) {
                $creadas++;
            }
        }

        $existentes = count($nombres) - $creadas;

        return redirect()->route('admin.unidades.index')
            ->with('success', "Catálogo estándar procesado: {$creadas} nuevas y {$existentes} ya existentes.");
    }

    public function update(Request $request, UnidadMedida $unidad): RedirectResponse
    {
        $unidad->update($this->validar($request, $unidad));

        return redirect()->route('admin.unidades.index')
            ->with('success', 'Unidad de medida actualizada correctamente.');
    }

    public function destroy(UnidadMedida $unidad): RedirectResponse
    {
        if ($total = $unidad->productos()->count()) {
            return redirect()->route('admin.unidades.index')
                ->with('error', $total === 1
                    ? "No puedes eliminar la unidad de medida «{$unidad->nombre}» porque tienes 1 producto que la usa. Primero cámbiale la unidad desde Inventario."
                    : "No puedes eliminar la unidad de medida «{$unidad->nombre}» porque tienes {$total} productos que la usan. Primero cámbiales la unidad desde Inventario.");
        }

        $unidad->delete();

        return redirect()->route('admin.unidades.index')
            ->with('success', "La unidad de medida «{$unidad->nombre}» fue eliminada.");
    }

    private function validar(Request $request, ?UnidadMedida $unidad = null): array
    {
        return $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('unidadmedidas', 'nombre')->where('negocio_id', Negocio::actualId())->ignore($unidad),
            ],
        ]);
    }
}