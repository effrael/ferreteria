<?php

namespace App\Http\Controllers;

use App\Models\Negocio;
use App\Models\Proveedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProveedorController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $request->input('buscar');

        $proveedores = Proveedor::query()
            ->when($buscar, fn ($q) => $q->where(fn ($q) => $q
                ->where('razon_social', 'like', "%{$buscar}%")
                ->orWhere('ruc', 'like', "%{$buscar}%")))
            ->orderBy('razon_social')
            ->paginate(10)
            ->withQueryString();

        return view('admin.proveedores.index', compact('proveedores'));
    }

    public function create(): View
    {
        $proveedor = new Proveedor(['estado' => true]);

        return view('admin.proveedores.create', compact('proveedor'));
    }

    public function store(Request $request): RedirectResponse
    {
        Proveedor::create($this->validar($request));

        return redirect()->route('admin.proveedores.index')
            ->with('success', 'Proveedor registrado correctamente.');
    }

    public function edit(Proveedor $proveedor): View
    {
        return view('admin.proveedores.edit', compact('proveedor'));
    }

    public function update(Request $request, Proveedor $proveedor): RedirectResponse
    {
        $proveedor->update($this->validar($request, $proveedor));

        return redirect()->route('admin.proveedores.index')
            ->with('success', 'Proveedor actualizado correctamente.');
    }

    /**
     * Activa / desactiva el proveedor (no se borra: más adelante tendrá compras asociadas).
     */
    public function destroy(Proveedor $proveedor): RedirectResponse
    {
        $nuevoEstado = ! $proveedor->estado;
        $proveedor->update(['estado' => $nuevoEstado]);

        $accion = $nuevoEstado ? 'activado' : 'desactivado';

        return redirect()->route('admin.proveedores.index')
            ->with('success', "El proveedor «{$proveedor->razon_social}» fue {$accion}.");
    }

    private function validar(Request $request, ?Proveedor $proveedor = null): array
    {
        return $request->validate([
            'ruc' => [
                'required',
                'digits:11',
                Rule::unique('proveedor', 'ruc')->where('negocio_id', Negocio::actualId())->ignore($proveedor),
            ],
            'razon_social' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'email' => ['nullable', 'email', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\s-]+$/'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'contacto' => ['nullable', 'string', 'max:100'],
            'estado' => ['boolean'],
        ], [
            'ruc.digits' => 'El RUC debe tener exactamente 11 dígitos.',
            'ruc.unique' => 'Ya existe un proveedor con ese RUC.',
        ], [
            'ruc' => 'RUC',
            'razon_social' => 'razón social',
            'descripcion' => 'descripción',
            'telefono' => 'teléfono',
            'direccion' => 'dirección',
            'contacto' => 'persona de contacto',
        ]);
    }
}
