<?php

namespace App\Models;

use App\Models\Concerns\PerteneceANegocio;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Solicitud de anulación de una venta (proceso secundario).
 * pendiente → aprobada (la venta queda anulada y se repone el stock) | rechazada.
 */
#[Table('anulaciones_venta')]
#[Fillable(['negocio_id', 'venta_id', 'solicitado_por', 'motivo', 'estado', 'atendido_por', 'respuesta', 'atendido_at'])]
class AnulacionVenta extends Model
{
    use PerteneceANegocio;

    public const PENDIENTE = 'pendiente';
    public const APROBADA = 'aprobada';
    public const RECHAZADA = 'rechazada';

    protected function casts(): array
    {
        return [
            'atendido_at' => 'datetime',
        ];
    }

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Ventas::class, 'venta_id');
    }

    public function solicitante(): BelongsTo
    {
        return $this->belongsTo(User::class, 'solicitado_por');
    }

    public function atendidoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'atendido_por');
    }

    public function estaPendiente(): bool
    {
        return $this->estado === self::PENDIENTE;
    }
}
