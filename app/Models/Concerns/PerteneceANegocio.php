<?php

namespace App\Models\Concerns;

use App\Models\Negocio;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Multitenant: cada registro pertenece a un negocio.
 *
 * - Al consultar, solo se ven los registros del negocio del usuario conectado.
 * - Al crear, se guarda solo el negocio_id del usuario conectado.
 * - El superadmin (y la consola, p. ej. seeders) no tiene filtro.
 */
trait PerteneceANegocio
{
    protected static function bootPerteneceANegocio(): void
    {
        static::addGlobalScope('negocio', function (Builder $query) {
            if (Negocio::hayFiltro()) {
                $query->where($query->qualifyColumn('negocio_id'), Negocio::actualId());
            }
        });

        static::creating(function ($modelo) {
            if ($modelo->negocio_id === null && Negocio::hayFiltro()) {
                $modelo->negocio_id = Negocio::actualId();
            }
        });
    }

    public function negocio(): BelongsTo
    {
        return $this->belongsTo(Negocio::class);
    }
}
