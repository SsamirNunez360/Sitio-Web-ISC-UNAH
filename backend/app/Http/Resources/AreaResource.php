<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AreaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'nombre' => $this->nombre,
            'color' => $this->color,
            'descripcion' => $this->descripcion,
            'orden' => $this->orden,
            'auditoria' => new AuditoriaResource($this->resource),
        ];
    }
}
