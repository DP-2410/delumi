<?php

use App\Http\Controllers\Admin\CategoriaController as AdminCategoria;
use App\Http\Controllers\Admin\PedidoController as AdminPedido;
use App\Http\Controllers\Admin\ProductoController as AdminProducto;
use App\Http\Controllers\AsistenteController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TiendaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TiendaController::class, 'index'])->name('tienda');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito');
Route::post('/carrito/agregar/{producto}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::post('/carrito/quitar/{producto}', [CarritoController::class, 'quitar'])->name('carrito.quitar');

Route::get('/combo', [TiendaController::class, 'combo'])->name('combo');
Route::post('/combo/agregar', [CarritoController::class, 'agregarCombo'])->name('combo.agregar');

Route::get('/asistente', [AsistenteController::class, 'index'])->name('asistente');

Route::middleware('auth')->group(function () {
    Route::post('/pedido/confirmar', [PedidoController::class, 'confirmar'])->name('pedidos.confirmar');
    Route::get('/mis-pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
    Route::post('/pedido/{pedido}/comprobante', [PedidoController::class, 'reenviarComprobante'])->name('pedidos.comprobante');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/productos')->name('inicio');
    Route::resource('productos', AdminProducto::class)->except('show');
    Route::get('categorias', [AdminCategoria::class, 'index'])->name('categorias.index');
    Route::post('categorias', [AdminCategoria::class, 'store'])->name('categorias.store');
    Route::delete('categorias/{categoria}', [AdminCategoria::class, 'destroy'])->name('categorias.destroy');
    Route::get('pedidos', [AdminPedido::class, 'index'])->name('pedidos.index');
    Route::patch('pedidos/{pedido}', [AdminPedido::class, 'update'])->name('pedidos.update');
    Route::patch('pedidos/{pedido}/pago', [AdminPedido::class, 'pago'])->name('pedidos.pago');
});

require __DIR__.'/auth.php';