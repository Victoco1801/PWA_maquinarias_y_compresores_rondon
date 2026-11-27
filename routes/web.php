<?php

use App\Http\Controllers\Api\reciboController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\dashboardViewController;
use App\Http\Controllers\equiposViewController;
use App\Http\Controllers\InventarioViewController;
use App\Http\Controllers\NotificacionesController;
use App\Http\Controllers\publicaController;
use App\Http\Controllers\trackingViewController;
use App\Http\Controllers\visitasViewController;
use App\Http\Controllers\perfilViewController;
use Illuminate\Support\Facades\Route;

// login admin
Route::get('/', [LoginController::class, 'index']);

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
// -----------------

// Tracking
Route::get('/tracking', [trackingViewController::class, 'index'])->middleware('auth')->name('tracking');
Route::get('/tracking/ver', [trackingViewController::class, 'buscar'])->middleware('auth')->name('tracking.buscar');

// ------------------

// Repuestos
Route::get('/repuestos', [InventarioViewController::class, 'index'])->middleware('auth')->name('repuestos');
// ------------------

// dashboard
Route::get('/dashboard', [dashboardViewController::class, 'index'])->middleware('auth')->name('dashboard');

// equipos
Route::get('/equipos', [equiposViewController::class, 'index'])->middleware('auth')->name('equipos');
// ------------------

// Mi perfil
Route::get('/perfil', [perfilViewController::class, 'index'])->middleware('auth')->name('perfil');
Route::put('/perfil/contrasena', [perfilViewController::class, 'updatePassword'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('perfil.password.update');
Route::put('/perfil/notificaciones', [perfilViewController::class, 'updateNotificationPreferences'])
    ->middleware('auth')
    ->name('perfil.notifications.update');
Route::put('/perfil/datos', [perfilViewController::class, 'updateProfile'])
    ->middleware('auth')
    ->name('perfil.update');
// ------------------
// Visitas
Route::get('/visitas', [visitasViewController::class, 'index'])->middleware('auth')->name('visitas');
// ------------------

Route::middleware('auth')->group(function () {
    Route::get('/notificaciones', [NotificacionesController::class, 'index'])->name('notificaciones.index');
    Route::patch('/notificaciones/leer-todas', [NotificacionesController::class, 'markAllAsRead'])->name('notificaciones.leer-todas');
    Route::patch('/notificaciones/{id}/leer', [NotificacionesController::class, 'markAsRead'])->name('notificaciones.leer');
    Route::get('/pre-alertar', [trackingViewController::class, 'create'])->name('pre-alertar');
    Route::post('/pre-alertar', [trackingViewController::class, 'store'])->name('pre-alertas.store');
});

// carrito
Route::middleware('auth')->group(function () {
    Route::get('/carrito', [publicaController::class, 'pagar'])->name('carrito.index');
    Route::post('/carrito/checkout-online', [reciboController::class, 'crearPedidoOnline'])->name('carrito.checkout-online');
    Route::post('/carrito/{id}', [publicaController::class, 'agregarAlCarrito'])->name('carrito.agregar');
    Route::post('/carrito/{id}/seleccion', [publicaController::class, 'actualizarSeleccionCarrito'])->name('carrito.seleccion');
    Route::post('/carrito/{id}/eliminar', [publicaController::class, 'eliminarDelCarrito'])->name('carrito.eliminar');
});
