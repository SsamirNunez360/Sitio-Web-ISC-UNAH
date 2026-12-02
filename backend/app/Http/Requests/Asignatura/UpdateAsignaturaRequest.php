<?php

namespace App\Http\Requests\Asignatura;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAsignaturaRequest extends FormRequest
{
    use ReglasAsignatura;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reglas = $this->reglasBase($this->idActual());

        foreach ($reglas as $campo => $lista) {
            if ($campo !== 'requisitos.*') {
                array_unshift($reglas[$campo], 'sometimes');
            }
        }

        return $reglas;
    }
}
