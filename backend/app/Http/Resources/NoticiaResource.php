<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NoticiaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $publico = ! $request->is('api/gestion/*');

        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'slug' => $this->slug,
            'categoria' => $this->categoria,
            'resumen' => $this->resumen,
            'contenido' => $this->contenido,
            'imagen_url' => $this->imagenUrl(),
            'estado' => $this->estado(),
            'publicado_en' => $this->publicado_en?->toIso8601String(),
            'auditoria' => $this->when(! $publico, fn () => new AuditoriaResource($this->resource)),
        ];
    }
}
