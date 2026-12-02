<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Uso en rutas: ->middleware('rol:admin') o ->middleware('rol:admin,jefe_departamento')
 */
class VerificarRol
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->loadMissing('role')->tieneRol(...$roles)) {
            return response()->json(['message' => 'No tiene permiso para esta acción.'], 403);
        }

        return $next($request);
    }
}
