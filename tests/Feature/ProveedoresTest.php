<?php

use App\Models\Proveedor;
use App\Models\User;

/*
| CRUD de Proveedores.
| No se eliminan: el botón "eliminar" los activa / desactiva.
*/

function datosProveedor(array $cambios = []): array
{
    return $cambios + [
        'ruc' => '20512345678',
        'razon_social' => 'Distribuidora Ferretera S.A.C.',
        'email' => 'ventas@distribuidora.test',
        'telefono' => '987 654 321',
        'direccion' => 'Av. Argentina 1450, Lima',
        'contacto' => 'Carlos Ríos',
        'estado' => true,
    ];
}

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'administrador', 'estado' => true]);
    $this->actingAs($this->admin);
});

it('muestra el listado y el formulario de registro', function () {
    Proveedor::create(datosProveedor());

    $this->get(route('admin.proveedores.index'))
        ->assertOk()
        ->assertSee('Distribuidora Ferretera S.A.C.');

    $this->get(route('admin.proveedores.create'))->assertOk();
});

it('registra un proveedor', function () {
    $this->post(route('admin.proveedores.store'), datosProveedor())
        ->assertRedirect(route('admin.proveedores.index'))
        ->assertSessionHas('success', 'Proveedor registrado correctamente.');

    $this->assertDatabaseHas('proveedor', [
        'ruc' => '20512345678',
        'razon_social' => 'Distribuidora Ferretera S.A.C.',
    ]);
});

it('valida que el RUC tenga 11 dígitos', function () {
    $this->post(route('admin.proveedores.store'), datosProveedor(['ruc' => '12345']))
        ->assertSessionHasErrors(['ruc' => 'El RUC debe tener exactamente 11 dígitos.']);

    expect(Proveedor::count())->toBe(0);
});

it('no permite dos proveedores con el mismo RUC', function () {
    Proveedor::create(datosProveedor());

    $this->post(route('admin.proveedores.store'), datosProveedor(['razon_social' => 'Otra empresa']))
        ->assertSessionHasErrors(['ruc' => 'Ya existe un proveedor con ese RUC.']);

    expect(Proveedor::count())->toBe(1);
});

it('valida el formato del correo y del teléfono', function () {
    $this->post(route('admin.proveedores.store'), datosProveedor([
        'email' => 'no-es-correo',
        'telefono' => 'abc',
    ]))->assertSessionHasErrors(['email', 'telefono']);
});

it('edita un proveedor', function () {
    $proveedor = Proveedor::create(datosProveedor());

    $this->get(route('admin.proveedores.edit', $proveedor))->assertOk();

    $this->put(route('admin.proveedores.update', $proveedor), datosProveedor(['contacto' => 'Ana Torres']))
        ->assertRedirect(route('admin.proveedores.index'))
        ->assertSessionHasNoErrors();

    expect($proveedor->fresh()->contacto)->toBe('Ana Torres');
});

it('desactiva y vuelve a activar un proveedor en lugar de borrarlo', function () {
    $proveedor = Proveedor::create(datosProveedor());

    $this->delete(route('admin.proveedores.destroy', $proveedor))
        ->assertSessionHas('success', 'El proveedor «Distribuidora Ferretera S.A.C.» fue desactivado.');
    expect($proveedor->fresh()->estado)->toBeFalse();

    $this->delete(route('admin.proveedores.destroy', $proveedor))
        ->assertSessionHas('success', 'El proveedor «Distribuidora Ferretera S.A.C.» fue activado.');
    expect($proveedor->fresh()->estado)->toBeTrue();

    $this->assertModelExists($proveedor);
});

it('el vendedor no puede acceder a proveedores', function () {
    $vendedor = User::factory()->create(['role' => 'vendedor', 'estado' => true]);

    $this->actingAs($vendedor)->get(route('admin.proveedores.index'))->assertForbidden();
});
