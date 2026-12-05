<?php

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\UnidadMedida;
use App\Models\User;
use App\Models\Ventas;

function prepararPuntoDeVenta(): array
{
    $vendedor = User::factory()->create([
        'role' => 'administrador',
        'estado' => true,
    ]);
    $categoria = Categoria::create(['nombre' => 'Herramientas']);
    $marca = Marca::create(['nombre' => 'FerreMax']);
    $unidad = UnidadMedida::create(['nombre' => 'Unidad']);
    $producto = Producto::create([
        'nombre' => 'Martillo',
        'codigo' => 'MAR-001',
        'marca_id' => $marca->id,
        'categoria_id' => $categoria->id,
        'unidad_id' => $unidad->id,
        'precioventa' => 10,
        'preciocompra' => 5,
        'stock' => 5,
    ]);
    return compact('vendedor', 'producto');
}

it('registra la venta por el total sin pedir método de pago', function () {
    ['vendedor' => $vendedor, 'producto' => $producto] = prepararPuntoDeVenta();

    $response = $this->actingAs($vendedor)->postJson(route('admin.ventas.store'), [
        'tipo_comprobante' => 'nota_venta',
        'items' => [['producto_id' => $producto->id, 'cantidad' => 1]],
    ]);

    $response->assertCreated()->assertJsonPath('venta.total', '11.80');
    $venta = Ventas::query()->firstOrFail();
    expect($venta->total)->toBe('11.80')
        ->and($venta->cliente_nombre)->toBe('Público general')
        ->and($producto->fresh()->stock)->toBe(4);
});

it('rechaza la venta si no hay stock suficiente', function () {
    ['vendedor' => $vendedor, 'producto' => $producto] = prepararPuntoDeVenta();

    $this->actingAs($vendedor)->postJson(route('admin.ventas.store'), [
        'tipo_comprobante' => 'nota_venta',
        'items' => [['producto_id' => $producto->id, 'cantidad' => 6]],
    ])->assertUnprocessable()->assertJsonValidationErrors('items');

    $this->assertDatabaseCount('ventas', 0);
    expect($producto->fresh()->stock)->toBe(5);
});

it('el punto de venta ya no muestra el selector de método de pago', function () {
    ['vendedor' => $vendedor] = prepararPuntoDeVenta();

    $this->actingAs($vendedor)->get(route('admin.vender.index'))
        ->assertOk()
        ->assertDontSee('Selecciona un método de pago')
        ->assertSee('Registrar venta')
        ->assertSee('Tipo de comprobante')
        ->assertSee('Guardar cliente para próximas ventas');
});

it('ya no existe el módulo de métodos de pago', function () {
    expect(\Illuminate\Support\Facades\Route::has('admin.metodos-pago.index'))->toBeFalse();
});

it('guarda los datos de boleta y muestra el comprobante', function () {
    ['vendedor' => $vendedor, 'producto' => $producto] = prepararPuntoDeVenta();

    $response = $this->actingAs($vendedor)->postJson(route('admin.ventas.store'), [
        'tipo_comprobante' => 'boleta',
        'cliente_documento' => '12345678',
        'cliente_nombre' => 'María Pérez',
        'items' => [['producto_id' => $producto->id, 'cantidad' => 1]],
    ]);

    $response->assertCreated()
        ->assertJsonPath('venta.numero', 'V-00000001')
        ->assertJsonPath('venta.tipo_comprobante', 'Boleta')
        ->assertJsonPath('venta.cliente_documento', '12345678')
        ->assertJsonPath('venta.cliente_nombre', 'María Pérez')
        ->assertJsonPath('venta.detalles.0.nombre', 'Martillo');

    $venta = Ventas::query()->firstOrFail();
    $this->assertDatabaseHas('ventas', [
        'id' => $venta->id,
        'tipo_comprobante' => 'boleta',
        'cliente_documento' => '12345678',
        'cliente_nombre' => 'María Pérez',
    ]);

    $this->actingAs($vendedor)->get(route('admin.ventas.show', $venta))
        ->assertOk()
        ->assertSee('Imprimir comprobante')
        ->assertSee('María Pérez');
});

it('valida los datos tributarios requeridos para una factura', function () {
    ['vendedor' => $vendedor, 'producto' => $producto] = prepararPuntoDeVenta();

    $response = $this->actingAs($vendedor)->postJson(route('admin.ventas.store'), [
        'tipo_comprobante' => 'factura',
        'cliente_documento' => '12345678',
        'cliente_nombre' => 'Ferretería Demo',
        'items' => [['producto_id' => $producto->id, 'cantidad' => 1]],
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['cliente_documento', 'cliente_direccion']);
    $this->assertDatabaseCount('ventas', 0);
    expect($producto->fresh()->stock)->toBe(5);
});

it('guarda el RUC, la razón social y la dirección de la factura', function () {
    ['vendedor' => $vendedor, 'producto' => $producto] = prepararPuntoDeVenta();

    $response = $this->actingAs($vendedor)->postJson(route('admin.ventas.store'), [
        'tipo_comprobante' => 'factura',
        'cliente_documento' => '20123456789',
        'cliente_nombre' => 'Ferretería Demo S.A.C.',
        'cliente_direccion' => 'Av. Los Álamos 123',
        'items' => [['producto_id' => $producto->id, 'cantidad' => 1]],
    ]);

    $response->assertCreated()
        ->assertJsonPath('venta.tipo_comprobante', 'Factura')
        ->assertJsonPath('venta.cliente_documento', '20123456789')
        ->assertJsonPath('venta.cliente_direccion', 'Av. Los Álamos 123');

    $this->assertDatabaseHas('ventas', [
        'tipo_comprobante' => 'factura',
        'cliente_documento' => '20123456789',
        'cliente_nombre' => 'Ferretería Demo S.A.C.',
        'cliente_direccion' => 'Av. Los Álamos 123',
    ]);
});

it('registra un cliente desde el punto de venta sin exigir correo', function () {
    ['vendedor' => $vendedor] = prepararPuntoDeVenta();

    $response = $this->actingAs($vendedor)->postJson(route('admin.ventas.clientes.store'), [
        'name' => 'Construcciones Lima',
        'documento' => '20123456789',
        'direccion' => 'Av. Los Álamos 123',
    ]);

    $response->assertCreated()
        ->assertJsonPath('cliente.name', 'Construcciones Lima')
        ->assertJsonPath('cliente.documento', '20123456789')
        ->assertJsonPath('cliente.direccion', 'Av. Los Álamos 123');

    $this->assertDatabaseHas('users', [
        'name' => 'Construcciones Lima',
        'email' => null,
        'documento' => '20123456789',
        'role' => 'cliente',
        'estado' => true,
    ]);
});

it('restringe el registro rápido de clientes a personal de ventas', function () {
    $cliente = User::factory()->create([
        'role' => 'cliente',
        'estado' => true,
    ]);

    $this->actingAs($cliente)
        ->postJson(route('admin.ventas.clientes.store'), ['name' => 'Cliente no autorizado'])
        ->assertForbidden();

    $this->assertDatabaseCount('users', 1);
});

it('acepta boleta con DNI de 8 dígitos o con RUC de 11, y rechaza otros largos', function () {
    $vendedor = \App\Models\User::factory()->create(['role' => 'vendedor', 'estado' => true]);
    $producto = \App\Models\Producto::create([
        'nombre' => 'Cinta aislante', 'codigo' => 'CIN-001', 'precioventa' => 5, 'preciocompra' => 3, 'stock' => 10,
        'categoria_id' => \App\Models\Categoria::create(['nombre' => 'Eléctricos'])->id,
        'marca_id' => \App\Models\Marca::create(['nombre' => '3M'])->id,
        'unidad_id' => \App\Models\UnidadMedida::create(['nombre' => 'Unidad'])->id,
    ]);
    $venta = fn (string $documento) => $this->actingAs($vendedor)->postJson(route('admin.ventas.store'), [
        'tipo_comprobante' => 'boleta',
        'cliente_documento' => $documento,
        'cliente_nombre' => 'Cliente de prueba',
        'items' => [['producto_id' => $producto->id, 'cantidad' => 1]],
    ]);

    $venta('70934108')->assertCreated();
    $venta('20604567891')->assertCreated();
    $venta('123456789')->assertUnprocessable()->assertJsonValidationErrors('cliente_documento');
});
