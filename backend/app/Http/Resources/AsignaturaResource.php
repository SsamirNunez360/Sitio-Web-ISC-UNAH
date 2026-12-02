<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AsignaturaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $corta = fn ($a) => ['id' => $a->id, 'codigo' => $a->codigo, 'nombre' => $a->nombre];

        return [
            'id' => $this->id,
            'codigo' => $this->codigo,
            'nombre' => $this->nombre,
            'uv' => $this->uv,
            'anio' => $this->anio,
            'periodo' => $this->periodo,
            'columna' => $this->columna,
            'tipo' => $this->tipo,
            'es_laboratorio' => $this->es_laboratorio,
            'area' => new AreaResource($this->whenLoaded('area')),
            'requisitos' => $this->whenLoaded('requisitos', fn () => $this->requisitos->map($corta)),
            'habilita' => $this->whenLoaded('habilita', fn () => $this->habilita->map($corta)),
            'auditoria' => new AuditoriaResource($this->resource),
        ];
    }
}
