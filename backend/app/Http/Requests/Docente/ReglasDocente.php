<?php

namespace App\Http\Requests\Docente;

use App\Http\Requests\Concerns\AvisaPapelera;
use App\Models\Docente;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

trait ReglasDocente
{
    use AvisaPapelera;

    /** Id del docente que se edita: {id} en la API, {docente} (modelo) en el panel. */
    protected function idActual(): ?int
    {
        $valor = $this->route('id') ?? $this->route('docente');

        return $valor instanceof Docente ? $valor->id : ($valor ? (int) $valor : null);
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('correo')) {
            $this->merge(['correo' => mb_strtolower(trim((string) $this->input('correo')))]);
        }
    }

    protected function reglasBase(): array
    {
        return [
            'nombre_completo' => ['string', 'min:5', 'max:120'],
            'nombre_corto' => ['string', 'min:3', 'max:60'],
            'tratamiento' => ['string', Rule::in(Docente::TRATAMIENTOS)],
            'tipo' => ['string', Rule::in(array_keys(Docente::TIPOS))],
            'grado' => ['nullable', 'string', Rule::in(array_keys(Docente::GRADOS))],
            'titulo' => ['nullable', 'string', 'max:150'],
            'correo' => ['nullable', 'email', 'max:120', Rule::unique('docentes', 'correo')->ignore($this->idActual())],
            'trayectoria' => ['nullable', 'string', 'max:3000'],
            'activo' => ['boolean'],
            'publicado' => ['boolean'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'quitar_foto' => ['boolean'],
            'asignaturas' => ['array'],
            'asignaturas.*' => ['integer', 'distinct', Rule::exists('asignaturas', 'id')->whereNull('deleted_at')],
        ];
    }

    public function attributes(): array
    {
        return [
            'nombre_completo' => 'nombre completo', 'nombre_corto' => 'nombre corto',
            'titulo' => 'título', 'asignaturas.*' => 'asignatura', 'foto' => 'foto',
        ];
    }

    public function messages(): array
    {
        return ['foto.max' => 'La foto no debe pesar más de 2 MB.'];
    }

    public function after(): array
    {
        return [fn (Validator $v) => $this->avisarPapelera($v, Docente::class, ['correo'])];
    }
}
