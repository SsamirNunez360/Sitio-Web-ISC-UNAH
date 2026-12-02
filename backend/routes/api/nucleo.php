<?php

use App\Http\Controllers\Api\Nucleo\RolController;
use App\Http\Controllers\Api\Nucleo\UsuarioController;
use Illuminate\Support\Facades\Route;

/*
| Núcleo: usuarios y roles. Solo el administrador.
*/

Route::middleware(['auth:sanctum', 'throttle:api', 'rol:admin'])->group(function () {
    Route::get('/roles', [RolController::class, 'index']);

    Route::get('/usuarios', [UsuarioController::class, 'index']);
    Route::post('/usuarios', [UsuarioController::class, 'store']);
    Route::get('/usuarios/{id}', [UsuarioController::class, 'show'])->whereNumber('id');
    Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])->whereNumber('id');
    Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])->whereNumber('id');
});
