<?php

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\UnidadMedida;
use App\Models\User;

/*
| CRUD de Categorías (catálogo del inventario).
| Lo usan el administrador y el almacenero; el vendedor no tiene acceso.
*/

beforeEach(function () {
    $this->almacenero = User::factory()->create(['role' => 'almacenero', 'estado' => true]);
    $this->actingAs($this->almacenero);
});

it('lista las categorías ordenadas por nombre', function () {
    Categoria::create(['nombre' => 'Pinturas']);
    Categoria::create(['nombre' => 'Electricidad']);

    $this->get(route('admin.categorias.index'))
        ->assertOk()
        ->assertSeeInOrder(['Electricidad', 'Pinturas']);
});

it('filtra las categorías con el buscador', function () {
    Categoria::create(['nombre' => 'Gasfitería']);
    Categoria::create(['nombre' => 'Herramientas']);

    $this->get(route('admin.categorias.index', ['buscar' => 'gasf']))
        ->assertOk()
        ->assertSee('Gasfitería')
        ->assertDontSee('Herramientas');
});

it('crea una categoría', function () {
    $this->post(route('admin.categorias.store'), ['nombre' => 'Herramientas'])
        ->assertRedirect(route('admin.categorias.index'))
        ->assertSessionHas('success', 'Categoría creada correctamente.');

    $this->assertDatabaseHas('categorias', ['nombre' => 'Herramientas']);
});

it('valida que el nombre sea obligatorio y no se repita', function () {
    Categoria::create(['nombre' => 'Herramientas']);

    $this->post(route('admin.categorias.store'), ['nombre' => ''])
        ->assertSessionHasErrors('nombre');

    $this->post(route('admin.categorias.store'), ['nombre' => 'Herramientas'])
        ->assertSessionHasErrors('nombre');

    expect(Categoria::count())->toBe(1);
});

it('actualiza una categoría (puede conservar su mismo nombre)', function () {
    $categoria = Categoria::create(['nombre' => 'Herramienta']);

    $this->put(route('admin.categorias.update', $categoria), ['nombre' => 'Herramientas'])
        ->assertRedirect(route('admin.categorias.index'))
        ->assertSessionHasNoErrors();

    // ignore($categoria) en la regla unique: guardar sin cambios no da error.
    $this->put(route('admin.categorias.update', $categoria), ['nombre' => 'Herramientas'])
        ->assertSessionHasNoErrors();

    expect($categoria->fresh()->nombre)->toBe('Herramientas');
});

it('elimina una categoría sin productos', function () {
    $categoria = Categoria::create(['nombre' => 'Vacía']);

    $this->delete(route('admin.categorias.destroy', $categoria))
        ->assertSessionHas('success', 'La categoría «Vacía» fue eliminada.');

    $this->assertModelMissing($categoria);
});

it('no elimina una categoría que tiene productos (integridad de datos)', function () {
    $categoria = Categoria::create(['nombre' => 'Herramientas']);
    Producto::create([
        'nombre' => 'Martillo',
        'marca_id' => Marca::create(['nombre' => 'Truper'])->id,
        'categoria_id' => $categoria->id,
        'unidad_id' => UnidadMedida::create(['nombre' => 'Unidad'])->id,
        'precioventa' => 25,
        'stock' => 5,
    ]);

    $this->delete(route('admin.categorias.destroy', $categoria))
        ->assertSessionHas('error');

    $this->assertModelExists($categoria);
});

it('el vendedor no puede acceder al CRUD de categorías', function () {
    $vendedor = User::factory()->create(['role' => 'vendedor', 'estado' => true]);

    $this->actingAs($vendedor)->get(route('admin.categorias.index'))->assertForbidden();
    $this->actingAs($vendedor)->post(route('admin.categorias.store'), ['nombre' => 'X'])->assertForbidden();

    expect(Categoria::count())->toBe(0);
});
