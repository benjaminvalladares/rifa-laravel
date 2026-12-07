<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\BuscarController;
use App\Http\Controllers\Web\ComprobanteController;
use App\Http\Controllers\Web\RifaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('panel') : redirect()->route('login'));

// Solo para visitantes (sin sesión)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Búsqueda: formulario GET, pública como en el Certamen 1
Route::get('/buscar', [BuscarController::class, 'index'])->name('buscar');

// Protegidas: middleware "auth" redirige a /login si no hay sesión
Route::middleware('auth')->group(function () {
    Route::view('/panel', 'panel')->name('panel');

    Route::get('/rifa', [RifaController::class, 'index'])->name('rifa');
    Route::post('/rifa', [RifaController::class, 'agregar'])->name('rifa.agregar');
    Route::delete('/rifa/{numero}', [RifaController::class, 'quitar'])->whereNumber('numero')->name('rifa.quitar');

    Route::get('/comprobantes/subir', [ComprobanteController::class, 'create'])->name('comprobantes.create');
    Route::post('/comprobantes/subir', [ComprobanteController::class, 'store'])->name('comprobantes.store');
    Route::get('/archivos', [ComprobanteController::class, 'index'])->name('archivos');
    Route::get('/archivos/{archivo}', [ComprobanteController::class, 'descargar'])->name('archivos.descargar');

    Route::post('/salir', [AuthController::class, 'logout'])->name('logout');
});
