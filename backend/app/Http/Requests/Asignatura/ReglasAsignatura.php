<?php

namespace App\Http\Requests\Asignatura;

use App\Http\Requests\Concerns\AvisaPapelera;
use App\Models\Asignatura;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

trait ReglasAsignatura
{
    use AvisaPapelera;

    /**
     * Id de la asignatura que se edita: en la API la ruta trae {id};
     * en el panel trae {asignatura} (modelo). Null al crear.
     */
    protected function idActual(): ?int
    {
        $valor = $this->route('id') ?? $this->route('asignatura');

        return $valor instanceof Asignatura ? $valor->id : ($valor ? (int) $valor : null);
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('codigo')) {
            $this->merge(['codigo' => strtoupper(trim((string) $this->input('codigo')))]);
        }
    }

    protected function reglasBase(?int $id = null): array
    {
        return [
            'area_id' => ['integer', Rule::exists('areas', 'id')->whereNull('deleted_at')],
            'codigo' => ['nullable', 'string', 'regex:/^[A-Z]{2,4}-\d{3}$/', Rule::unique('asignaturas', 'codigo')->ignore($id)],
            'nombre' => ['string', 'min:3', 'max:150'],
            'uv' => ['integer', 'min:0', 'max:10'],
            'anio' => ['integer', 'min:1', 'max:5'],
            'periodo' => ['integer', 'min:1', 'max:3'],
            'columna' => ['nullable', 'integer', 'min:1', 'max:5'],
            'tipo' => ['string', Rule::in(Asignatura::TIPOS)],
            'es_laboratorio' => ['boolean'],
            'requisitos' => ['array'],
            'requisitos.*' => ['integer', 'distinct', Rule::exists('asignaturas', 'id')->whereNull('deleted_at')],
        ];
    }

    public function attributes(): array
    {
        return ['area_id' => 'área', 'uv' => 'unidades valorativas', 'anio' => 'año', 'requisitos.*' => 'requisito'];
    }

    public function messages(): array
    {
        return ['codigo.regex' => 'El código debe tener el formato ISC-305 (letras, guion y 3 números).'];
    }

    /**
     * Un requisito debe ir en un periodo anterior del plan (así no hay ciclos).
     */
    public function after(): array
    {
        return [function (Validator $v) {
            $this->avisarPapelera($v, Asignatura::class, ['codigo']);

            if ($v->errors()->isNotEmpty() || ! $this->has('requisitos')) {
                return;
            }

            $actual = $this->idActual() ? Asignatura::find($this->idActual()) : null;
            $anio = (int) $this->input('anio', $actual?->anio);
            $periodo = (int) $this->input('periodo', $actual?->periodo);

            foreach (Asignatura::whereIn('id', $this->input('requisitos', []))->get() as $req) {
                if ($req->id === $actual?->id || $req->posicion() >= $anio * 10 + $periodo) {
                    $v->errors()->add('requisitos', "{$req->nombre} no puede ser requisito: debe ir en un periodo anterior.");
                }
            }
        }];
    }
}
