<?php

namespace App\Http\Requests\Area;

use Illuminate\Foundation\Http\FormRequest;

class StoreAreaRequest extends FormRequest
{
    use ReglasArea;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reglas = $this->reglasBase();

        foreach (['nombre', 'slug', 'color'] as $campo) {
            array_unshift($reglas[$campo], 'required');
        }
        array_unshift($reglas['orden'], 'sometimes');

        return $reglas;
    }
}
