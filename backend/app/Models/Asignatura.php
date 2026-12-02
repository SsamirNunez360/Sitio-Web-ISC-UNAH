<?php

namespace App\Models;

use App\Models\Concerns\Filtrable;
use App\Models\Concerns\RegistraBitacora;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asignatura extends Model
{
    use Filtrable, RegistraBitacora, SoftDeletes;

    public const TIPOS = ['carrera', 'general', 'optativa', 'practica'];

    protected array $buscables = ['codigo', 'nombre'];

    protected array $ordenables = ['codigo', 'nombre', 'uv', 'anio', 'created_at'];

    protected function casts(): array
    {
        return ['uv' => 'integer', 'anio' => 'integer', 'periodo' => 'integer',
            'columna' => 'integer', 'es_laboratorio' => 'boolean'];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    /** Lo que hay que aprobar antes de llevar esta asignatura. */
    public function requisitos(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'asignatura_requisitos', 'asignatura_id', 'requisito_id')
            ->withTimestamps();
    }

    /** Las asignaturas que esta habilita. */
    public function habilita(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'asignatura_requisitos', 'requisito_id', 'asignatura_id')
            ->withTimestamps();
    }

    /** Posición en el plan para comparar (año y periodo). */
    public function posicion(): int
    {
        return $this->anio * 10 + $this->periodo;
    }

    public function etiquetaBitacora(): string
    {
        return 'Asignatura '.($this->codigo ?? $this->nombre);
    }

    public function motivoParaNoEliminar(): ?string
    {
        $dependen = $this->habilita()->pluck('codigo')->filter()->implode(', ');

        return $dependen ? "Es requisito de: {$dependen}. Quite primero ese requisito." : null;
    }

    public function motivoParaNoRestaurar(): ?string
    {
        return Area::withTrashed()->find($this->area_id)?->trashed() ? 'Primero restaure su área.' : null;
    }
}
