<?php

namespace App\Models;

use App\Models\Concerns\Filtrable;
use App\Models\Concerns\RegistraBitacora;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

/**
 * Módulo 2 · Docentes (directorio de Maestros).
 */
class Docente extends ModelBase
{
    use Filtrable, RegistraBitacora;

    public const TRATAMIENTOS = ['Ing.', 'Lic.', 'MSc.', 'PhD.'];

    public const TIPOS = ['planta' => 'De planta', 'externo' => 'Colaborador externo'];

    public const GRADOS = ['licenciatura' => 'Licenciatura', 'ingenieria' => 'Ingeniería', 'maestria' => 'Maestría', 'doctorado' => 'Doctorado'];

    /** Campos de negocio que se guardan desde la API y el panel (nunca los de auditoría). */
    public const CAMPOS = ['nombre_completo', 'nombre_corto', 'tratamiento', 'tipo', 'grado', 'titulo', 'correo', 'trayectoria', 'activo', 'publicado'];

    protected array $buscables = ['nombre_completo', 'nombre_corto', 'correo'];

    protected array $ordenables = ['nombre_completo', 'tipo', 'created_at'];

    protected function casts(): array
    {
        return ['activo' => 'boolean', 'publicado' => 'boolean', 'es_demo' => 'boolean'];
    }

    public function asignaturas(): BelongsToMany
    {
        return $this->belongsToMany(Asignatura::class)->withTimestamps()->orderBy('codigo');
    }

    /** Áreas que domina: se calculan de las asignaturas que puede impartir. */
    public function areas(): Collection
    {
        return $this->asignaturas->pluck('area')->filter()->unique('id')->sortBy('orden')->values();
    }

    /** Lo que ve el público en el directorio de Maestros. */
    public function scopeVisibles(Builder $query): Builder
    {
        return $query->where('publicado', true)->where('activo', true);
    }

    public function fotoUrl(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }

    public function etiquetaBitacora(): string
    {
        return "Docente {$this->nombre_completo}";
    }

    /**
     * Asigna los datos validados, guarda la foto (disco public/docentes) y sincroniza asignaturas.
     */
    public function guardarDatos(array $datos, ?UploadedFile $foto = null, bool $quitarFoto = false): self
    {
        foreach (self::CAMPOS as $campo) {
            if (array_key_exists($campo, $datos)) {
                $this->{$campo} = $datos[$campo];
            }
        }

        if ($foto || $quitarFoto) {
            $anterior = $this->foto;
            $this->foto = $foto?->store('docentes', 'public');
            $anterior && Storage::disk('public')->delete($anterior);
        }

        $this->save();

        if (array_key_exists('asignaturas', $datos)) {
            $this->asignaturas()->sync($datos['asignaturas']);
        }

        return $this;
    }
}
