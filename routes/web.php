<?php

use App\Http\Controllers\DispensacionController;
use App\Http\Controllers\EstablecimientoController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\KardexController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\SemaforoController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [InicioController::class, 'index'])
        ->name('inicio');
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

        Route::resource('usuarios', UsuarioController::class)
            ->parameters(['usuarios' => 'usuario'])
            ->except(['show']);
    });

    // Administrador Central y Químico Farmacéutico
    Route::middleware('rol:ADMIN_CENTRAL,QF')->group(function () {
        Route::resource('medicamentos', MedicamentoController::class)
            ->only(['create', 'store', 'edit', 'update']);

        Route::resource('inventarios', InventarioController::class)
            ->only(['create', 'store', 'edit', 'update']);
        Route::patch('inventarios/{inventario}/estado',
            [InventarioController::class, 'cambiarEstado'])
            ->name('inventarios.estado');

        Route::resource('dispensaciones', DispensacionController::class)
            ->parameters(['dispensaciones' => 'dispensacion'])
            ->only(['create', 'store']);
    });

    // Cualquier usuario autenticado (lectura al final)
    Route::resource('medicamentos', MedicamentoController::class)
        ->only(['index', 'show']);

    Route::resource('inventarios', InventarioController::class)
        ->only(['index', 'show']);

    Route::resource('dispensaciones', DispensacionController::class)
        ->parameters(['dispensaciones' => 'dispensacion'])
        ->only(['index', 'show']);

    Route::get('/semaforo', [SemaforoController::class, 'index'])
        ->name('semaforo.index');

    Route::get('/kardex', [KardexController::class, 'index'])
        ->name('kardex.index');
});