<?php

use App\Http\Controllers\EstablecimientoController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\SesionController;
use Illuminate\Support\Facades\Route;

// Solo para quien NO ha iniciado sesión
Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Solo para quien SÍ inició sesión
Route::middleware('auth')->group(function () {
    Route::get('/', fn () => view('inicio'))->name('inicio');
    Route::post('/logout', [SesionController::class, 'destroy'])
        ->name('logout');

    Route::resource('medicamentos', MedicamentoController::class);

    Route::resource('establecimientos', EstablecimientoController::class)
        ->except(['destroy']);
    Route::patch('establecimientos/{establecimiento}/estado',
        [EstablecimientoController::class, 'cambiarEstado'])
        ->name('establecimientos.estado');
});