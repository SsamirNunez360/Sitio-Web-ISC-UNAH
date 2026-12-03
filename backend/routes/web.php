<?php

use App\Http\Controllers\Web\Auth\SesionController;
use App\Http\Controllers\Web\Panel\AsignaturaController;
use App\Http\Controllers\Web\Panel\DocenteController;
use App\Http\Controllers\Web\Panel\NoticiaController;
use App\Http\Controllers\Web\Panel\PanelController;
use Illuminate\Support\Facades\Route;

/*
 * Sitio público (Blade, renderizado en el servidor).
 */
Route::view('/', 'publico.inicio')->name('inicio');

// Secciones que se construyen en los siguientes commits.
$pendientes = [
    'la-carrera' => ['carrera', 'La carrera'],
    'plan-de-estudio' => ['plan', 'Plan de estudio'],
    'maestros' => ['maestros', 'Maestros'],
    'actividades' => ['actividades', 'Actividades'],
    'noticias' => ['noticias', 'Noticias'],
    'clases-aperturadas' => ['clases', 'Clases aperturadas'],
];
foreach ($pendientes as $url => [$nombre, $seccion]) {
    Route::view($url, 'publico.pendiente', ['seccion' => $seccion])->name($nombre);
}

/*
 * Inicio y cierre de sesión.
 */
Route::middleware('guest')->group(function () {
    Route::get('login', [SesionController::class, 'create'])->name('login');
    Route::post('login', [SesionController::class, 'store'])->middleware('throttle:login')->name('login.store');
});
Route::post('logout', [SesionController::class, 'destroy'])->middleware('auth')->name('logout');

/*
 * Panel administrativo: solo usuarios autenticados.
 */
Route::middleware('auth')->prefix('panel')->name('panel.')->group(function () {
    Route::get('/', PanelController::class)->name('inicio');

    // Solo administración. Módulo 1 · Asignaturas (plan de estudio).
    Route::middleware('rol:admin')->group(function () {
        Route::get('asignaturas/papelera', [AsignaturaController::class, 'papelera'])->name('asignaturas.papelera');
        Route::post('asignaturas/{id}/restaurar', [AsignaturaController::class, 'restaurar'])
            ->whereNumber('id')->name('asignaturas.restaurar');
        Route::resource('asignaturas', AsignaturaController::class);

        // Módulo 2 · Docentes.
        Route::get('docentes/papelera', [DocenteController::class, 'papelera'])->name('docentes.papelera');
        Route::post('docentes/{id}/restaurar', [DocenteController::class, 'restaurar'])
            ->whereNumber('id')->name('docentes.restaurar');
        Route::resource('docentes', DocenteController::class);
    });

    // Módulo 3 · Noticias: administración y editor de contenido.
    Route::middleware('rol:admin,editor')->group(function () {
        Route::get('noticias/papelera', [NoticiaController::class, 'papelera'])->name('noticias.papelera');
        Route::post('noticias/{id}/restaurar', [NoticiaController::class, 'restaurar'])
            ->whereNumber('id')->name('noticias.restaurar');
        Route::resource('noticias', NoticiaController::class)->parameters(['noticias' => 'noticia']);
    });
});
