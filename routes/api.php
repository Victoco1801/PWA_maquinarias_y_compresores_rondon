<?php

use App\Http\Controllers\Api\compresorController;
use App\Http\Controllers\Api\usuariosController;
use App\Http\Controllers\Api\visitasController;
use Illuminate\Support\Facades\Route;

Route::post('/usuario/crear', [usuariosController::class, 'store']);

Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/compresor/crear', [compresorController::class, 'store']);
    Route::post('/visita/crear', [visitasController::class, 'store']);
    Route::patch('/visita/{visita}', [visitasController::class, 'update'])->name('visita.update');
    Route::patch('/visita/{visita}/posponer', [visitasController::class, 'postpone'])->name('visita.postpone');
    Route::patch('/visita/{visita}/cancelar', [visitasController::class, 'cancel'])->name('visita.cancel');
});
