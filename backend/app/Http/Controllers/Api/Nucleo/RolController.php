<?php

namespace App\Http\Controllers\Api\Nucleo;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\JsonResponse;

class RolController extends Controller
{
    /**
     * GET /api/roles — catálogo fijo de los 6 roles (solo lectura).
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Role::orderBy('id')->get(['id', 'nombre', 'descripcion']),
        ]);
    }
}
