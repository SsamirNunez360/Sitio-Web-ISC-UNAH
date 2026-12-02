<?php

namespace App\Http\Requests\Area;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAreaRequest extends FormRequest
{
    use ReglasArea;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reglas = $this->reglasBase((int) $this->route('id'));

        foreach ($reglas as $campo => $lista) {
            array_unshift($reglas[$campo], 'sometimes');
        }

        return $reglas;
    }
}
