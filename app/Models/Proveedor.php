<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Proveedor (a quien se le compra mercadería).
 */
#[Fillable(['ruc', 'razon_social', 'descripcion', 'email', 'telefono', 'direccion', 'contacto', 'estado'])]
class Proveedor extends Model
{
    use HasFactory;

    protected $table = 'proveedor';

    protected function casts(): array
    {
        return [
            'estado' => 'boolean',
        ];
    }
}
