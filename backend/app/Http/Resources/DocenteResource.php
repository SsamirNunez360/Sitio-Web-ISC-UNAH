<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DocenteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre_completo' => $this->nombre_completo,
            'nombre_corto' => $this->nombre_corto,
            'tratamiento' => $this->tratamiento,
            'tipo' => $this->tipo,
            'grado' => $this->grado,
            'titulo' => $this->titulo,
            'correo' => $this->correo,
            'foto_url' => $this->fotoUrl(),
            'trayectoria' => $this->trayectoria,
            'activo' => $this->activo,
            'publicado' => $this->publicado,
            'asignaturas' => $this->whenLoaded('asignaturas', fn () => $this->asignaturas->map(fn ($a) => [
                'id' => $a->id, 'codigo' => $a->codigo, 'nombre' => $a->nombre,
            ])),
            'areas' => $this->whenLoaded('asignaturas', fn () => $this->areas()->map(fn ($a) => [
                'id' => $a->id, 'nombre' => $a->nombre, 'color' => $a->color,
            ])),
            'auditoria' => $this->when(! $request->is('api/maestros*'), fn () => new AuditoriaResource($this->resource)),
        ];
    }
}
