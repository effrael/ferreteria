<?php

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\UnidadMedida;
use App\Models\User;

beforeEach(function () {
    $this->usuario = User::factory()->create(['role' => 'administrador', 'estado' => true]);
    $this->actingAs($this->usuario);

    $this->marca = Marca::create(['nombre' => 'Truper']);
    $this->categoria = Categoria::create(['nombre' => 'Herramientas']);
    $this->unidad = UnidadMedida::create(['nombre' => 'Unidad']);

    Producto::create([
        'nombre' => 'Martillo',
        'codigo' => 'MAR-001',
        'marca_id' => $this->marca->id,
        'categoria_id' => $this->categoria->id,
        'unidad_id' => $this->unidad->id,
        'precioventa' => 25,
        'preciocompra' => 18,
        'stock' => 5,
    ]);
});

it('no elimina una marca con productos relacionados', function () {
    $this->delete(route('admin.marcas.destroy', $this->marca))
        ->assertRedirect(route('admin.marcas.index'))
        ->assertSessionHas('error', 'No puedes eliminar la marca «Truper» porque tienes 1 producto con esa marca. Primero cámbiale la marca desde Inventario.');

    $this->assertModelExists($this->marca);
});

it('no elimina una categoría con productos relacionados', function () {
    $this->delete(route('admin.categorias.destroy', $this->categoria))
        ->assertRedirect(route('admin.categorias.index'))
        ->assertSessionHas('error', 'No puedes eliminar la categoría «Herramientas» porque tienes 1 producto en ella. Primero muévelo a otra categoría desde Inventario.');

    $this->assertModelExists($this->categoria);
});

it('muestra la alerta en la página después de intentar eliminar', function () {
    $this->followingRedirects()
        ->delete(route('admin.marcas.destroy', $this->marca))
        ->assertSee('No puedes eliminar la marca «Truper» porque tienes 1 producto con esa marca.');
});

it('sí elimina una marca o categoría sin productos', function () {
    $marcaLibre = Marca::create(['nombre' => 'Sin uso']);
    $categoriaLibre = Categoria::create(['nombre' => 'Vacía']);

    $this->delete(route('admin.marcas.destroy', $marcaLibre))->assertSessionHas('success');
    $this->delete(route('admin.categorias.destroy', $categoriaLibre))->assertSessionHas('success');

    $this->assertModelMissing($marcaLibre);
    $this->assertModelMissing($categoriaLibre);
});
