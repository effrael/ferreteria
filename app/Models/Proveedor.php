<?php

namespace App\Models;

use App\Models\Concerns\PerteneceANegocio;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Proveedor (a quien se le compra mercadería).
 */
#[Fillable(['negocio_id', 'ruc', 'razon_social', 'descripcion', 'email', 'telefono', 'direccion', 'contacto', 'estado'])]
class Proveedor extends Model
{
    use PerteneceANegocio, HasFactory;

    protected $table = 'proveedor';

    protected function casts(): array
    {
        return [
            'estado' => 'boolean',
        ];
    }
}
