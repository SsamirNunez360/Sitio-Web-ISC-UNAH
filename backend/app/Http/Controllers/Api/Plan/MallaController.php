<?php

namespace App\Http\Controllers\Api\Plan;

use App\Http\Controllers\Controller;
use App\Http\Resources\AreaResource;
use App\Models\Area;
use App\Models\Asignatura;
use Illuminate\Http\JsonResponse;

class MallaController extends Controller
{
    /**
     * GET /api/malla (público) — el plan completo en una sola respuesta para
     * dibujar el flujograma. No se pagina: el flujograma necesita todo a la vez.
     */
    public function __invoke(): JsonResponse
    {
        $asignaturas = Asignatura::with('requisitos:id')
            ->orderBy('anio')->orderBy('periodo')->orderBy('columna')
            ->get()
            ->map(fn (Asignatura $a) => [
                'id' => $a->id,
                'codigo' => $a->codigo,
                'nombre' => $a->nombre,
                'uv' => $a->uv,
                'anio' => $a->anio,
                'periodo' => $a->periodo,
                'columna' => $a->columna,
                'tipo' => $a->tipo,
                'area_id' => $a->area_id,
                'requisitos' => $a->requisitos->pluck('id'),
            ]);

        return response()->json([
            'areas' => AreaResource::collection(Area::orderBy('orden')->get()),
            'asignaturas' => $asignaturas,
            'totales' => [
                'asignaturas' => $asignaturas->where('tipo', '!=', 'practica')->count(),
                'uv' => $asignaturas->sum('uv'),
            ],
        ]);
    }
}
