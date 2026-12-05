<?php

use App\Models\AnulacionVenta;
use App\Models\Categoria;
use App\Models\Cotizacion;
use App\Models\DetalleVenta;
use App\Models\Marca;
use App\Models\Negocio;
use App\Models\Producto;
use App\Models\UnidadMedida;
use App\Models\User;
use App\Models\Ventas;

/*
| Relaciones del modelo Ventas:
|   Ventas  ->belongsTo  User (vendedor, user_id)
|   Ventas  ->belongsTo  User (cliente, cliente_id, opcional)
|   Ventas  ->hasMany    DetalleVenta (detalles)
|   DetalleVenta ->belongsTo Producto
|   Ventas  ->belongsTo  Cotizacion (opcional)
|   Ventas  ->hasMany    AnulacionVenta (anulaciones)
*/

beforeEach(function () {
    $negocio = Negocio::create(['nombre' => 'Ferretería Prueba', 'estado' => true]);

    $this->vendedor = User::factory()->create([
        'name' => 'Lucía Quispe', 'role' => 'vendedor', 'estado' => true, 'negocio_id' => $negocio->id,
    ]);
    $this->cliente = User::factory()->create([
        'name' => 'María Fernández', 'role' => 'cliente', 'estado' => true,
        'negocio_id' => $negocio->id, 'documento' => '45781236',
    ]);

    $this->actingAs($this->vendedor);

    $datos = [
        'marca_id' => Marca::create(['nombre' => 'Truper'])->id,
        'categoria_id' => Categoria::create(['nombre' => 'Herramientas'])->id,
        'unidad_id' => UnidadMedida::create(['nombre' => 'Unidad'])->id,
        'stock' => 10,
    ];
    $this->martillo = Producto::create($datos + ['nombre' => 'Martillo', 'precioventa' => 10]);
    $this->alicate = Producto::create($datos + ['nombre' => 'Alicate', 'precioventa' => 20]);
});

function venderA(?User $cliente, array $items)
{
    return test()->postJson(route('admin.ventas.store'), [
        'tipo_comprobante' => 'nota_venta',
        'cliente_id' => $cliente?->id,
        'items' => $items,
    ]);
}

it('una venta pertenece a su vendedor y a su cliente', function () {
    venderA($this->cliente, [['producto_id' => $this->martillo->id, 'cantidad' => 1]])->assertCreated();

    $venta = Ventas::with(['vendedor', 'cliente'])->firstOrFail();

    expect($venta->vendedor->is($this->vendedor))->toBeTrue()
        ->and($venta->vendedor->name)->toBe('Lucía Quispe')
        ->and($venta->cliente->name)->toBe('María Fernández')
        ->and($venta->cliente_nombre)->toBe('María Fernández')     // copia del nombre en el comprobante
        ->and($venta->cliente_documento)->toBe('45781236');
});

it('sin cliente la venta queda como público general', function () {
    venderA(null, [['producto_id' => $this->martillo->id, 'cantidad' => 1]])->assertCreated();

    $venta = Ventas::firstOrFail();

    expect($venta->cliente)->toBeNull()
        ->and($venta->cliente_nombre)->toBe('Público general');
});

it('una venta tiene muchos detalles y cada detalle apunta a su producto', function () {
    venderA(null, [
        ['producto_id' => $this->martillo->id, 'cantidad' => 2],
        ['producto_id' => $this->alicate->id, 'cantidad' => 1],
    ])->assertCreated();

    $venta = Ventas::with('detalles.producto')->firstOrFail();

    expect($venta->detalles)->toHaveCount(2)
        ->and($venta->detalles->pluck('producto.nombre')->sort()->values()->all())->toBe(['Alicate', 'Martillo'])
        ->and($venta->detalles->first()->venta->is($venta))->toBeTrue()  // relación inversa
        ->and($venta->subtotal)->toBe('40.00')                          // 2×10 + 1×20
        ->and($venta->total)->toBe('47.20');                             // + IGV 18 %
});

it('guarda el precio del momento aunque luego cambie el precio del producto', function () {
    venderA(null, [['producto_id' => $this->martillo->id, 'cantidad' => 1]])->assertCreated();

    $this->martillo->update(['precioventa' => 99]);

    expect(DetalleVenta::firstOrFail()->precio)->toBe('10.00');
});

it('el mismo producto repetido en el carrito se agrupa en un solo detalle', function () {
    venderA(null, [
        ['producto_id' => $this->martillo->id, 'cantidad' => 1],
        ['producto_id' => $this->martillo->id, 'cantidad' => 2],
    ])->assertCreated();

    $detalle = DetalleVenta::sole();

    expect($detalle->cantidad)->toBe(3)
        ->and($this->martillo->fresh()->stock)->toBe(7);
});

it('al borrar una venta se borran sus detalles (cascade)', function () {
    venderA(null, [['producto_id' => $this->martillo->id, 'cantidad' => 1]])->assertCreated();

    Ventas::firstOrFail()->delete();

    expect(DetalleVenta::count())->toBe(0);
});

it('no se puede borrar un producto que ya fue vendido (restrict)', function () {
    venderA(null, [['producto_id' => $this->martillo->id, 'cantidad' => 1]])->assertCreated();

    expect(fn () => $this->martillo->delete())
        ->toThrow(\Illuminate\Database\QueryException::class);

    $this->assertModelExists($this->martillo);
});

it('una venta puede venir de una cotización y tener solicitudes de anulación', function () {
    $cotizacion = Cotizacion::create([
        'codigo' => Cotizacion::siguienteCodigo(),
        'user_id' => $this->vendedor->id,
        'subtotal' => 10, 'igv' => 1.8, 'total' => 11.8,
    ]);

    venderA(null, [['producto_id' => $this->martillo->id, 'cantidad' => 1]])->assertCreated();
    $venta = Ventas::firstOrFail();
    $venta->update(['cotizacion_id' => $cotizacion->id]);

    AnulacionVenta::create([
        'venta_id' => $venta->id,
        'solicitado_por' => $this->vendedor->id,
        'motivo' => 'El cliente devolvió el producto.',
    ]);

    $venta->refresh();

    expect($venta->cotizacion->is($cotizacion))->toBeTrue()
        ->and($cotizacion->venta->is($venta))->toBeTrue()
        ->and($venta->anulaciones)->toHaveCount(1)
        ->and($venta->anulaciones->first()->solicitante->name)->toBe('Lucía Quispe')
        ->and($venta->tieneAnulacionPendiente())->toBeTrue();
});
