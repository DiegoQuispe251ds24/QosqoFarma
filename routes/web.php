<?php

use App\Http\Controllers\EstablecimientoController;
use App\Http\Controllers\MedicamentoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::resource('medicamentos', MedicamentoController::class);

Route::resource('establecimientos', EstablecimientoController::class)
    ->except(['destroy']);

Route::patch('establecimientos/{establecimiento}/estado',
    [EstablecimientoController::class, 'cambiarEstado'])
    ->name('establecimientos.estado');