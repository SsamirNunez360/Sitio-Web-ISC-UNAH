<?php

namespace App\Models;

use App\Models\Concerns\Filtrable;
use App\Models\Concerns\RegistraBitacora;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Asignatura extends ModelBase
{
    use Filtrable, RegistraBitacora;

    public const TIPOS = ['carrera', 'general', 'optativa', 'practica'];

    /** Campos de negocio que se guardan desde la API y el panel (nunca los de auditoría). */
    public const CAMPOS = ['area_id', 'codigo', 'nombre', 'uv', 'anio', 'periodo', 'columna', 'tipo', 'es_laboratorio'];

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

    /** Docentes que pueden impartirla. */
    public function docentes(): BelongsToMany
    {
        return $this->belongsToMany(Docente::class)->withTimestamps();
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

    /**
     * Asigna los datos validados, guarda y sincroniza los requisitos si vienen.
     */
    public function guardarDatos(array $datos): self
    {
        foreach (self::CAMPOS as $campo) {
            if (array_key_exists($campo, $datos)) {
                $this->{$campo} = $datos[$campo];
            }
        }
        $this->save();

        if (array_key_exists('requisitos', $datos)) {
            $this->requisitos()->sync($datos['requisitos']);
        }

        return $this;
    }
}
