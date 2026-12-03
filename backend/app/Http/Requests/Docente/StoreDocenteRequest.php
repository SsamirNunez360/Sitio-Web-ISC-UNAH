<?php

namespace App\Http\Requests\Docente;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocenteRequest extends FormRequest
{
    use ReglasDocente;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reglas = $this->reglasBase();

        foreach (['nombre_completo', 'nombre_corto', 'tratamiento', 'tipo'] as $campo) {
            array_unshift($reglas[$campo], 'required');
        }

        return $reglas;
    }
}
