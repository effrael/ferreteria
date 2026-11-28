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

it('crea una cotización sin cobrar ni descontar stock, aunque pida más del stock', function () {
    $vendedor = User::factory()->create(['role' => 'vendedor', 'estado' => true]);
    $producto = productoCotizable();

    $this->actingAs($vendedor)->post(route('admin.cotizaciones.store'), [
        'cliente_nombre' => 'Constructora Prueba',
        'items' => [['producto_id' => $producto->id, 'cantidad' => 8]],
    ])->assertRedirect();

    $cotizacion = Cotizacion::firstOrFail();
    expect((float) $cotizacion->subtotal)->toBe(80.0)
        ->and((float) $cotizacion->total)->toBe(94.4)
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
