<?php

use App\Models\User;

it('el administrador ve Clientes y Personal en una sola pantalla con pestañas', function () {
    $admin = User::factory()->create(['role' => 'administrador', 'estado' => true]);
    User::factory()->create(['name' => 'Cliente Uno', 'role' => 'cliente', 'estado' => true]);
    User::factory()->create(['name' => 'Vendedora Dos', 'role' => 'vendedor', 'estado' => true]);

    $this->actingAs($admin)->get(route('admin.usuarios.index'))
        ->assertOk()
        ->assertSee('Clientes y personal')
        ->assertSee(route('admin.usuarios.index', ['tipo' => 'personal']), false)
        ->assertSee('Cliente Uno')
        ->assertDontSee('Vendedora Dos');

    $this->get(route('admin.usuarios.index', ['tipo' => 'personal']))
        ->assertOk()
        ->assertSee('Vendedora Dos')
        ->assertDontSee('Cliente Uno');
});

it('el vendedor solo ve clientes, sin la pestaña Personal', function () {
    $vendedor = User::factory()->create(['role' => 'vendedor', 'estado' => true]);
    User::factory()->create(['name' => 'Almacenero Tres', 'role' => 'almacenero', 'estado' => true]);

    $this->actingAs($vendedor)->get(route('admin.usuarios.index', ['tipo' => 'personal']))
        ->assertOk()
        ->assertDontSee('Clientes y personal')
        ->assertDontSee('Almacenero Tres');
});
