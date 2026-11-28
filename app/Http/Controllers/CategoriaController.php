<?php

namespace App\Http\Controllers;

use App\Models\Negocio;
use App\Models\Categoria;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(Request $request): View
    {
        $categorias = Categoria::query()
            ->when($request->filled('buscar'), fn ($query) =>
                $query->where('nombre', 'like', '%' . $request->buscar . '%'))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('catalogos.index', [
            'items' => $categorias,
            'titulo' => 'Categorías',
            'singular' => 'categoría',
            'rutaBase' => 'admin.categorias',
            'placeholder' => 'Buscar categoría por nombre...',
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $categoria = Categoria::create($this->validar($request));

        // Creación rápida desde el formulario de inventario (fetch): devuelve el registro
        // para que el select lo agregue y lo deje seleccionado.
        if ($request->wantsJson()) {
            return response()->json($categoria, 201);
        }

        return redirect()->route('admin.categorias.index')
            ->with('success', 'Categoría creada correctamente.');
    }

    public function update(Request $request, Categoria $categoria): RedirectResponse
    {
        $categoria->update($this->validar($request, $categoria));

        return redirect()->route('admin.categorias.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        if ($total = $categoria->productos()->count()) {
            return redirect()->route('admin.categorias.index')
                ->with('error', $total === 1
                    ? "No puedes eliminar la categoría «{$categoria->nombre}» porque tienes 1 producto en ella. Primero muévelo a otra categoría desde Inventario."
                    : "No puedes eliminar la categoría «{$categoria->nombre}» porque tienes {$total} productos en ella. Primero muévelos a otra categoría desde Inventario.");
        }

        $categoria->delete();

        return redirect()->route('admin.categorias.index')
            ->with('success', "La categoría «{$categoria->nombre}» fue eliminada.");
    }

    private function validar(Request $request, ?Categoria $categoria = null): array
    {
        return $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categorias', 'nombre')->where('negocio_id', Negocio::actualId())->ignore($categoria),
            ],
        ]);
    }
}
