<?php

namespace App\Models;

use App\Models\Concerns\PerteneceANegocio;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Table('cotizaciones')]
#[Fillable([
    'negocio_id',
    'codigo',
    'user_id',
    'cliente_documento',
    'cliente_nombre',
    'cliente_contacto',
    'subtotal',
    'descuento',
    'envio',
    'igv',
    'total',
    'estado',
])]
class Cotizacion extends Model
{
    use PerteneceANegocio;

    /**
     * Correlativo de la cotización: COT-00001, ...
     */
    public static function siguienteCodigo(): string
    {
        $ultimo = static::lockForUpdate()->max('codigo');
        $n = $ultimo ? (int) substr($ultimo, 4) : 0;

        return 'COT-' . str_pad((string) ($n + 1), 5, '0', STR_PAD_LEFT);
    }

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'descuento' => 'decimal:2',
            'envio' => 'decimal:2',
            'igv' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(CotizacionDetalle::class, 'cotizacion_id');
    }

    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Solo cotizaciones antiguas pueden tener venta: antes se cobraban desde aquí.
    public function venta(): HasOne
    {
        return $this->hasOne(Ventas::class, 'cotizacion_id');
    }

    // Las cotizaciones 'pagada' vienen del flujo anterior y ya no se tocan.
    public function esEditable(): bool
    {
        return $this->estado !== 'pagada';
    }

    // Fecha hasta la que se respetan los precios cotizados.
    public function venceEl(): \Illuminate\Support\Carbon
    {
        return $this->created_at->copy()->addDays(\App\Http\Controllers\CotizacionController::DIAS_VIGENCIA)->endOfDay();
    }

    public function estaVigente(): bool
    {
        return now()->lessThanOrEqualTo($this->venceEl());
    }
}
