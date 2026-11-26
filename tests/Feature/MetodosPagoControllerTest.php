<?php

use App\Models\MetodosPago;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('guarda el tipo y el QR al registrar un método de pago', function () {
    $administrador = User::factory()->create([
        'role' => 'administrador',
        'estado' => true,
    ]);
    Storage::fake('public');

    $response = $this->actingAs($administrador)->post(route('admin.metodos-pago.store'), [
        'nombre' => 'Yape',
        'tipo' => 'billetera',
        'numero_cuenta' => '999888777',
        'imagen_qr' => UploadedFile::fake()->image('yape.png'),
        'estado' => '1',
    ]);

    $response->assertRedirect(route('admin.metodos-pago.index'))
        ->assertSessionHasNoErrors();

    $metodo = MetodosPago::query()->where('nombre', 'Yape')->firstOrFail();
    expect($metodo->tipo)->toBe('billetera')
        ->and($metodo->numero_cuenta)->toBe('999888777')
        ->and($metodo->imagen_qr)->not->toBeEmpty();
    Storage::disk('public')->assertExists($metodo->imagen_qr);
});

it('rechaza archivos que no son imágenes QR', function () {
    $administrador = User::factory()->create([
        'role' => 'administrador',
        'estado' => true,
    ]);
    Storage::fake('public');

    $response = $this->actingAs($administrador)->from(route('admin.metodos-pago.create'))
        ->post(route('admin.metodos-pago.store'), [
            'nombre' => 'QR inválido',
            'tipo' => 'billetera',
            'imagen_qr' => UploadedFile::fake()->create('qr.svg', 10, 'image/svg+xml'),
            'estado' => '1',
        ]);

    $response->assertRedirect(route('admin.metodos-pago.create'))
        ->assertSessionHasErrors('imagen_qr');
    $this->assertDatabaseMissing('metodos_pagos', ['nombre' => 'QR inválido']);
    Storage::disk('public')->assertDirectoryEmpty('metodos-pago/qr');
});
