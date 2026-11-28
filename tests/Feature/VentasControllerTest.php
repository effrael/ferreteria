<?php

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\MetodosPago;
use App\Models\Producto;
use App\Models\UnidadMedida;
use App\Models\User;
use App\Models\Ventas;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function prepararPuntoDeVenta(string $tipo, ?string $nombre = null): array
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
    $metodo = MetodosPago::create([
        'nombre' => $nombre ?? ucfirst($tipo),
        'tipo' => $tipo,
        'estado' => true,
    ]);

    return compact('vendedor', 'producto', 'metodo');
}

it('calcula y guarda el vuelto de una venta en efectivo', function () {
    ['vendedor' => $vendedor, 'producto' => $producto, 'metodo' => $metodo] = prepararPuntoDeVenta('efectivo');

    $response = $this->actingAs($vendedor)->postJson(route('admin.ventas.store'), [
        'metodo_pago_id' => $metodo->id,
        'tipo_comprobante' => 'nota_venta',
        'monto_recibido' => 20,
        'items' => [['producto_id' => $producto->id, 'cantidad' => 1]],
    ]);

    $response->assertCreated()
        ->assertJsonPath('venta.monto_recibido', '20.00')
        ->assertJsonPath('venta.vuelto', '8.20');
    $venta = Ventas::query()->firstOrFail();
    expect($venta->monto_recibido)->toBe('20.00')
        ->and($venta->vuelto)->toBe('8.20')
        ->and($venta->tipo_comprobante)->toBe('nota_venta')
        ->and($venta->cliente_nombre)->toBe('Público general')
        ->and($producto->fresh()->stock)->toBe(4);
});

it('rechaza un pago en efectivo menor al total sin afectar el stock', function () {
    ['vendedor' => $vendedor, 'producto' => $producto, 'metodo' => $metodo] = prepararPuntoDeVenta('efectivo');

    $response = $this->actingAs($vendedor)->postJson(route('admin.ventas.store'), [
        'metodo_pago_id' => $metodo->id,
        'tipo_comprobante' => 'nota_venta',
        'monto_recibido' => 11.79,
        'items' => [['producto_id' => $producto->id, 'cantidad' => 1]],
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('monto_recibido');
    $this->assertDatabaseCount('ventas', 0);
    expect($producto->fresh()->stock)->toBe(5);
});

it('exige y guarda el número de operación para una billetera', function () {
    ['vendedor' => $vendedor, 'producto' => $producto, 'metodo' => $metodo] = prepararPuntoDeVenta('billetera', 'Yape');

    $response = $this->actingAs($vendedor)->postJson(route('admin.ventas.store'), [
        'metodo_pago_id' => $metodo->id,
        'tipo_comprobante' => 'nota_venta',
        'items' => [['producto_id' => $producto->id, 'cantidad' => 1]],
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('numero_operacion');
    $this->assertDatabaseCount('ventas', 0);
    expect($producto->fresh()->stock)->toBe(5);
});

it('guarda los datos de una venta pagada con billetera', function () {
    ['vendedor' => $vendedor, 'producto' => $producto, 'metodo' => $metodo] = prepararPuntoDeVenta('billetera', 'Yape');

    $response = $this->actingAs($vendedor)->postJson(route('admin.ventas.store'), [
        'metodo_pago_id' => $metodo->id,
        'tipo_comprobante' => 'nota_venta',
        'numero_operacion' => 'YP-12345',
        'items' => [['producto_id' => $producto->id, 'cantidad' => 1]],
    ]);

    $response->assertCreated()
        ->assertJsonPath('venta.numero_operacion', 'YP-12345')
        ->assertJsonPath('venta.monto_recibido', '11.80')
        ->assertJsonPath('venta.vuelto', '0.00');
    $this->assertDatabaseHas('ventas', [
        'numero_operacion' => 'YP-12345',
        'metodo_pago_id' => $metodo->id,
    ]);
    expect($producto->fresh()->stock)->toBe(4);
});

it('exige banco destino y número de operación para una transferencia', function () {
    ['vendedor' => $vendedor, 'producto' => $producto, 'metodo' => $metodo] = prepararPuntoDeVenta('transferencia', 'Transferencia bancaria');

    $response = $this->actingAs($vendedor)->postJson(route('admin.ventas.store'), [
        'metodo_pago_id' => $metodo->id,
        'tipo_comprobante' => 'nota_venta',
        'items' => [['producto_id' => $producto->id, 'cantidad' => 1]],
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['numero_operacion', 'banco_destino']);
    $this->assertDatabaseCount('ventas', 0);
    expect($producto->fresh()->stock)->toBe(5);
});

it('guarda la cuenta destino y el comprobante opcional de una transferencia', function () {
    ['vendedor' => $vendedor, 'producto' => $producto, 'metodo' => $metodo] = prepararPuntoDeVenta('transferencia', 'Transferencia bancaria');
    $metodo->update([
        'cuentas_bancarias' => [
            'BCP' => [
                'tipo_cuenta' => 'corriente',
                'numero' => '193000123456',
                'cci' => '00219300012345678901',
                'titular' => 'Ferretería Demo S.A.C.',
            ],
        ],
    ]);
    Storage::fake('public');

    $response = $this->actingAs($vendedor)->post(route('admin.ventas.store'), [
        'metodo_pago_id' => $metodo->id,
        'tipo_comprobante' => 'nota_venta',
        'numero_operacion' => 'TR-12345',
        'banco_destino' => 'BCP',
        'banco_origen' => 'Interbank',
        'comprobante_pago' => UploadedFile::fake()->image('transferencia.png'),
        'items' => [['producto_id' => $producto->id, 'cantidad' => 1]],
    ]);

    $response->assertCreated()
        ->assertJsonPath('venta.numero_operacion', 'TR-12345')
        ->assertJsonPath('venta.banco_destino', 'BCP');

    $venta = Ventas::query()->firstOrFail();
    $this->assertDatabaseHas('ventas', [
        'id' => $venta->id,
        'numero_operacion' => 'TR-12345',
        'banco_destino' => 'BCP',
    ]);
    expect($venta->comprobante_pago)->not->toBeEmpty();
    Storage::disk('public')->assertExists($venta->comprobante_pago);
    expect($producto->fresh()->stock)->toBe(4);
});

it('muestra en el punto de venta los datos configurados del método de pago', function () {
    ['vendedor' => $vendedor] = prepararPuntoDeVenta('billetera', 'Yape');
    MetodosPago::query()->where('nombre', 'Yape')->update([
        'numero_cuenta' => '999888777',
        'imagen_qr' => 'metodos-pago/qr/yape.png',
    ]);

    $response = $this->actingAs($vendedor)->get(route('admin.vender.index'));

    $response->assertOk()
        ->assertSee('999888777')
        ->assertSee('yape.png')
        ->assertSee('N° de operación')
        ->assertSee('Tipo de comprobante')
        ->assertSee('Guardar cliente para próximas ventas');
});

it('incluye las cuentas bancarias configuradas en los datos del punto de venta', function () {
    ['vendedor' => $vendedor, 'metodo' => $metodo] = prepararPuntoDeVenta('transferencia', 'Transferencia bancaria');
    $metodo->update([
        'cuentas_bancarias' => [
            'BBVA' => [
                'tipo_cuenta' => 'ahorros',
                'numero' => '001122334455',
                'cci' => '01100112233445566778',
                'titular' => 'Ferretería Demo S.A.C.',
            ],
        ],
    ]);

    $this->actingAs($vendedor)->get(route('admin.vender.index'))
        ->assertOk()
        ->assertSee('BBVA')
        ->assertSee('01100112233445566778')
        ->assertSee('Ampliar QR')
        ->assertSee('Monto exacto a transferir');
});

it('guarda los datos de boleta y muestra el ticket completo al cobrar', function () {
    ['vendedor' => $vendedor, 'producto' => $producto, 'metodo' => $metodo] = prepararPuntoDeVenta('billetera', 'Yape');

    $response = $this->actingAs($vendedor)->postJson(route('admin.ventas.store'), [
        'metodo_pago_id' => $metodo->id,
        'tipo_comprobante' => 'boleta',
        'cliente_documento' => '12345678',
        'cliente_nombre' => 'María Pérez',
        'titular_pago' => 'José Pérez',
        'numero_operacion' => 'YP-999',
        'items' => [['producto_id' => $producto->id, 'cantidad' => 1]],
    ]);

    $response->assertCreated()
        ->assertJsonPath('venta.numero', 'V-0000001')
        ->assertJsonPath('venta.tipo_comprobante', 'Boleta')
        ->assertJsonPath('venta.cliente_documento', '12345678')
        ->assertJsonPath('venta.cliente_nombre', 'María Pérez')
        ->assertJsonPath('venta.titular_pago', 'José Pérez')
        ->assertJsonPath('venta.detalles.0.nombre', 'Martillo');

    $venta = Ventas::query()->firstOrFail();
    $this->assertDatabaseHas('ventas', [
        'id' => $venta->id,
        'tipo_comprobante' => 'boleta',
        'cliente_documento' => '12345678',
        'cliente_nombre' => 'María Pérez',
        'titular_pago' => 'José Pérez',
    ]);

    $this->actingAs($vendedor)->get(route('admin.ventas.show', $venta))
        ->assertOk()
        ->assertSee('Imprimir comprobante')
        ->assertSee('María Pérez');
});

it('valida los datos tributarios requeridos para una factura', function () {
    ['vendedor' => $vendedor, 'producto' => $producto, 'metodo' => $metodo] = prepararPuntoDeVenta('efectivo');

    $response = $this->actingAs($vendedor)->postJson(route('admin.ventas.store'), [
        'metodo_pago_id' => $metodo->id,
        'tipo_comprobante' => 'factura',
        'cliente_documento' => '12345678',
        'cliente_nombre' => 'Ferretería Demo',
        'monto_recibido' => 20,
        'items' => [['producto_id' => $producto->id, 'cantidad' => 1]],
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['cliente_documento', 'cliente_direccion']);
    $this->assertDatabaseCount('ventas', 0);
    expect($producto->fresh()->stock)->toBe(5);
});

it('guarda el RUC, la razón social y la dirección de la factura', function () {
    ['vendedor' => $vendedor, 'producto' => $producto, 'metodo' => $metodo] = prepararPuntoDeVenta('efectivo');

    $response = $this->actingAs($vendedor)->postJson(route('admin.ventas.store'), [
        'metodo_pago_id' => $metodo->id,
        'tipo_comprobante' => 'factura',
        'cliente_documento' => '20123456789',
        'cliente_nombre' => 'Ferretería Demo S.A.C.',
        'cliente_direccion' => 'Av. Los Álamos 123',
        'monto_recibido' => 20,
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
    ['vendedor' => $vendedor] = prepararPuntoDeVenta('efectivo');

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
