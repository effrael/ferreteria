<?php

namespace App\Models;

use App\Models\Concerns\PerteneceANegocio;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['negocio_id', 'nombre'])]
class UnidadMedida extends Model
{
    use PerteneceANegocio;

    protected $table = 'unidadmedidas';

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'unidad_id');
    }
}