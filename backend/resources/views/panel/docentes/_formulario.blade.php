{{-- Campos compartidos por crear y editar. El formulario usa multipart para la foto. --}}
@php $marcadas = collect(old('asignaturas', $docente->asignaturas?->pluck('id') ?? []))->map(fn ($id) => (int) $id); @endphp

@if ($errors->any())
    <div class="alerta alerta--error" role="alert">Revise los campos marcados.</div>
@endif

<div class="rejilla">
    <div class="campo" style="grid-column: span 2">
        <label for="nombre_completo">Nombre completo *</label>
        <input id="nombre_completo" name="nombre_completo" value="{{ old('nombre_completo', $docente->nombre_completo) }}" required maxlength="120" @error('nombre_completo') aria-invalid="true" @enderror>
        @error('nombre_completo') <span class="campo__error">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="nombre_corto">Como se le conoce *</label>
        <input id="nombre_corto" name="nombre_corto" value="{{ old('nombre_corto', $docente->nombre_corto) }}" placeholder="PhD. Villanueva" required maxlength="60" @error('nombre_corto') aria-invalid="true" @enderror>
        @error('nombre_corto') <span class="campo__error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="rejilla">
    <div class="campo">
        <label for="tratamiento">Tratamiento *</label>
        <select id="tratamiento" name="tratamiento" required>
            @foreach (\App\Models\Docente::TRATAMIENTOS as $valor)
                <option value="{{ $valor }}" @selected(old('tratamiento', $docente->tratamiento) === $valor)>{{ $valor }}</option>
            @endforeach
        </select>
        @error('tratamiento') <span class="campo__error">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="tipo">Tipo *</label>
        <select id="tipo" name="tipo" required>
            @foreach (\App\Models\Docente::TIPOS as $valor => $texto)
                <option value="{{ $valor }}" @selected(old('tipo', $docente->tipo) === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
        @error('tipo') <span class="campo__error">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="correo">Correo institucional</label>
        <input id="correo" name="correo" type="email" value="{{ old('correo', $docente->correo) }}" placeholder="nombre@unah.edu.hn" @error('correo') aria-invalid="true" @enderror>
        @error('correo') <span class="campo__error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="rejilla">
    <div class="campo">
        <label for="grado">Grado académico</label>
        <select id="grado" name="grado">
            <option value="">Sin indicar</option>
            @foreach (\App\Models\Docente::GRADOS as $valor => $texto)
                <option value="{{ $valor }}" @selected(old('grado', $docente->grado) === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
        @error('grado') <span class="campo__error">{{ $message }}</span> @enderror
    </div>
    <div class="campo" style="grid-column: span 2">
        <label for="titulo">Título principal</label>
        <input id="titulo" name="titulo" value="{{ old('titulo', $docente->titulo) }}" placeholder="Máster en Seguridad Informática" maxlength="150">
        @error('titulo') <span class="campo__error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="campo">
    <label for="trayectoria">Trayectoria</label>
    <textarea id="trayectoria" name="trayectoria" rows="4" maxlength="3000">{{ old('trayectoria', $docente->trayectoria) }}</textarea>
    @error('trayectoria') <span class="campo__error">{{ $message }}</span> @enderror
</div>

<div class="rejilla rejilla--2">
    <div class="campo">
        <label for="foto">Foto (JPG, PNG o WebP, máx. 2 MB)</label>
        <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" @error('foto') aria-invalid="true" @enderror>
        @error('foto') <span class="campo__error">{{ $message }}</span> @enderror
        @if ($docente->foto)
            <label class="casilla"><input type="checkbox" name="quitar_foto" value="1"> Quitar la foto actual</label>
        @endif
    </div>
    <div>
        @foreach (['activo' => 'Activo (imparte clases en la carrera)', 'publicado' => 'Publicado en el directorio de Maestros'] as $campo => $texto)
            <label class="casilla">
                <input type="hidden" name="{{ $campo }}" value="0">
                <input type="checkbox" name="{{ $campo }}" value="1" @checked(old($campo, $docente->{$campo}))> {{ $texto }}
            </label>
        @endforeach
    </div>
</div>

<fieldset class="campo">
    <legend><strong>Asignaturas que puede impartir</strong> <span class="ayuda">(de aquí se calculan sus áreas)</span></legend>
    <div class="lista-marcar">
        @foreach ($asignaturas as $area => $grupo)
            <p class="ayuda" style="margin: 0.5rem 0 0.2rem"><strong>{{ $area }}</strong></p>
            @foreach ($grupo as $asignatura)
                <label>
                    <input type="checkbox" name="asignaturas[]" value="{{ $asignatura->id }}" @checked($marcadas->contains($asignatura->id))>
                    {{ $asignatura->codigo }} · {{ $asignatura->nombre }}
                </label>
            @endforeach
        @endforeach
    </div>
    @error('asignaturas.*') <span class="campo__error">{{ $message }}</span> @enderror
</fieldset>
