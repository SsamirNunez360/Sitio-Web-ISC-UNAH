<?php

namespace App\Http\Requests\Asignatura;

use Illuminate\Foundation\Http\FormRequest;

class StoreAsignaturaRequest extends FormRequest
{
    use ReglasAsignatura;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reglas = $this->reglasBase();

        foreach (['area_id', 'nombre', 'uv', 'anio', 'periodo', 'tipo'] as $campo) {
            array_unshift($reglas[$campo], 'required');
        }

        return $reglas;
    }
}
