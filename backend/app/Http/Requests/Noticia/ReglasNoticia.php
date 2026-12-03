<?php

namespace App\Http\Requests\Noticia;

use App\Models\Noticia;
use Illuminate\Validation\Rule;

trait ReglasNoticia
{
    protected function reglasBase(): array
    {
        return [
            'titulo' => ['string', 'min:5', 'max:150'],
            'categoria' => ['string', Rule::in(array_keys(Noticia::CATEGORIAS))],
            'resumen' => ['string', 'min:10', 'max:300'],
            'contenido' => ['string', 'min:10', 'max:20000'],
            'estado' => ['string', Rule::in(['borrador', 'publicada'])],
            'publicado_en' => ['nullable', 'date', 'after_or_equal:2018-01-01'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'quitar_imagen' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['titulo' => 'título', 'categoria' => 'categoría', 'publicado_en' => 'fecha de publicación'];
    }

    public function messages(): array
    {
        return ['imagen.max' => 'La imagen no debe pesar más de 3 MB.'];
    }
}
