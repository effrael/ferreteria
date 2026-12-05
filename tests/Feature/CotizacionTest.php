<?php

use App\Models\Categoria;
use App\Models\Cotizacion;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\UnidadMedida;
use App\Models\User;
use App\Models\Ventas;

function productoCotizable(array $extra = []): Producto
{
    return Producto::create($extra + [
        'nombre' => 'Martillo',
        'codigo' => 'MAR-001',
        'marca_id' => Marca::create(['nombre' => 'FerreMax'])->id,
        'categoria_id' => Categoria::create(['nombre' => 'Herramientas'])->id,
        'unidad_id' => UnidadMedida::create(['nombre' => 'Unidad'])->id,
        'precioventa' => 10,
        'preciocompra' => 5,
        'stock' => 5,
    ]);
}

it('crea una cotización sin cobrar ni descontar stock', function () {
    $vendedor = User::factory()->create(['role' => 'vendedor', 'estado' => true]);
    $producto = productoCotizable();

    $this->actingAs($vendedor)->post(route('admin.cotizaciones.store'), [
        'cliente_nombre' => 'Constructora Prueba',
        'items' => [['producto_id' => $producto->id, 'cantidad' => 5]],
    ])->assertRedirect();

    $cotizacion = Cotizacion::firstOrFail();
    expect((float) $cotizacion->subtotal)->toBe(50.0)
        ->and((float) $cotizacion->total)->toBe(59.0)
        ->and($producto->fresh()->stock)->toBe(5)
        ->and(Ventas::count())->toBe(0);
});

it('edita una cotización reemplazando sus productos', function () {
    $vendedor = User::factory()->create(['role' => 'vendedor', 'estado' => true]);
    $producto = productoCotizable();

    $this->actingAs($vendedor)->post(route('admin.cotizaciones.store'), [
        'items' => [['producto_id' => $producto->id, 'cantidad' => 2]],
    ]);
    $cotizacion = Cotizacion::firstOrFail();

    $this->get(route('admin.cotizaciones.edit', $cotizacion))->assertOk()->assertSee('Editar cotización');

    $this->put(route('admin.cotizaciones.update', $cotizacion), [
        'cliente_nombre' => 'Juan Pérez',
        'items' => [['producto_id' => $producto->id, 'cantidad' => 3]],
    ])->assertRedirect(route('admin.cotizaciones.show', $cotizacion));

    $cotizacion->refresh();
    expect($cotizacion->cliente_nombre)->toBe('Juan Pérez')
        ->and($cotizacion->detalles()->count())->toBe(1)
        ->and($cotizacion->detalles()->first()->cantidad)->toBe(3)
        ->and((float) $cotizacion->subtotal)->toBe(30.0);
});

it('genera el documento imprimible y ya no existe la ruta de pago', function () {
    $vendedor = User::factory()->create(['role' => 'vendedor', 'estado' => true]);
    $producto = productoCotizable();

    $this->actingAs($vendedor)->post(route('admin.cotizaciones.store'), [
        'cliente_nombre' => 'María Fernández',
        'items' => [['producto_id' => $producto->id, 'cantidad' => 1]],
    ]);
    $cotizacion = Cotizacion::firstOrFail();

    $this->get(route('admin.cotizaciones.imprimir', $cotizacion))
        ->assertOk()
        ->assertSee($cotizacion->codigo)
        ->assertSee('María Fernández')
        ->assertSee('Martillo')
        ->assertSee('no es un comprobante de pago');

    $this->get(route('admin.cotizaciones.show', $cotizacion))
        ->assertOk()
        ->assertDontSee('Continuar al pago');

    expect(\Illuminate\Support\Facades\Route::has('admin.cotizaciones.pago'))->toBeFalse();
});

it('elimina una cotización', function () {
    $vendedor = User::factory()->create(['role' => 'vendedor', 'estado' => true]);
    $producto = productoCotizable();

    $this->actingAs($vendedor)->post(route('admin.cotizaciones.store'), [
        'items' => [['producto_id' => $producto->id, 'cantidad' => 1]],
    ]);

    $this->delete(route('admin.cotizaciones.destroy', Cotizacion::firstOrFail()))
        ->assertRedirect(route('admin.cotizaciones.index'));

    expect(Cotizacion::count())->toBe(0);
});

it('no registra una cotización sin productos', function () {
    $vendedor = User::factory()->create(['role' => 'vendedor', 'estado' => true]);

    $this->actingAs($vendedor)->post(route('admin.cotizaciones.store'), [
        'cliente_nombre' => 'Sin productos',
        'items' => [],
    ])->assertSessionHasErrors('items');

    expect(Cotizacion::count())->toBe(0);
});

it('el almacenero no puede acceder a cotizaciones', function () {
    $almacenero = User::factory()->create(['role' => 'almacenero', 'estado' => true]);

    $this->actingAs($almacenero)->get(route('admin.cotizaciones.index'))->assertForbidden();
});

it('no permite cotizar más unidades que el stock disponible', function () {
    $vendedor = User::factory()->create(['role' => 'vendedor', 'estado' => true]);
    $producto = productoCotizable();     // stock = 5

    $this->actingAs($vendedor)->post(route('admin.cotizaciones.store'), [
        'items' => [['producto_id' => $producto->id, 'cantidad' => 1000]],
    ])->assertSessionHasErrors([
        'items' => 'Stock insuficiente de Martillo: pediste 1000 y solo hay 5 disponibles.',
    ]);

    // Dos líneas del mismo producto se suman: 3 + 3 = 6 > 5.
    $this->post(route('admin.cotizaciones.store'), [
        'items' => [
            ['producto_id' => $producto->id, 'cantidad' => 3],
            ['producto_id' => $producto->id, 'cantidad' => 3],
        ],
    ])->assertSessionHasErrors('items');

    expect(Cotizacion::count())->toBe(0);
});

it('no permite cotizar un producto con stock agotado', function () {
    $vendedor = User::factory()->create(['role' => 'vendedor', 'estado' => true]);
    $producto = productoCotizable(['stock' => 0]);

    $this->actingAs($vendedor)->post(route('admin.cotizaciones.store'), [
        'items' => [['producto_id' => $producto->id, 'cantidad' => 1]],
    ])->assertSessionHasErrors(['items' => 'El producto Martillo tiene el stock agotado.']);
});

it('el detalle marca en rojo los productos sin stock suficiente', function () {
    $vendedor = User::factory()->create(['role' => 'vendedor', 'estado' => true]);
    $martillo = productoCotizable();     // stock = 5
    $alicate = productoCotizable([
        'nombre' => 'Alicate', 'codigo' => 'ALI-001',
        'marca_id' => $martillo->marca_id, 'categoria_id' => $martillo->categoria_id, 'unidad_id' => $martillo->unidad_id,
    ]);

    $this->actingAs($vendedor)->post(route('admin.cotizaciones.store'), [
        'items' => [
            ['producto_id' => $martillo->id, 'cantidad' => 4],
            ['producto_id' => $alicate->id, 'cantidad' => 2],
        ],
    ]);
    $cotizacion = Cotizacion::firstOrFail();

    $this->get(route('admin.cotizaciones.show', $cotizacion))
        ->assertOk()
        ->assertSee('Disponible (5)')
        ->assertDontSee('No hay stock suficiente');

    // Después se vendió parte del stock: el detalle lo advierte.
    $martillo->update(['stock' => 3]);
    $alicate->update(['stock' => 0]);

    $this->get(route('admin.cotizaciones.show', $cotizacion))
        ->assertOk()
        ->assertSee('No hay stock suficiente para atender esta cotización')
        ->assertSee('No se dispone del stock (3 disponibles)')
        ->assertSee('Stock agotado');
});
