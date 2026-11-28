<?php

namespace App\Http\Controllers;

use App\Models\MetodosPago;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MetodosPagoController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $request->input('buscar');

        $metodosPago = MetodosPago::where('nombre', 'like', "%{$buscar}%")
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('admin.metodos-pago.index', compact('metodosPago'));
    }

    public function create(): View
    {
        $metodosPago = new MetodosPago(['estado' => true]);

        return view('admin.metodos-pago.create', compact('metodosPago'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);
        if ($request->hasFile('imagen_qr')) {
            $datos['imagen_qr'] = $request->file('imagen_qr')->store('metodos-pago/qr', 'public');
        } else {
            unset($datos['imagen_qr']);
        }

        MetodosPago::create($datos);

        return redirect()->route('admin.metodos-pago.index')
            ->with('success', 'Método de pago registrado correctamente.');
    }

    public function show(MetodosPago $metodosPago): View
    {
        return view('admin.metodos-pago.show', compact('metodosPago'));
    }

    public function edit(MetodosPago $metodosPago): View
    {
        return view('admin.metodos-pago.edit', compact('metodosPago'));
    }

    public function update(Request $request, MetodosPago $metodosPago): RedirectResponse
    {
        $datos = $this->validar($request, $metodosPago);
        $imagenAnterior = $metodosPago->imagen_qr;

        if ($request->hasFile('imagen_qr')) {
            $datos['imagen_qr'] = $request->file('imagen_qr')->store('metodos-pago/qr', 'public');
        } else {
            unset($datos['imagen_qr']);
        }

        $metodosPago->update($datos);

        if (isset($datos['imagen_qr']) && $imagenAnterior) {
            Storage::disk('public')->delete($imagenAnterior);
        }

        return redirect()->route('admin.metodos-pago.index')
            ->with('success', 'Método de pago actualizado correctamente.');
    }

    public function destroy(MetodosPago $metodosPago): RedirectResponse
    {
        $metodosPago->update(['estado' => false]);

        return redirect()->route('admin.metodos-pago.index')
            ->with('success', "El método de pago «{$metodosPago->nombre}» fue desactivado.");
    }

    private function validar(Request $request, ?MetodosPago $metodosPago = null): array
    {
        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('metodos_pagos', 'nombre')->ignore($metodosPago),
            ],
            'tipo' => ['nullable', Rule::in(['efectivo', 'billetera', 'transferencia', 'tarjeta'])],
            'numero_cuenta' => ['nullable', 'string', 'max:100'],
            'imagen_qr' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
            'cuentas_bancarias' => ['nullable', 'array:BCP,Interbank,BBVA,Scotiabank'],
            'cuentas_bancarias.*' => ['array'],
            'cuentas_bancarias.*.tipo_cuenta' => [
                'nullable',
                'required_with:cuentas_bancarias.*.numero,cuentas_bancarias.*.cci,cuentas_bancarias.*.titular',
                Rule::in(['corriente', 'ahorros']),
            ],
            'cuentas_bancarias.*.numero' => [
                'nullable',
                'string',
                'max:34',
                'required_with:cuentas_bancarias.*.tipo_cuenta,cuentas_bancarias.*.cci,cuentas_bancarias.*.titular',
            ],
            'cuentas_bancarias.*.cci' => [
                'nullable',
                'string',
                'regex:/^\d{20}$/',
                'required_with:cuentas_bancarias.*.tipo_cuenta,cuentas_bancarias.*.numero,cuentas_bancarias.*.titular',
            ],
            'cuentas_bancarias.*.titular' => [
                'nullable',
                'string',
                'max:150',
                'required_with:cuentas_bancarias.*.tipo_cuenta,cuentas_bancarias.*.numero,cuentas_bancarias.*.cci',
            ],
            'estado' => ['boolean'],
        ]);

        $cuentasBancarias = array_filter(
            $datos['cuentas_bancarias'] ?? [],
            fn (array $cuenta) => collect($cuenta)->contains(fn ($valor) => filled($valor)),
        );
        $datos['cuentas_bancarias'] = $cuentasBancarias ?: null;

        return $datos;
    }
}
