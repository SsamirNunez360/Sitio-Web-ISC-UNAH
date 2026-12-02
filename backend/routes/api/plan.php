<?php

use App\Http\Controllers\Api\Plan\AreaController;
use Illuminate\Support\Facades\Route;

/*
| Módulo 1 · Plan de estudio. Lectura pública; cambios solo del administrador.
*/

Route::get('/areas', [AreaController::class, 'index']);
Route::get('/areas/{id}', [AreaController::class, 'show'])->whereNumber('id');

Route::middleware(['auth:sanctum', 'throttle:api', 'rol:admin'])->group(function () {
    Route::post('/areas', [AreaController::class, 'store']);
    Route::put('/areas/{id}', [AreaController::class, 'update'])->whereNumber('id');
    Route::delete('/areas/{id}', [AreaController::class, 'destroy'])->whereNumber('id');
});
