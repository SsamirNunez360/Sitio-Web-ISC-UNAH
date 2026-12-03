<?php

namespace App\Http\Requests\Noticia;

use Illuminate\Foundation\Http\FormRequest;

class StoreNoticiaRequest extends FormRequest
{
    use ReglasNoticia;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reglas = $this->reglasBase();

        foreach (['titulo', 'categoria', 'resumen', 'contenido', 'estado'] as $campo) {
            array_unshift($reglas[$campo], 'required');
        }

        return $reglas;
    }
}
