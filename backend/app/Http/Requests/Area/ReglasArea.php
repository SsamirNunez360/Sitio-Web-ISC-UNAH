<?php

namespace App\Http\Requests\Area;

use App\Http\Requests\Concerns\AvisaPapelera;
use App\Models\Area;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

trait ReglasArea
{
    use AvisaPapelera;

    /**
     * Al crear sin slug, se genera del nombre (al editar no cambia solo, para no romper URLs).
     * El color se guarda en mayúsculas.
     */
    protected function prepareForValidation(): void
    {
        if ($this->isMethod('post') && $this->filled('nombre') && ! $this->filled('slug')) {
            $this->merge(['slug' => Str::slug($this->input('nombre'))]);
        }
        if ($this->filled('color')) {
            $this->merge(['color' => strtoupper(trim((string) $this->input('color')))]);
        }
    }

    protected function reglasBase(?int $ignorarId = null): array
    {
        return [
            'nombre' => ['string', 'min:3', 'max:120', Rule::unique('areas', 'nombre')->ignore($ignorarId)],
            'slug' => ['string', 'max:80', 'alpha_dash', Rule::unique('areas', 'slug')->ignore($ignorarId)],
            'color' => ['string', 'regex:/^#[0-9A-F]{6}$/'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'orden' => ['integer', 'min:1', 'max:99'],
        ];
    }

    public function messages(): array
    {
        return ['color.regex' => 'El color debe ser hexadecimal de 6 dígitos, por ejemplo #40649A.'];
    }

    public function after(): array
    {
        return [fn (Validator $v) => $this->avisarPapelera($v, Area::class, ['nombre', 'slug'])];
    }
}
