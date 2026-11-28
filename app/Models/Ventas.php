<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// La clase es plural, así que fijamos la tabla explícitamente.
#[Table('ventas')]
#[Fillable([
    'numero',
    'user_id',
    'cliente_id',
    'cotizacion_id',   // módulo cotizaciones
    'metodo_pago',     // módulo cotizaciones: nombre del método (texto)
    'metodo_pago_id',  // punto de venta: FK a metodos_pagos
    'numero_operacion',
    'banco_destino',
    'comprobante_pago',
    'tipo_comprobante',
    'cliente_documento',
    'cliente_nombre',
    'cliente_direccion',
    'titular_pago',
    'subtotal',
    'descuento',
    'envio',
    'igv',
    'total',
    'monto_recibido',
    'vuelto',
    'estado',
])]
class Ventas extends Model
{
    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'descuento' => 'decimal:2',
            'envio' => 'decimal:2',
            'igv' => 'decimal:2',
            'total' => 'decimal:2',
            'monto_recibido' => 'decimal:2',
            'vuelto' => 'decimal:2',
            'estado' => 'boolean', // true = válida, false = anulada
        ];
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleVenta::class, 'venta_id');
    }

    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }

    public function cotizacion(): BelongsTo
    {
        return $this->belongsTo(Cotizacion::class, 'cotizacion_id');
    }

    public function metodoPago(): BelongsTo
    {
        return $this->belongsTo(MetodosPago::class, 'metodo_pago_id');
    }
}
