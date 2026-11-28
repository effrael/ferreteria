<?php

use App\Models\Negocio;
use App\Models\User;

function superadmin(): User
{
    return User::factory()->create(['role' => 'superadmin', 'estado' => true]);
}

it('el superadmin ve todos los negocios y entra directo a su panel', function () {
    $super = superadmin();
    Negocio::create(['nombre' => 'Ferretería Norte', 'estado' => true]);
    Negocio::create(['nombre' => 'Ferretería Sur', 'estado' => false]);

    expect($super->rutaInicio())->toBe(route('admin.negocios.index', absolute: false));

    $this->actingAs($super)->get(route('admin.negocios.index'))
        ->assertOk()
        ->assertSee('Ferretería Norte')
        ->assertSee('Ferretería Sur');
});

it('crea un negocio junto con su administrador', function () {
    $this->actingAs(superadmin())->post(route('admin.negocios.store'), [
        'nombre' => 'Ferretería El Constructor',
        'ruc' => '20612345678',
        'estado' => 1,
        'tipo_suscripcion' => 'anual',
        'suscripcion_inicio' => '2026-12-01',
        'admin_nombre' => 'Rosa Quispe',
        'admin_email' => 'rosa@constructor.test',
        'admin_password' => 'ClaveSegura123',
        'admin_password_confirmation' => 'ClaveSegura123',
    ])->assertRedirect();

    $negocio = Negocio::where('ruc', '20612345678')->firstOrFail();
    $admin = User::where('email', 'rosa@constructor.test')->firstOrFail();

    expect($admin->role)->toBe('administrador')
        ->and($admin->negocio_id)->toBe($negocio->id)
        ->and($negocio->tipo_suscripcion)->toBe('anual')
        ->and($negocio->suscripcion_fin->format('Y-m-d'))->toBe('2027-11-30');

    $this->get(route('admin.negocios.show', $negocio))
        ->assertOk()
        ->assertSee('Rosa Quispe');
});

it('desactivar un negocio impide que su personal inicie sesión', function () {
    $negocio = Negocio::create(['nombre' => 'Ferretería Centro', 'estado' => true]);
    $vendedor = User::factory()->create(['role' => 'vendedor', 'estado' => true, 'negocio_id' => $negocio->id]);

    expect($vendedor->tieneAccesoAlPanel())->toBeTrue();

    $this->actingAs(superadmin())->delete(route('admin.negocios.destroy', $negocio))
        ->assertRedirect(route('admin.negocios.index'));

    expect($negocio->fresh()->estado)->toBeFalse()
        ->and($vendedor->fresh()->motivoSinAcceso())->toBe('Cuenta inactiva, contacta a soporte.');
});

it('solo el superadmin puede entrar a Negocios', function () {
    $admin = User::factory()->create(['role' => 'administrador', 'estado' => true]);

    $this->actingAs($admin)->get(route('admin.negocios.index'))->assertForbidden();
});

it('el administrador no ve al superadmin en su personal', function () {
    $admin = User::factory()->create(['role' => 'administrador', 'estado' => true]);
    User::factory()->create(['name' => 'Super Oculto', 'role' => 'superadmin', 'estado' => true]);

    $this->actingAs($admin)->get(route('admin.usuarios.index', ['tipo' => 'personal']))
        ->assertOk()
        ->assertDontSee('Super Oculto');
});

it('el personal creado por un administrador queda en su mismo negocio', function () {
    $negocio = Negocio::create(['nombre' => 'Ferretería Este', 'estado' => true]);
    $admin = User::factory()->create(['role' => 'administrador', 'estado' => true, 'negocio_id' => $negocio->id]);

    $this->actingAs($admin)->post(route('admin.usuarios.store'), [
        'name' => 'Nuevo Vendedor',
        'email' => 'nuevo@este.test',
        'password' => 'ClaveSegura123',
        'password_confirmation' => 'ClaveSegura123',
        'role' => 'vendedor',
        'estado' => 1,
        'tipo' => 'personal',
    ]);

    expect(User::where('email', 'nuevo@este.test')->value('negocio_id'))->toBe($negocio->id);
});

it('calcula la fecha de fin según el tipo de suscripción', function () {
    expect(Negocio::calcularFin('mensual', '2026-12-01')->format('Y-m-d'))->toBe('2026-12-31')
        ->and(Negocio::calcularFin('mensual', '2027-01-31')->format('Y-m-d'))->toBe('2027-02-27')
        ->and(Negocio::calcularFin('anual', '2026-12-01')->format('Y-m-d'))->toBe('2027-11-30');
});

it('muestra el estado de la suscripción: vigente, por vencer o vencida', function () {
    $vigente = Negocio::create(['nombre' => 'A', 'tipo_suscripcion' => 'anual', 'suscripcion_inicio' => today()]);
    $porVencer = Negocio::create(['nombre' => 'B', 'tipo_suscripcion' => 'mensual', 'suscripcion_inicio' => today()->subDays(27)]);
    $vencida = Negocio::create(['nombre' => 'C', 'tipo_suscripcion' => 'mensual', 'suscripcion_inicio' => today()->subMonths(2)]);

    expect($vigente->estadoSuscripcion())->toBe('vigente')
        ->and($porVencer->estadoSuscripcion())->toBe('por_vencer')
        ->and($vencida->estadoSuscripcion())->toBe('vencida');

    $this->actingAs(superadmin())->get(route('admin.negocios.index'))
        ->assertOk()
        ->assertSee('Vigente')
        ->assertSee('Vencida')
        ->assertSee('Inicia – Termina');
});

it('renovar una suscripción vigente agrega un periodo a continuación', function () {
    $negocio = Negocio::create(['nombre' => 'Ferretería Renovable', 'tipo_suscripcion' => 'mensual', 'suscripcion_inicio' => today()->subDays(10)]);
    $finAnterior = $negocio->suscripcion_fin->copy();

    $this->actingAs(superadmin())->post(route('admin.negocios.renovar', $negocio), ['tipo_suscripcion' => 'anual'])
        ->assertRedirect(route('admin.negocios.show', $negocio));

    $negocio->refresh();
    expect($negocio->tipo_suscripcion)->toBe('anual')
        ->and($negocio->suscripcion_inicio->format('Y-m-d'))->toBe($finAnterior->copy()->addDay()->format('Y-m-d'))
        ->and($negocio->suscripcion_fin->format('Y-m-d'))->toBe(Negocio::calcularFin('anual', $finAnterior->copy()->addDay())->format('Y-m-d'));
});

it('renovar una suscripción vencida empieza desde hoy', function () {
    $negocio = Negocio::create(['nombre' => 'Ferretería Vencida', 'tipo_suscripcion' => 'mensual', 'suscripcion_inicio' => today()->subMonths(3)]);

    $this->actingAs(superadmin())->post(route('admin.negocios.renovar', $negocio), ['tipo_suscripcion' => 'mensual']);

    $negocio->refresh();
    expect($negocio->suscripcion_inicio->isToday())->toBeTrue()
        ->and($negocio->estadoSuscripcion())->toBe('vigente');
});
