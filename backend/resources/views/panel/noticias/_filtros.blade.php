{{-- Formulario GET: los criterios viajan en la URL y la paginación los conserva (withQueryString). --}}
<form method="GET" action="{{ route('panel.noticias.index') }}" class="filtros filtros--noticias" role="search">
    <div class="campo">
        <label for="buscar">Buscar</label>
        <input id="buscar" name="buscar" type="search" value="{{ request('buscar') }}" placeholder="Título o resumen">
    </div>
    <div class="campo">
        <label for="categoria">Categoría</label>
        <select id="categoria" name="categoria">
            <option value="">Todas</option>
            @foreach (\App\Models\Noticia::CATEGORIAS as $valor => $texto)
                <option value="{{ $valor }}" @selected(request('categoria') === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
    </div>
    <div class="campo">
        <label for="estado">Estado</label>
        <select id="estado" name="estado">
            <option value="">Todos</option>
            @foreach (['publicada' => 'Publicada', 'programada' => 'Programada', 'borrador' => 'Borrador'] as $valor => $texto)
                <option value="{{ $valor }}" @selected(request('estado') === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
    </div>
    <div class="campo">
        <label for="desde">Publicada desde</label>
        <input id="desde" name="desde" type="date" value="{{ request('desde') }}">
    </div>
    <div class="campo">
        <label for="hasta">Hasta</label>
        <input id="hasta" name="hasta" type="date" value="{{ request('hasta') }}">
    </div>
    <div class="filtros__botones">
        <button type="submit" class="btn btn--primario">Buscar</button>
        <a href="{{ route('panel.noticias.index') }}" class="btn btn--borde">Limpiar</a>
    </div>
    @if ($rangoInvertido)
        <span class="campo__error" style="grid-column: 1 / -1">La fecha «desde» es posterior a «hasta»: no hay resultados en ese rango.</span>
    @endif
</form>
