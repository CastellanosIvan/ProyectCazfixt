<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BitacoraController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiagramaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ResenaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use App\Support\Bitacora;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Públicas
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/quienes-somos', [HomeController::class, 'quienesSomos'])->name('quienes-somos');
Route::get('/mision-vision', [HomeController::class, 'misionVision'])->name('mision-vision');
Route::get('/ubicacion', [HomeController::class, 'ubicacion'])->name('ubicacion');

Route::get('/contacto', [ContactoController::class, 'show'])->name('contacto');
Route::post('/contacto', [ContactoController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contacto.store');

// Catálogo público: cualquier visitante puede consultar productos, precios y categorías.
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
Route::get('/productos/{producto}', [ProductoController::class, 'show'])
    ->whereNumber('producto')
    ->name('productos.show');
Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
Route::get('/categorias/{categoria}', [CategoriaController::class, 'show'])
    ->whereNumber('categoria')
    ->name('categorias.show');

/*
|--------------------------------------------------------------------------
| Autenticación manual (sin Breeze, Jetstream, Fortify ni Sanctum)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:10,1');
    Route::get('/login/verificar', [AuthenticatedSessionController::class, 'showVerification'])->name('login.verificar');
    Route::post('/login/verificar', [AuthenticatedSessionController::class, 'verifyCode'])
        ->middleware('throttle:10,1')
        ->name('login.verificar.codigo');
    Route::post('/login/reenviar-codigo', [AuthenticatedSessionController::class, 'resendCode'])
        ->middleware('throttle:3,1')
        ->name('login.reenviar');

    Route::get('/registro', [RegisteredUserController::class, 'create'])->name('registro');
    Route::post('/registro', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:5,1');
});

/*
|--------------------------------------------------------------------------
| Zona autenticada
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function (): void {
    Route::get('/diagrama-er', [DiagramaController::class, 'index'])
        ->middleware('can:ver-panel-administracion')
        ->name('diagrama-er');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/{producto}', [CarritoController::class, 'add'])->whereNumber('producto')->name('carrito.add');
    Route::delete('/carrito/{producto}', [CarritoController::class, 'remove'])->whereNumber('producto')->name('carrito.remove');
    Route::delete('/carrito', [CarritoController::class, 'clear'])->name('carrito.clear');
    Route::post('/carrito/confirmar', [CarritoController::class, 'checkout'])->name('carrito.checkout');

    // Reseñas: el controlador valida que el usuario haya comprado el producto.
    Route::post('/productos/{producto}/resenas', [ResenaController::class, 'store'])
        ->whereNumber('producto')
        ->name('productos.resenas.store');

    // Perfil
    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
    Route::put('/perfil/password', [PerfilController::class, 'updatePassword'])->name('perfil.password');

    // Productos: sólo administrador y empleado pueden publicar o modificar.
    Route::get('/productos/crear', [ProductoController::class, 'create'])
        ->middleware('can:create,App\Models\Producto')
        ->name('productos.create');
    Route::post('/productos', [ProductoController::class, 'store'])
        ->middleware('can:create,App\Models\Producto')
        ->name('productos.store');
    Route::get('/productos/{producto}/editar', [ProductoController::class, 'edit'])
        ->whereNumber('producto')
        ->middleware('can:update,producto')
        ->name('productos.edit');
    Route::put('/productos/{producto}', [ProductoController::class, 'update'])
        ->whereNumber('producto')
        ->middleware('can:update,producto')
        ->name('productos.update');
    Route::delete('/productos/{producto}', [ProductoController::class, 'destroy'])
        ->whereNumber('producto')
        ->middleware('can:delete,producto')
        ->name('productos.destroy');
    Route::delete('/productos/{producto}/imagenes/{imagen}', [ProductoController::class, 'destroyImage'])
        ->whereNumber('producto')
        ->whereNumber('imagen')
        ->name('productos.imagenes.destroy');

    // Categorías
    Route::get('/categorias/crear', [CategoriaController::class, 'create'])
        ->middleware('can:create,App\Models\Categoria')
        ->name('categorias.create');
    Route::post('/categorias', [CategoriaController::class, 'store'])
        ->middleware('can:create,App\Models\Categoria')
        ->name('categorias.store');
    Route::get('/categorias/{categoria}/editar', [CategoriaController::class, 'edit'])
        ->whereNumber('categoria')
        ->middleware('can:update,categoria')
        ->name('categorias.edit');
    Route::put('/categorias/{categoria}', [CategoriaController::class, 'update'])
        ->whereNumber('categoria')
        ->middleware('can:update,categoria')
        ->name('categorias.update');
    Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])
        ->whereNumber('categoria')
        ->middleware('can:delete,categoria')
        ->name('categorias.destroy');

    // Ventas
    Route::get('/ventas', [VentaController::class, 'index'])
        ->middleware('can:viewAny,App\Models\Venta')
        ->name('ventas.index');
    Route::get('/ventas/crear', [VentaController::class, 'create'])
        ->middleware('can:vender-a-terceros')
        ->name('ventas.create');
    Route::post('/ventas', [VentaController::class, 'store'])
        ->middleware('can:create,App\Models\Venta')
        ->name('ventas.store');
    Route::get('/ventas/{venta}', [VentaController::class, 'show'])
        ->whereNumber('venta')
        ->name('ventas.show');
    Route::get('/ventas/{venta}/comprobante', [VentaController::class, 'downloadReceipt'])
        ->whereNumber('venta')
        ->name('ventas.comprobante');

    // Usuarios
    Route::get('/usuarios', [UsuarioController::class, 'index'])
        ->middleware('can:viewAny,App\Models\Usuario')
        ->name('usuarios.index');
    Route::get('/usuarios/crear', [UsuarioController::class, 'create'])
        ->middleware('can:create,App\Models\Usuario')
        ->name('usuarios.create');
    Route::post('/usuarios', [UsuarioController::class, 'store'])
        ->middleware('can:create,App\Models\Usuario')
        ->name('usuarios.store');
    Route::get('/usuarios/{usuario}/editar', [UsuarioController::class, 'edit'])
        ->whereNumber('usuario')
        ->middleware('can:update,usuario')
        ->name('usuarios.edit');
    Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])
        ->whereNumber('usuario')
        ->middleware('can:update,usuario')
        ->name('usuarios.update');
    Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'destroy'])
        ->whereNumber('usuario')
        ->middleware('can:delete,usuario')
        ->name('usuarios.destroy');

    // Bitácoras AAA (exclusivo del administrador)
    Route::get('/bitacoras', [BitacoraController::class, 'index'])
        ->middleware('can:ver-bitacoras')
        ->name('bitacoras.index');
    Route::delete('/bitacoras/{canal}', [BitacoraController::class, 'clear'])
        ->whereIn('canal', Bitacora::CANALES)
        ->middleware('can:ver-bitacoras')
        ->name('bitacoras.clear');
});
