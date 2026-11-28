<?php

namespace App\Http\Controllers;

use App\Models\Negocio;
use App\Models\Marca;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MarcaController extends Controller
{
    public function index(Request $request): View
    {
        $marcas = Marca::query()
            ->when($request->filled('buscar'), fn ($query) =>
                $query->where('nombre', 'like', '%' . $request->buscar . '%'))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('catalogos.index', [
            'items' => $marcas,
            'titulo' => 'Marcas',
            'singular' => 'marca',
            'rutaBase' => 'admin.marcas',
            'placeholder' => 'Buscar marca por nombre...',
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $marca = Marca::create($this->validar($request));

        // Creación rápida desde el formulario de inventario (fetch): devuelve el registro
        // para que el select lo agregue y lo deje seleccionado.
        if ($request->wantsJson()) {
            return response()->json($marca, 201);
        }

        return redirect()->route('admin.marcas.index')
            ->with('success', 'Marca creada correctamente.');
    }

    public function update(Request $request, Marca $marca): RedirectResponse
    {
        $marca->update($this->validar($request, $marca));

        return redirect()->route('admin.marcas.index')
            ->with('success', 'Marca actualizada correctamente.');
    }

    public function destroy(Marca $marca): RedirectResponse
    {
        if ($total = $marca->productos()->count()) {
            return redirect()->route('admin.marcas.index')
                ->with('error', $total === 1
                    ? "No puedes eliminar la marca «{$marca->nombre}» porque tienes 1 producto con esa marca. Primero cámbiale la marca desde Inventario."
                    : "No puedes eliminar la marca «{$marca->nombre}» porque tienes {$total} productos con esa marca. Primero cámbiales la marca desde Inventario.");
        }

        $marca->delete();

        return redirect()->route('admin.marcas.index')
            ->with('success', "La marca «{$marca->nombre}» fue eliminada.");
    }

    private function validar(Request $request, ?Marca $marca = null): array
    {
        return $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('marcas', 'nombre')->where('negocio_id', Negocio::actualId())->ignore($marca),
            ],
        ]);
    }
}