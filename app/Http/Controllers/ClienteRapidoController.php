<?php

namespace App\Http\Controllers;

use App\Models\Negocio;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ClienteRapidoController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'documento' => [
                'nullable',
                'string',
                'regex:/^(?:\d{8}|\d{11})$/',
                Rule::unique('users', 'documento')->where('negocio_id', Negocio::actualId()),
            ],
            'direccion' => ['nullable', 'string', 'max:255'],
        ], [
            'documento.regex' => 'El documento debe ser un DNI de 8 dígitos o un RUC de 11 dígitos.',
            'documento.unique' => 'Ya existe un cliente registrado con este documento.',
        ]);

        $cliente = User::create([
            'name' => $datos['name'],
            'email' => null,
            'password' => Str::random(40),
            'role' => 'cliente',
            'negocio_id' => Negocio::actualId(),
            'estado' => true,
            'documento' => $datos['documento'] ?? null,
            'direccion' => $datos['direccion'] ?? null,
        ]);

        return response()->json([
            'cliente' => $cliente->only(['id', 'name', 'documento', 'direccion']),
        ], 201);
    }
}
