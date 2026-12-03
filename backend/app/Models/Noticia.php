<?php

namespace App\Models;

use App\Models\Concerns\Filtrable;
use App\Models\Concerns\RegistraBitacora;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Módulo 3 · Noticias. Estado: borrador (publicado_en nulo), programada (fecha futura) o publicada.
 */
class Noticia extends ModelBase
{
    use Filtrable, RegistraBitacora;

    public const CATEGORIAS = ['aviso' => 'Aviso', 'academico' => 'Académico', 'convocatoria' => 'Convocatoria', 'logro' => 'Logro', 'general' => 'General'];

    public const CAMPOS = ['titulo', 'categoria', 'resumen', 'contenido'];

    protected array $buscables = ['titulo', 'resumen'];

    protected array $ordenables = ['titulo', 'publicado_en', 'created_at'];

    protected function casts(): array
    {
        return ['publicado_en' => 'datetime', 'es_demo' => 'boolean'];
    }

    /** Lo que ve el público: publicadas con fecha que ya llegó. */
    public function scopePublicadas(Builder $query): Builder
    {
        return $query->whereNotNull('publicado_en')->where('publicado_en', '<=', now());
    }

    /** Filtros del listado: ?categoria= &estado=borrador|publicada|programada &desde= &hasta= (fechas Y-m-d). */
    public function scopeFiltrosListado(Builder $query, Request $request): Builder
    {
        return $query
            ->when($request->filled('categoria'), fn ($q) => $q->where('categoria', $request->query('categoria')))
            ->when($request->query('estado') === 'borrador', fn ($q) => $q->whereNull('publicado_en'))
            ->when($request->query('estado') === 'publicada', fn ($q) => $q->publicadas())
            ->when($request->query('estado') === 'programada', fn ($q) => $q->where('publicado_en', '>', now()))
            ->when($request->filled('desde'), fn ($q) => $q->whereDate('publicado_en', '>=', $request->query('desde')))
            ->when($request->filled('hasta'), fn ($q) => $q->whereDate('publicado_en', '<=', $request->query('hasta')));
    }

    public function estado(): string
    {
        return match (true) {
            $this->publicado_en === null => 'borrador',
            $this->publicado_en->isFuture() => 'programada',
            default => 'publicada',
        };
    }

    public function imagenUrl(): ?string
    {
        return $this->imagen ? asset('storage/'.$this->imagen) : null;
    }

    public function etiquetaBitacora(): string
    {
        return "Noticia {$this->titulo}";
    }

    /**
     * Guarda los datos validados. estado=borrador deja publicado_en en null; estado=publicada usa
     * la fecha indicada o la actual. El slug se genera una sola vez al crear.
     */
    public function guardarDatos(array $datos, ?UploadedFile $imagen = null, bool $quitarImagen = false): self
    {
        foreach (self::CAMPOS as $campo) {
            if (array_key_exists($campo, $datos)) {
                $this->{$campo} = $datos[$campo];
            }
        }

        if (array_key_exists('estado', $datos)) {
            $this->publicado_en = $datos['estado'] === 'borrador' ? null
                : (isset($datos['publicado_en']) ? Carbon::parse($datos['publicado_en']) : ($this->publicado_en ?? now()));
        }

        $this->slug ??= self::slugUnico($this->titulo);

        if ($imagen || $quitarImagen) {
            $anterior = $this->imagen;
            $this->imagen = $imagen?->store('noticias', 'public');
            $anterior && Storage::disk('public')->delete($anterior);
        }

        $this->save();

        return $this;
    }

    /** "mi-noticia", y si ya existe (incluso en la papelera) "mi-noticia-2", "mi-noticia-3"… */
    public static function slugUnico(string $titulo): string
    {
        $base = Str::limit(Str::slug($titulo), 160, '');
        $slug = $base;

        for ($i = 2; static::withTrashed()->where('slug', $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
