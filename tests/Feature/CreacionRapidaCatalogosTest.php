<?php

use App\Models\User;

/*
 * El formulario de inventario crea marcas, categorías y unidades con fetch
 * (Accept: application/json) y necesita recibir el registro creado para
 * agregarlo al select y dejarlo seleccionado.
 */
dataset('catalogos', [
    'marca' => ['admin.marcas.store', 'marcas', 'Truper'],
    'categoría' => ['admin.categorias.store', 'categorias', 'Herramientas'],
    'unidad de medida' => ['admin.unidades.store', 'unidadmedidas', 'Galón'],
]);

it('crea el registro y lo devuelve en JSON desde el inventario', function (string $ruta, string $tabla, string $nombre) {
    $usuario = User::factory()->create(['role' => 'almacenero', 'estado' => true]);

    $this->actingAs($usuario)
        ->postJson(route($ruta), ['nombre' => $nombre])
        ->assertCreated()
        ->assertJsonPath('nombre', $nombre)
        ->assertJsonStructure(['id', 'nombre']);

    $this->assertDatabaseHas($tabla, ['nombre' => $nombre]);
})->with('catalogos');

it('responde 422 en JSON si el nombre ya existe', function (string $ruta, string $tabla, string $nombre) {
    $usuario = User::factory()->create(['role' => 'almacenero', 'estado' => true]);

    $this->actingAs($usuario)->postJson(route($ruta), ['nombre' => $nombre])->assertCreated();

    $this->postJson(route($ruta), ['nombre' => $nombre])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('nombre');

    $this->assertDatabaseCount($tabla, 1);
})->with('catalogos');

it('desde la página del catálogo sigue redirigiendo al listado', function () {
    $usuario = User::factory()->create(['role' => 'almacenero', 'estado' => true]);

    $this->actingAs($usuario)
        ->post(route('admin.marcas.store'), ['nombre' => 'Stanley'])
        ->assertRedirect(route('admin.marcas.index'));
});
