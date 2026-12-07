<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ParticipanteController;
use App\Http\Controllers\Api\PremioController;
use Illuminate\Support\Facades\Route;

// Todas estas rutas quedan bajo el prefijo /api (lo agrega Laravel automáticamente)

// Pública: entrega el JWT
Route::post('/login', [AuthController::class, 'login']);

// Protegidas: exigen cabecera  Authorization: Bearer <token>
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/participantes', [ParticipanteController::class, 'index']);
    Route::post('/participantes', [ParticipanteController::class, 'store']);
    // match(): acepta PUT/PATCH (REST) y también POST, para poder probar con form-data en Postman
    Route::match(['put', 'patch', 'post'], '/participantes/{id}', [ParticipanteController::class, 'update'])->whereNumber('id');
    Route::delete('/participantes/{id}', [ParticipanteController::class, 'destroy'])->whereNumber('id');

    Route::get('/premios', [PremioController::class, 'index']);
});
