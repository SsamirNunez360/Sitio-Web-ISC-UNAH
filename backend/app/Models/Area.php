<?php

namespace App\Models;

use App\Models\Concerns\Filtrable;
use App\Models\Concerns\RegistraBitacora;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Area extends ModelBase
{
    use Filtrable, RegistraBitacora;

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
