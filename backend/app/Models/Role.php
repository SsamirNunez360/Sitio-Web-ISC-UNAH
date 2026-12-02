<?php

namespace App\Models;

use App\Models\Concerns\RegistraBitacora;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['nombre', 'descripcion'])]
class Role extends Model
{
    use RegistraBitacora, SoftDeletes;

    public const ADMIN = 'admin';
    public const JEFE = 'jefe_departamento';
    public const COORDINADOR = 'coordinador';
    public const DIRECTIVA = 'directiva';
    public const DOCENTE = 'docente';
    public const EDITOR = 'editor';

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
