<?php

namespace App\Http\Controllers;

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
}
