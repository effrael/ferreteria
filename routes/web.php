<?php

use App\Http\Controllers\AnulacionVentaController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteRapidoController;
use App\Http\Controllers\CotizacionController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\NegocioController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\UnidadMedidaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VentasController;
use Illuminate\Support\Facades\Route;


Route::controller(PaginaController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/nosotros', 'nosotros')->name('nosotros');
    Route::get('/precios', 'precios')->name('precios');
    Route::get('/faqs', 'faqs')->name('faqs');
    Route::get('/contacto', 'contacto')->name('contacto');
    Route::post('/contacto', 'enviarContacto')->middleware('throttle:5,1')->name('contacto.store');


});

// El dashboard se eliminó: tras iniciar sesión, cada usuario entra
// a la ruta que le corresponde según su rol (ver User::rutaInicio()).

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});


// --- Inventario: administrador y almacenero ---
Route::middleware(['auth', 'role:administrador,almacenero'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('inventario', ProductoController::class);
        Route::resource('categorias', CategoriaController::class);
        Route::resource('marcas', MarcaController::class);
        Route::resource('proveedores', ProveedorController::class)
            ->parameters(['proveedores' => 'proveedor'])
            ->except(['show']);
        Route::post('unidades/catalogo-estandar', [UnidadMedidaController::class, 'cargarCatalogoEstandar'])
            ->name('unidades.catalogo-estandar');
        Route::resource('unidades', UnidadMedidaController::class)
            ->parameters(['unidades' => 'unidad']);
    });

// --- Ventas: administrador y vendedor ---
Route::middleware(['auth', 'role:administrador,vendedor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('usuarios', UserController::class)->parameters(['usuarios' => 'user']);
    });

// --- Ventas y cotizaciones ---
Route::middleware(['auth', 'role:administrador,vendedor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Punto de venta: la pantalla donde se cobra.
        Route::get('vender', [VentasController::class, 'vender'])->name('vender.index');

        // Comprobantes: listado y registro de la venta.
        // Rutas explícitas en vez de resource, para no exponer métodos que no existen.
        Route::get('ventas', [VentasController::class, 'index'])->name('ventas.index');
        Route::post('ventas', [VentasController::class, 'store'])->name('ventas.store');
        Route::get('ventas/{venta}', [VentasController::class, 'show'])->name('ventas.show');
        Route::post('ventas/clientes', [ClienteRapidoController::class, 'store'])->name('ventas.clientes.store');

        // Proceso secundario, paso 1: solicitar la anulación de una venta.
        Route::get('ventas/{venta}/anulacion', [AnulacionVentaController::class, 'create'])->name('ventas.anulacion.create');
        Route::post('ventas/{venta}/anulacion', [AnulacionVentaController::class, 'store'])->name('ventas.anulacion.store');

        // Cotizaciones: CRUD + documento imprimible. No cobra; el cobro está en Ventas.
        Route::get('cotizaciones/{cotizacion}/imprimir', [CotizacionController::class, 'imprimir'])->name('cotizaciones.imprimir');
        Route::resource('cotizaciones', CotizacionController::class)
            ->parameters(['cotizaciones' => 'cotizacion']);
    });

// --- Proceso secundario, pasos 2 y 3: el administrador atiende las anulaciones ---
Route::middleware(['auth', 'role:administrador'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('anulaciones', [AnulacionVentaController::class, 'index'])->name('anulaciones.index');
        Route::get('anulaciones/{anulacion}', [AnulacionVentaController::class, 'show'])->name('anulaciones.show');
        Route::post('anulaciones/{anulacion}/aprobar', [AnulacionVentaController::class, 'aprobar'])->name('anulaciones.aprobar');
        Route::post('anulaciones/{anulacion}/rechazar', [AnulacionVentaController::class, 'rechazar'])->name('anulaciones.rechazar');
    });

// --- Superadmin: gestiona los negocios que usan el sistema ---
Route::middleware(['auth', 'role:superadmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::post('negocios/{negocio}/renovar', [NegocioController::class, 'renovar'])->name('negocios.renovar');
        Route::resource('negocios', NegocioController::class);
    });
