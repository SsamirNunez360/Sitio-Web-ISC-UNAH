<?php

use App\Http\Controllers\Api\Comunicacion\NoticiaController;
use Illuminate\Support\Facades\Route;

/*
| Módulo 3 · Comunicación (noticias).
| Público: solo publicadas. Gestión: administrador y editor de contenido.
*/

Route::get('/noticias', [NoticiaController::class, 'publicas']);
Route::get('/noticias/{slug}', [NoticiaController::class, 'publica'])->where('slug', '[a-z0-9-]+');

Route::middleware(['auth:sanctum', 'throttle:api', 'rol:admin,editor'])->prefix('gestion')->group(function () {
    Route::get('/noticias/papelera', [NoticiaController::class, 'papelera']);
    Route::post('/noticias/{id}/restaurar', [NoticiaController::class, 'restaurar'])->whereNumber('id');
    Route::get('/noticias', [NoticiaController::class, 'index']);
    Route::get('/noticias/{id}', [NoticiaController::class, 'show'])->whereNumber('id');
    Route::post('/noticias', [NoticiaController::class, 'store']);
    Route::put('/noticias/{id}', [NoticiaController::class, 'update'])->whereNumber('id');
    Route::delete('/noticias/{id}', [NoticiaController::class, 'destroy'])->whereNumber('id');
});
