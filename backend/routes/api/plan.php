<?php

use App\Http\Controllers\Api\Plan\AreaController;
use App\Http\Controllers\Api\Plan\AsignaturaController;
use App\Http\Controllers\Api\Plan\MallaController;
use Illuminate\Support\Facades\Route;

/*
| Módulo 1 · Plan de estudio. Lectura pública; cambios solo del administrador.
*/

Route::get('/malla', MallaController::class);

Route::get('/areas', [AreaController::class, 'index']);
Route::get('/areas/{id}', [AreaController::class, 'show'])->whereNumber('id');

Route::get('/asignaturas', [AsignaturaController::class, 'index']);
Route::get('/asignaturas/{id}', [AsignaturaController::class, 'show'])->whereNumber('id');
Route::get('/asignaturas/codigo/{codigo}', [AsignaturaController::class, 'porCodigo'])
    ->where('codigo', '[A-Za-z]{2,4}-[0-9]{3}');

Route::middleware(['auth:sanctum', 'throttle:api', 'rol:admin'])->group(function () {
    Route::get('/areas/papelera', [AreaController::class, 'papelera']);
    Route::post('/areas/{id}/restaurar', [AreaController::class, 'restaurar'])->whereNumber('id');
    Route::post('/areas', [AreaController::class, 'store']);
    Route::put('/areas/{id}', [AreaController::class, 'update'])->whereNumber('id');
    Route::delete('/areas/{id}', [AreaController::class, 'destroy'])->whereNumber('id');

    Route::get('/asignaturas/papelera', [AsignaturaController::class, 'papelera']);
    Route::post('/asignaturas/{id}/restaurar', [AsignaturaController::class, 'restaurar'])->whereNumber('id');
    Route::post('/asignaturas', [AsignaturaController::class, 'store']);
    Route::put('/asignaturas/{id}', [AsignaturaController::class, 'update'])->whereNumber('id');
    Route::delete('/asignaturas/{id}', [AsignaturaController::class, 'destroy'])->whereNumber('id');
});
