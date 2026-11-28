<?php

use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register, but wait until their business is activated', function () {
    $response = $this->post('/register', [
        'negocio' => 'Ferretería Test',
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertGuest();
    $response->assertRedirect(route('login'))
        ->assertSessionHas('status', 'Tu negocio fue registrado. Cuenta inactiva, contacta a soporte.');

    expect(User::where('email', 'test@example.com')->first()->negocio->estado)->toBeFalse();
});

test('people who register create their business and become its administrator', function () {
    $this->post('/register', [
        'negocio' => 'Ferretería del Dueño',
        'name' => 'Dueño',
        'email' => 'dueno@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $user = User::where('email', 'dueno@example.com')->firstOrFail();

    expect($user->role)->toBe('administrador')
        ->and($user->negocio?->nombre)->toBe('Ferretería del Dueño');
});

test('a user from an inactive business cannot log in', function () {
    $negocio = \App\Models\Negocio::create(['nombre' => 'Ferretería Nueva', 'estado' => false]);
    User::factory()->create([
        'email' => 'dueno@nueva.test',
        'role' => 'administrador',
        'estado' => true,
        'negocio_id' => $negocio->id,
    ]);

    $this->post('/login', ['email' => 'dueno@nueva.test', 'password' => 'password'])
        ->assertSessionHasErrors(['email' => 'Cuenta inactiva, contacta a soporte.']);
    $this->assertGuest();

    // Cuando el superadmin lo activa, ya puede entrar.
    $negocio->update(['estado' => true]);

    $this->post('/login', ['email' => 'dueno@nueva.test', 'password' => 'password']);
    $this->assertAuthenticated();
});

test('if the business is deactivated while logged in, the session is closed', function () {
    $negocio = \App\Models\Negocio::create(['nombre' => 'Ferretería Activa', 'estado' => true]);
    $vendedor = User::factory()->create(['role' => 'vendedor', 'estado' => true, 'negocio_id' => $negocio->id]);

    $this->actingAs($vendedor)->get(route('admin.vender.index'))->assertOk();

    $negocio->update(['estado' => false]);

    // En cada petición real el usuario se vuelve a cargar de la base de datos.
    $this->actingAs($vendedor->fresh())->get(route('admin.vender.index'))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors(['email' => 'Cuenta inactiva, contacta a soporte.']);
    $this->assertGuest();
});

test('after registering, the login shows a WhatsApp button to request activation', function () {
    $this->followingRedirects()->post('/register', [
        'negocio' => 'Ferretería Test',
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])
        ->assertSee('Solicitar activación por WhatsApp')
        ->assertSee(rawurlencode('Negocio: Ferretería Test'), false);
});
