<?php

namespace App\Models;

use App\Models\Concerns\PerteneceANegocio;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
#[Fillable(['negocio_id', 'nombre'])]
class Categoria extends Model
{
    use PerteneceANegocio;

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class);
    }
}
