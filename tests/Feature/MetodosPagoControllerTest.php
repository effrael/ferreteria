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

it('guarda las cuentas bancarias destino y exige un CCI de 20 dígitos', function () {
    $administrador = User::factory()->create([
        'role' => 'administrador',
        'estado' => true,
    ]);
    $cuenta = [
        'tipo_cuenta' => 'ahorros',
        'numero' => '193000123456',
        'cci' => '00219300012345678901',
        'titular' => 'Ferretería Demo S.A.C.',
    ];

    $this->actingAs($administrador)->post(route('admin.metodos-pago.store'), [
        'nombre' => 'Transferencia bancaria',
        'tipo' => 'transferencia',
        'cuentas_bancarias' => ['BCP' => $cuenta],
        'estado' => '1',
    ])->assertRedirect(route('admin.metodos-pago.index'))
        ->assertSessionHasNoErrors();

    $metodo = MetodosPago::query()->where('nombre', 'Transferencia bancaria')->firstOrFail();
    expect($metodo->cuentas_bancarias['BCP'])->toBe($cuenta);

    $this->actingAs($administrador)->from(route('admin.metodos-pago.create'))
        ->post(route('admin.metodos-pago.store'), [
            'nombre' => 'Transferencia inválida',
            'tipo' => 'transferencia',
            'cuentas_bancarias' => [
                'BCP' => [...$cuenta, 'cci' => '1234'],
            ],
            'estado' => '1',
        ])->assertRedirect(route('admin.metodos-pago.create'))
        ->assertSessionHasErrors('cuentas_bancarias.BCP.cci');

    $this->assertDatabaseMissing('metodos_pagos', ['nombre' => 'Transferencia inválida']);
});

it('el seeder configura Yape, Plin y cuentas bancarias de ejemplo', function () {
    $this->seed(\Database\Seeders\MetodoPagoSeeder::class);

    $yape = MetodosPago::query()->where('nombre', 'Yape')->firstOrFail();
    $plin = MetodosPago::query()->where('nombre', 'Plin')->firstOrFail();
    $transferencia = MetodosPago::query()->where('nombre', 'Transferencia bancaria')->firstOrFail();

    expect($yape->tipo)->toBe('billetera')
        ->and($yape->numero_cuenta)->toBe('987654321')
        ->and($plin->tipo)->toBe('billetera')
        ->and($plin->numero_cuenta)->toBe('987654321')
        ->and($transferencia->tipo)->toBe('transferencia')
        ->and($transferencia->cuentas_bancarias)->toHaveKeys(['BCP', 'Interbank', 'BBVA']);
});
