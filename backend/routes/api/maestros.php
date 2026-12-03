<?php

use App\Http\Controllers\Api\Maestros\DocenteController;
use Illuminate\Support\Facades\Route;

/*
| Módulo 2 · Docentes. Directorio público (/maestros); CRUD solo del administrador (/docentes).
*/

Route::get('/maestros', [DocenteController::class, 'directorio']);
Route::get('/maestros/{id}', [DocenteController::class, 'perfil'])->whereNumber('id');

Route::middleware(['auth:sanctum', 'throttle:api', 'rol:admin'])->group(function () {
    Route::get('/docentes/papelera', [DocenteController::class, 'papelera']);
    Route::post('/docentes/{id}/restaurar', [DocenteController::class, 'restaurar'])->whereNumber('id');
    Route::get('/docentes', [DocenteController::class, 'index']);
    Route::get('/docentes/{id}', [DocenteController::class, 'show'])->whereNumber('id');
    Route::post('/docentes', [DocenteController::class, 'store']);
    Route::put('/docentes/{id}', [DocenteController::class, 'update'])->whereNumber('id');
    Route::delete('/docentes/{id}', [DocenteController::class, 'destroy'])->whereNumber('id');
});
