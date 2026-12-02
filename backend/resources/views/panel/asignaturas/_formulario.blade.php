{{-- Campos compartidos por crear y editar. old() conserva lo escrito si la validación falla. --}}
@php $marcados = collect(old('requisitos', $asignatura->requisitos?->pluck('id') ?? []))->map(fn ($id) => (int) $id); @endphp

@if ($errors->any())
    <div class="alerta alerta--error" role="alert">Revise los campos marcados.</div>
@endif

<div class="rejilla">
    <div class="campo">
        <label for="codigo">Código</label>
        <input id="codigo" name="codigo" value="{{ old('codigo', $asignatura->codigo) }}" placeholder="ISC-305" maxlength="10" @error('codigo') aria-invalid="true" @enderror>
        <span class="ayuda">Vacío solo para la práctica profesional.</span>
        @error('codigo') <span class="campo__error">{{ $message }}</span> @enderror
    </div>
    <div class="campo" style="grid-column: span 2">
        <label for="nombre">Nombre *</label>
        <input id="nombre" name="nombre" value="{{ old('nombre', $asignatura->nombre) }}" required maxlength="150" @error('nombre') aria-invalid="true" @enderror>
        @error('nombre') <span class="campo__error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="rejilla">
    <div class="campo">
        <label for="area_id">Área del conocimiento *</label>
        <select id="area_id" name="area_id" required @error('area_id') aria-invalid="true" @enderror>
            <option value="">Seleccione…</option>
            @foreach ($areas as $area)
                <option value="{{ $area->id }}" @selected(old('area_id', $asignatura->area_id) == $area->id)>{{ $area->nombre }}</option>
            @endforeach
        </select>
        @error('area_id') <span class="campo__error">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="tipo">Tipo *</label>
        <select id="tipo" name="tipo" required>
            @foreach (\App\Models\Asignatura::TIPOS as $tipo)
                <option value="{{ $tipo }}" @selected(old('tipo', $asignatura->tipo) === $tipo)>{{ ucfirst($tipo) }}</option>
            @endforeach
        </select>
        @error('tipo') <span class="campo__error">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="uv">Unidades valorativas *</label>
        <input id="uv" name="uv" type="number" min="0" max="10" value="{{ old('uv', $asignatura->uv) }}" required @error('uv') aria-invalid="true" @enderror>
        @error('uv') <span class="campo__error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="rejilla">
    @foreach (['anio' => ['Año *', 5], 'periodo' => ['Periodo *', 3], 'columna' => ['Columna en el flujograma', 5]] as $campo => [$etiqueta, $max])
        <div class="campo">
            <label for="{{ $campo }}">{{ $etiqueta }}</label>
            <input id="{{ $campo }}" name="{{ $campo }}" type="number" min="1" max="{{ $max }}" value="{{ old($campo, $asignatura->{$campo}) }}"
                @if ($campo !== 'columna') required @endif @error($campo) aria-invalid="true" @enderror>
            @error($campo) <span class="campo__error">{{ $message }}</span> @enderror
        </div>
    @endforeach
</div>

<label class="casilla">
    <input type="hidden" name="es_laboratorio" value="0">
    <input type="checkbox" name="es_laboratorio" value="1" @checked(old('es_laboratorio', $asignatura->es_laboratorio))>
    Se imparte en laboratorio
</label>

<fieldset class="campo">
    <legend><strong>Requisitos</strong> <span class="ayuda">(deben ir en un periodo anterior)</span></legend>
    <div class="lista-marcar">
        @foreach ($posibles as $posible)
            <label>
                <input type="checkbox" name="requisitos[]" value="{{ $posible->id }}" @checked($marcados->contains($posible->id))>
                {{ $posible->codigo }} · {{ $posible->nombre }} <span class="ayuda">({{ $posible->anio }}.{{ $posible->periodo }})</span>
            </label>
        @endforeach
    </div>
    @error('requisitos') <span class="campo__error">{{ $message }}</span> @enderror
    @error('requisitos.*') <span class="campo__error">{{ $message }}</span> @enderror
</fieldset>
