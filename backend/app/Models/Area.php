<?php

namespace App\Models;

use App\Models\Concerns\Filtrable;
use App\Models\Concerns\RegistraBitacora;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Area extends Model
{
    use Filtrable, RegistraBitacora, SoftDeletes;

    protected array $buscables = ['nombre', 'descripcion'];

    protected array $ordenables = ['nombre', 'orden', 'created_at'];

    protected function casts(): array
    {
        return ['orden' => 'integer'];
    }

    public function etiquetaBitacora(): string
    {
        return "Área {$this->nombre}";
    }

    public function asignaturas(): HasMany
    {
        return $this->hasMany(Asignatura::class);
    }

    public function motivoParaNoEliminar(): ?string
    {
        $total = $this->asignaturas()->count();

        return $total ? "Tiene {$total} asignatura(s). Muévalas a otra área antes de eliminarla." : null;
    }
}
