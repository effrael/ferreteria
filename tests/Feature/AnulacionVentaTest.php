<?php

use App\Models\AnulacionVenta;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\MetodosPago;
use App\Models\Producto;
use App\Models\UnidadMedida;
use App\Models\User;
use App\Models\Ventas;

/**
 * Registra una venta real por el punto de venta (proceso principal):
 * 3 martillos con stock inicial 10 → quedan 7.
 */
function ventaParaAnular(): array
{
    $admin = User::factory()->create(['role' => 'administrador', 'estado' => true]);
    $vendedor = User::factory()->create(['role' => 'vendedor', 'estado' => true]);

    $producto = Producto::create([
        'nombre' => 'Martillo',
        'codigo' => 'MAR-001',
        'marca_id' => Marca::create(['nombre' => 'FerreMax'])->id,
        'categoria_id' => Categoria::create(['nombre' => 'Herramientas'])->id,
        'unidad_id' => UnidadMedida::create(['nombre' => 'Unidad'])->id,
        'precioventa' => 10,
        'preciocompra' => 5,
        'stock' => 10,
    ]);
    $efectivo = MetodosPago::create(['nombre' => 'Efectivo', 'tipo' => 'efectivo', 'estado' => true]);

    test()->actingAs($vendedor)->postJson(route('admin.ventas.store'), [
        'metodo_pago_id' => $efectivo->id,
        'tipo_comprobante' => 'nota_venta',
        'monto_recibido' => 50,
        'items' => [['producto_id' => $producto->id, 'cantidad' => 3]],
    ])->assertCreated();

    $venta = Ventas::firstOrFail();
    expect($producto->fresh()->stock)->toBe(7);

    return compact('admin', 'vendedor', 'producto', 'venta');
}

it('el vendedor solicita la anulación y queda pendiente sin tocar la venta', function () {
    ['vendedor' => $vendedor, 'producto' => $producto, 'venta' => $venta] = ventaParaAnular();

    $this->actingAs($vendedor)
        ->get(route('admin.ventas.show', $venta))
        ->assertOk()
        ->assertSee('Solicitar anulación');

    $this->post(route('admin.ventas.anulacion.store', $venta), ['motivo' => 'El cliente devolvió los martillos.'])
        ->assertRedirect(route('admin.ventas.show', $venta));

    $solicitud = AnulacionVenta::sole();
    expect($solicitud->estado)->toBe('pendiente')
        ->and($solicitud->solicitado_por)->toBe($vendedor->id)
        ->and($venta->fresh()->estado)->toBeTrue()
        ->and($producto->fresh()->stock)->toBe(7);

    $this->get(route('admin.ventas.show', $venta))->assertSee('Anulación pendiente de aprobación');
});

it('el administrador aprueba: la venta queda anulada y se repone el stock', function () {
    ['admin' => $admin, 'vendedor' => $vendedor, 'producto' => $producto, 'venta' => $venta] = ventaParaAnular();

    $this->actingAs($vendedor)->post(route('admin.ventas.anulacion.store', $venta), ['motivo' => 'El cliente devolvió los martillos.']);
    $solicitud = AnulacionVenta::sole();

    $this->actingAs($admin)
        ->get(route('admin.anulaciones.index'))
        ->assertOk()
        ->assertSee($venta->numero);

    $this->post(route('admin.anulaciones.aprobar', $solicitud))
        ->assertRedirect(route('admin.anulaciones.show', $solicitud));

    expect($venta->fresh()->estado)->toBeFalse()
        ->and($producto->fresh()->stock)->toBe(10)
        ->and($solicitud->fresh()->estado)->toBe('aprobada')
        ->and($solicitud->fresh()->atendido_por)->toBe($admin->id);
});

it('aprobar dos veces no repone el stock dos veces', function () {
    ['admin' => $admin, 'vendedor' => $vendedor, 'producto' => $producto, 'venta' => $venta] = ventaParaAnular();

    $this->actingAs($vendedor)->post(route('admin.ventas.anulacion.store', $venta), ['motivo' => 'El cliente devolvió los martillos.']);
    $solicitud = AnulacionVenta::sole();

    $this->actingAs($admin)->post(route('admin.anulaciones.aprobar', $solicitud));
    $this->post(route('admin.anulaciones.aprobar', $solicitud))->assertSessionHasErrors('respuesta');

    expect($producto->fresh()->stock)->toBe(10);
});

it('el administrador rechaza con motivo y la venta sigue válida', function () {
    ['admin' => $admin, 'vendedor' => $vendedor, 'producto' => $producto, 'venta' => $venta] = ventaParaAnular();

    $this->actingAs($vendedor)->post(route('admin.ventas.anulacion.store', $venta), ['motivo' => 'El cliente se arrepintió de la compra.']);
    $solicitud = AnulacionVenta::sole();

    $this->actingAs($admin)
        ->post(route('admin.anulaciones.rechazar', $solicitud), ['respuesta' => ''])
        ->assertSessionHasErrors('respuesta');

    $this->post(route('admin.anulaciones.rechazar', $solicitud), ['respuesta' => 'Ya pasaron más de 7 días.'])
        ->assertRedirect(route('admin.anulaciones.show', $solicitud));

    expect($solicitud->fresh()->estado)->toBe('rechazada')
        ->and($venta->fresh()->estado)->toBeTrue()
        ->and($producto->fresh()->stock)->toBe(7);
});

it('no permite una segunda solicitud mientras hay una pendiente, ni anular una venta ya anulada', function () {
    ['admin' => $admin, 'vendedor' => $vendedor, 'venta' => $venta] = ventaParaAnular();

    $this->actingAs($vendedor)->post(route('admin.ventas.anulacion.store', $venta), ['motivo' => 'El cliente devolvió los martillos.']);
    $this->post(route('admin.ventas.anulacion.store', $venta), ['motivo' => 'Otra solicitud repetida.'])
        ->assertSessionHasErrors('motivo');
    expect(AnulacionVenta::count())->toBe(1);

    $this->actingAs($admin)->post(route('admin.anulaciones.aprobar', AnulacionVenta::sole()));

    $this->actingAs($vendedor)
        ->get(route('admin.ventas.anulacion.create', $venta))
        ->assertRedirect(route('admin.ventas.show', $venta))
        ->assertSessionHas('error', 'Esta venta ya está anulada.');
});

it('exige un motivo de al menos 10 caracteres', function () {
    ['vendedor' => $vendedor, 'venta' => $venta] = ventaParaAnular();

    $this->actingAs($vendedor)
        ->post(route('admin.ventas.anulacion.store', $venta), ['motivo' => 'corto'])
        ->assertSessionHasErrors('motivo');

    expect(AnulacionVenta::count())->toBe(0);
});

it('solo el administrador puede ver la bandeja y aprobar', function () {
    ['vendedor' => $vendedor, 'venta' => $venta] = ventaParaAnular();
    $almacenero = User::factory()->create(['role' => 'almacenero', 'estado' => true]);

    $this->actingAs($vendedor)->post(route('admin.ventas.anulacion.store', $venta), ['motivo' => 'El cliente devolvió los martillos.']);
    $solicitud = AnulacionVenta::sole();

    $this->get(route('admin.anulaciones.index'))->assertForbidden();
    $this->post(route('admin.anulaciones.aprobar', $solicitud))->assertForbidden();

    $this->actingAs($almacenero)->get(route('admin.anulaciones.index'))->assertForbidden();
    $this->actingAs($almacenero)->get(route('admin.ventas.anulacion.create', $venta))->assertForbidden();

    expect($venta->fresh()->estado)->toBeTrue();
});
