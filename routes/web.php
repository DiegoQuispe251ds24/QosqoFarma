<?php

use App\Http\Controllers\EstablecimientoController;
use App\Http\Controllers\MedicamentoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SesionController;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::resource('medicamentos', MedicamentoController::class);

Route::resource('establecimientos', EstablecimientoController::class)
    ->except(['destroy']);

Route::patch('establecimientos/{establecimiento}/estado',
    [EstablecimientoController::class, 'cambiarEstado'])
    ->name('establecimientos.estado');

Route::get('/login', [SesionController::class, 'create'])->name('login');
Route::post('/login', [SesionController::class, 'store'])->name('login.store');
Route::post('/logout', [SesionController::class, 'destroy'])->name('logout');