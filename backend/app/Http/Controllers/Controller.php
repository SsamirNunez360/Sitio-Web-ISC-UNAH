<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Registros por página: ?per_page=N, 10 por defecto y 50 como máximo.
     */
    protected function porPagina(Request $request): int
    {
        return max(1, min(50, (int) $request->query('per_page', 10)));
    }

    /**
     * Antes de enviar a la papelera: si otros registros activos lo usan,
     * responde 409 con el motivo (el modelo define motivoParaNoEliminar()).
     */
    protected function verificarEliminable(Model $modelo): void
    {
        if (method_exists($modelo, 'motivoParaNoEliminar') && $motivo = $modelo->motivoParaNoEliminar()) {
            throw new HttpResponseException(response()->json(['message' => $motivo], 409));
        }
    }
}
