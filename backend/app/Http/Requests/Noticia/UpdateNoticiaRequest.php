<?php

namespace App\Http\Requests\Noticia;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNoticiaRequest extends FormRequest
{
    use ReglasNoticia;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return array_map(fn (array $lista) => ['sometimes', ...$lista], $this->reglasBase());
    }
}
