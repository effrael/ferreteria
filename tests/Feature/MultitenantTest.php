<?php

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Negocio;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\UnidadMedida;
use App\Models\User;
use App\Models\Ventas;

/**
 * Dos negocios con su administrador. Cada uno debe ver solo sus datos.
 */
function dosNegocios(): array
{
    $norte = Negocio::create(['nombre' => 'Ferretería Norte', 'estado' => true]);
    $sur = Negocio::create(['nombre' => 'Ferretería Sur', 'estado' => true]);

    $adminNorte = User::factory()->create(['role' => 'administrador', 'estado' => true, 'negocio_id' => $norte->id]);
    $adminSur = User::factory()->create(['role' => 'administrador', 'estado' => true, 'negocio_id' => $sur->id]);

    return compact('norte', 'sur', 'adminNorte', 'adminSur');
}

function productoDe(Negocio $negocio, string $nombre): Producto
{
    return Producto::create([
        'negocio_id' => $negocio->id,
        'nombre' => $nombre,
        'codigo' => 'P-' . $negocio->id,
        'categoria_id' => Categoria::create(['negocio_id' => $negocio->id, 'nombre' => "Cat {$nombre}"])->id,
        'marca_id' => Marca::create(['negocio_id' => $negocio->id, 'nombre' => "Marca {$nombre}"])->id,
        'unidad_id' => UnidadMedida::create(['negocio_id' => $negocio->id, 'nombre' => 'Unidad'])->id,
        'precioventa' => 10,
        'preciocompra' => 5,
        'stock' => 10,
    ]);
}

it('cada negocio ve solo sus categorías, marcas y proveedores', function () {
    ['norte' => $norte, 'sur' => $sur, 'adminNorte' => $adminNorte] = dosNegocios();
    Categoria::create(['negocio_id' => $norte->id, 'nombre' => 'Herramientas Norte']);
    Categoria::create(['negocio_id' => $sur->id, 'nombre' => 'Pinturas Sur']);
    Marca::create(['negocio_id' => $sur->id, 'nombre' => 'MarcaDelSur']);
    Proveedor::create(['negocio_id' => $sur->id, 'ruc' => '20111111111', 'razon_social' => 'Proveedor del Sur', 'estado' => true]);

    $this->actingAs($adminNorte);

    $this->get(route('admin.categorias.index'))->assertOk()
        ->assertSee('Herramientas Norte')->assertDontSee('Pinturas Sur');
    $this->get(route('admin.marcas.index'))->assertOk()->assertDontSee('MarcaDelSur');
    $this->get(route('admin.proveedores.index'))->assertOk()->assertDontSee('Proveedor del Sur');
});

it('lo que crea un negocio queda en su negocio y el mismo nombre puede repetirse en otro', function () {
    ['norte' => $norte, 'sur' => $sur, 'adminNorte' => $adminNorte, 'adminSur' => $adminSur] = dosNegocios();

    $this->actingAs($adminNorte)->post(route('admin.categorias.store'), ['nombre' => 'Herramientas']);
    $this->actingAs($adminSur)->post(route('admin.categorias.store'), ['nombre' => 'Herramientas'])
        ->assertSessionHasNoErrors();

    expect(Categoria::withoutGlobalScopes()->where('nombre', 'Herramientas')->pluck('negocio_id')->sort()->values()->all())
        ->toBe([$norte->id, $sur->id]);
});

it('no se puede abrir ni editar un registro de otro negocio', function () {
    ['sur' => $sur, 'adminNorte' => $adminNorte] = dosNegocios();
    $categoriaSur = Categoria::create(['negocio_id' => $sur->id, 'nombre' => 'Solo del Sur']);
    $productoSur = productoDe($sur, 'Taladro Sur');

    $this->actingAs($adminNorte);

    $this->put(route('admin.categorias.update', $categoriaSur), ['nombre' => 'Hackeada'])->assertNotFound();
    expect($categoriaSur->fresh()->nombre)->toBe('Solo del Sur');
    $this->put(route('admin.inventario.update', $productoSur), ['nombre' => 'Hackeado'])->assertNotFound();
    $this->delete(route('admin.inventario.destroy', $productoSur))->assertNotFound();
    expect($productoSur->fresh()->nombre)->toBe('Taladro Sur');
});

it('no se puede vender un producto de otro negocio', function () {
    ['sur' => $sur, 'adminNorte' => $adminNorte] = dosNegocios();
    $productoSur = productoDe($sur, 'Taladro Sur');

    $this->actingAs($adminNorte)->postJson(route('admin.ventas.store'), [
        'tipo_comprobante' => 'nota_venta',
        'items' => [['producto_id' => $productoSur->id, 'cantidad' => 1]],
    ])->assertUnprocessable();

    expect($productoSur->fresh()->stock)->toBe(10);
});

it('las ventas y su numeración son independientes por negocio', function () {
    ['norte' => $norte, 'sur' => $sur, 'adminNorte' => $adminNorte, 'adminSur' => $adminSur] = dosNegocios();
    $pNorte = productoDe($norte, 'Martillo Norte');
    $pSur = productoDe($sur, 'Martillo Sur');

    foreach ([[$adminNorte, $pNorte], [$adminSur, $pSur]] as [$admin, $producto]) {
        $this->actingAs($admin)->postJson(route('admin.ventas.store'), [
            'tipo_comprobante' => 'nota_venta',
            'items' => [['producto_id' => $producto->id, 'cantidad' => 1]],
        ])->assertCreated();
    }

    $ventas = Ventas::withoutGlobalScopes()->orderBy('id')->get();
    expect($ventas)->toHaveCount(2)
        ->and($ventas[0]->negocio_id)->toBe($norte->id)
        ->and($ventas[1]->negocio_id)->toBe($sur->id)
        ->and($ventas[0]->numero)->toBe($ventas[1]->numero); // ambos empiezan en su propio correlativo

    $this->actingAs($adminNorte)->get(route('admin.ventas.index'))->assertOk()
        ->assertSee($adminNorte->name)->assertDontSee($adminSur->name);
});

it('cada negocio ve solo sus clientes', function () {
    ['norte' => $norte, 'sur' => $sur, 'adminNorte' => $adminNorte] = dosNegocios();
    User::factory()->create(['name' => 'Cliente Norte', 'role' => 'cliente', 'estado' => true, 'negocio_id' => $norte->id]);
    $clienteSur = User::factory()->create(['name' => 'Cliente Sur', 'role' => 'cliente', 'estado' => true, 'negocio_id' => $sur->id]);

    $this->actingAs($adminNorte);

    $this->get(route('admin.usuarios.index'))->assertOk()
        ->assertSee('Cliente Norte')->assertDontSee('Cliente Sur');
    $this->get(route('admin.usuarios.edit', $clienteSur))->assertNotFound();
});

it('el superadmin ve los datos de cada negocio en su resumen', function () {
    ['norte' => $norte] = dosNegocios();
    productoDe($norte, 'Martillo Norte');
    $super = User::factory()->create(['role' => 'superadmin', 'estado' => true]);

    $this->actingAs($super)->get(route('admin.negocios.show', $norte))
        ->assertOk()
        ->assertViewHas('resumen', fn ($r) => $r['productos'] === 1);
});
