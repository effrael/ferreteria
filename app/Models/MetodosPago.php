<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('metodos_pagos')]
#[Fillable([
    'nombre',
    'tipo',
    'numero_cuenta',
    'imagen_qr',
    'cuentas_bancarias',
    'estado',
])]
class MetodosPago extends Model
{
    protected function casts(): array
    {
        return [
            'cuentas_bancarias' => 'array',
            'estado' => 'boolean',
        ];
    }
}
