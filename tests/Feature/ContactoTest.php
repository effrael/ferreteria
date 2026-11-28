<?php

use App\Models\Contacto;

it('renders the contact form with its submission route', function () {
    $this->get(route('contacto'))
        ->assertOk()
        ->assertSee(route('contacto.store'), false);
});

it('stores a valid contact message and returns a confirmation', function () {
    $this->post(route('contacto.store'), [
        'nombre' => 'María Pérez',
        'ferreteria' => 'Ferretería Central',
        'email' => 'maria@example.com',
        'telefono' => '987654321',
        'tipo' => 'otro',
        'mensaje' => 'Quisiera consultar por disponibilidad de materiales.',
    ])
        ->assertRedirect(route('contacto'))
        ->assertSessionHas('status', '¡Gracias! Recibimos tu mensaje y te respondemos en menos de un día hábil.');

    $this->assertDatabaseHas('contactos', [
        'nombre' => 'María Pérez',
        'email' => 'maria@example.com',
        'tipo' => 'otro',
    ]);

    expect(Contacto::count())->toBe(1);
});
