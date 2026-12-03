<?php

namespace App\Http\Requests\Docente;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDocenteRequest extends FormRequest
{
    use ReglasDocente;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reglas = $this->reglasBase();

        foreach ($reglas as $campo => $lista) {
            if ($campo !== 'asignaturas.*') {
                array_unshift($reglas[$campo], 'sometimes');
            }
        }

        return $reglas;
    }
}
