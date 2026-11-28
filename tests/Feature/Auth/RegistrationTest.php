<?php

use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(auth()->user()->rutaInicio());
});

test('people who register become administrators', function () {
    $this->post('/register', [
        'name' => 'Dueño',
        'email' => 'dueno@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    expect(User::where('email', 'dueno@example.com')->value('role'))->toBe('administrador');
});
