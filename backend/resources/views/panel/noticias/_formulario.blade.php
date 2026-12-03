{{-- Campos compartidos por crear y editar (multipart por la imagen). --}}
@php
    $estado = old('estado', $noticia->publicado_en ? 'publicada' : 'borrador');
    $fecha = old('publicado_en', $noticia->publicado_en?->format('Y-m-d'));
@endphp

@if ($errors->any())
    <div class="alerta alerta--error" role="alert">Revise los campos marcados.</div>
@endif

<div class="campo">
    <label for="titulo">Título *</label>
    <input id="titulo" name="titulo" value="{{ old('titulo', $noticia->titulo) }}" required maxlength="150" @error('titulo') aria-invalid="true" @enderror>
    @if ($noticia->slug) <span class="ayuda">Dirección: /noticias/{{ $noticia->slug }}</span> @endif
    @error('titulo') <span class="campo__error">{{ $message }}</span> @enderror
</div>

<div class="rejilla">
    <div class="campo">
        <label for="categoria">Categoría *</label>
        <select id="categoria" name="categoria" required>
            @foreach (\App\Models\Noticia::CATEGORIAS as $valor => $texto)
                <option value="{{ $valor }}" @selected(old('categoria', $noticia->categoria) === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
        @error('categoria') <span class="campo__error">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="estado">Estado *</label>
        <select id="estado" name="estado" required>
            <option value="borrador" @selected($estado === 'borrador')>Borrador (no se publica)</option>
            <option value="publicada" @selected($estado === 'publicada')>Publicada</option>
        </select>
        @error('estado') <span class="campo__error">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="publicado_en">Fecha de publicación</label>
        <input id="publicado_en" name="publicado_en" type="date" value="{{ $fecha }}" @error('publicado_en') aria-invalid="true" @enderror>
        <span class="ayuda">Vacía = hoy. Una fecha futura la programa.</span>
        @error('publicado_en') <span class="campo__error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="campo">
    <label for="resumen">Resumen * <span class="ayuda">(se muestra en la tarjeta, máx. 300 caracteres)</span></label>
    <textarea id="resumen" name="resumen" rows="2" maxlength="300" required @error('resumen') aria-invalid="true" @enderror>{{ old('resumen', $noticia->resumen) }}</textarea>
    @error('resumen') <span class="campo__error">{{ $message }}</span> @enderror
</div>

<div class="campo">
    <label for="contenido">Contenido *</label>
    <textarea id="contenido" name="contenido" rows="8" required @error('contenido') aria-invalid="true" @enderror>{{ old('contenido', $noticia->contenido) }}</textarea>
    @error('contenido') <span class="campo__error">{{ $message }}</span> @enderror
</div>

<div class="campo">
    <label for="imagen">Imagen (JPG, PNG o WebP, máx. 3 MB)</label>
    <input id="imagen" name="imagen" type="file" accept="image/jpeg,image/png,image/webp" @error('imagen') aria-invalid="true" @enderror>
    @error('imagen') <span class="campo__error">{{ $message }}</span> @enderror
    @if ($noticia->imagen)
        <img src="{{ $noticia->imagenUrl() }}" alt="Imagen actual" class="miniatura">
        <label class="casilla"><input type="checkbox" name="quitar_imagen" value="1"> Quitar la imagen actual</label>
    @endif
</div>
