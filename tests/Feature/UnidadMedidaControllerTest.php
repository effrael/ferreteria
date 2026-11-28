<?php

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\UnidadMedida;
use App\Models\User;

it('carga el catálogo estándar sin duplicar unidades de medida', function () {
    $usuario = User::factory()->create([
        'role' => 'almacenero',
        'estado' => true,
    ]);

    $primeraRespuesta = $this->actingAs($usuario)
        ->post(route('admin.unidades.catalogo-estandar'));

    $primeraRespuesta->assertRedirect(route('admin.unidades.index'))
        ->assertSessionHas('success', 'Catálogo estándar procesado: 10 nuevas y 0 ya existentes.');
    $this->assertDatabaseCount('unidadmedidas', 10);

    $segundaRespuesta = $this->post(route('admin.unidades.catalogo-estandar'));

    $segundaRespuesta->assertRedirect(route('admin.unidades.index'))
        ->assertSessionHas('success', 'Catálogo estándar procesado: 0 nuevas y 10 ya existentes.');
    $this->assertDatabaseCount('unidadmedidas', 10);
});

it('muestra en cada unidad los productos asociados y su stock', function () {
    $usuario = User::factory()->create([
        'role' => 'almacenero',
        'estado' => true,
    ]);
    $unidad = UnidadMedida::create(['nombre' => 'Caja']);
    $marca = Marca::create(['nombre' => 'FerreMax']);
    $categoria = Categoria::create(['nombre' => 'Tornillería']);
    Producto::create([
        'nombre' => 'Tornillo galvanizado',
        'codigo' => 'TOR-001',
        'marca_id' => $marca->id,
        'categoria_id' => $categoria->id,
        'unidad_id' => $unidad->id,
        'precioventa' => 5,
        'preciocompra' => 3,
        'stock' => 23,
    ]);

    $response = $this->actingAs($usuario)->get(route('admin.unidades.index'));

    $response->assertOk()
        ->assertSee('Ver productos (1)')
        ->assertSee('Tornillo galvanizado')
        ->assertSee('23');
});

it('impide eliminar una unidad que todavía usan productos', function () {
    $usuario = User::factory()->create([
        'role' => 'almacenero',
        'estado' => true,
    ]);
    $unidad = UnidadMedida::create(['nombre' => 'Metro']);
    $marca = Marca::create(['nombre' => 'ObraMax']);
    $categoria = Categoria::create(['nombre' => 'Tuberías']);
    Producto::create([
        'nombre' => 'Tubo PVC',
        'codigo' => 'PVC-001',
        'marca_id' => $marca->id,
        'categoria_id' => $categoria->id,
        'unidad_id' => $unidad->id,
        'precioventa' => 12,
        'preciocompra' => 8,
        'stock' => 10,
    ]);

    $response = $this->actingAs($usuario)
        ->delete(route('admin.unidades.destroy', $unidad));

    $response->assertRedirect(route('admin.unidades.index'))
        ->assertSessionHas('error', 'No puedes eliminar la unidad de medida «Metro» porque tienes 1 producto que la usa. Primero cámbiale la unidad desde Inventario.');
    $this->assertModelExists($unidad);
});

it('elimina una unidad que no tiene productos asociados', function () {
    $usuario = User::factory()->create([
        'role' => 'almacenero',
        'estado' => true,
    ]);
    $unidad = UnidadMedida::create(['nombre' => 'Unidad libre']);

    $response = $this->actingAs($usuario)
        ->delete(route('admin.unidades.destroy', $unidad));

    $response->assertRedirect(route('admin.unidades.index'))
        ->assertSessionHas('success', 'La unidad de medida «Unidad libre» fue eliminada.');
    $this->assertModelMissing($unidad);
});
