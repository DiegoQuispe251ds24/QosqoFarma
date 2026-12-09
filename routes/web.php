<?php

use App\Http\Controllers\EstablecimientoController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\SesionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => view('inicio'))->name('inicio');
    Route::post('/logout', [SesionController::class, 'destroy'])
        ->name('logout');

    // Solo Administrador Central
    Route::middleware('rol:ADMIN_CENTRAL')->group(function () {
        Route::resource('medicamentos', MedicamentoController::class)
            ->only(['destroy']);

        Route::resource('establecimientos', EstablecimientoController::class)
            ->except(['destroy']);
        Route::patch('establecimientos/{establecimiento}/estado',
            [EstablecimientoController::class, 'cambiarEstado'])
            ->name('establecimientos.estado');
    });

    // Administrador Central y Químico Farmacéutico
    Route::middleware('rol:ADMIN_CENTRAL,QF')->group(function () {
        Route::resource('usuarios', UsuarioController::class)
            ->parameters(['usuarios' => 'usuario'])
            ->except(['show']);
        Route::resource('medicamentos', MedicamentoController::class)
            ->only(['create', 'store', 'edit', 'update']);
    });

    // Cualquier usuario autenticado (lectura al final)
    Route::resource('medicamentos', MedicamentoController::class)
        ->only(['index', 'show']);
});