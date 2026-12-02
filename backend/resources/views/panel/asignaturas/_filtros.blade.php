{{-- Formulario GET: los criterios viajan en la URL y la paginación los conserva (withQueryString). --}}
<form method="GET" action="{{ route('panel.asignaturas.index') }}" class="filtros" role="search">
    <div class="campo">
        <label for="buscar">Buscar</label>
        <input id="buscar" name="buscar" type="search" value="{{ request('buscar') }}" placeholder="Código o nombre, p. ej. ISC-305">
    </div>
    <div class="campo">
        <label for="area_id">Área</label>
        <select id="area_id" name="area_id">
            <option value="">Todas</option>
            @foreach ($areas as $area)
                <option value="{{ $area->id }}" @selected(request('area_id') == $area->id)>{{ $area->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="campo">
        <label for="anio">Año</label>
        <select id="anio" name="anio">
            <option value="">Todos</option>
            @foreach (range(1, 5) as $anio)
                <option value="{{ $anio }}" @selected(request('anio') == $anio)>{{ $anio }}.º año</option>
            @endforeach
        </select>
    </div>
    <div class="campo">
        <label for="tipo">Tipo</label>
        <select id="tipo" name="tipo">
            <option value="">Todos</option>
            @foreach (\App\Models\Asignatura::TIPOS as $tipo)
                <option value="{{ $tipo }}" @selected(request('tipo') === $tipo)>{{ ucfirst($tipo) }}</option>
            @endforeach
        </select>
    </div>
    <div class="filtros__botones">
        <button type="submit" class="btn btn--primario">Buscar</button>
        <a href="{{ route('panel.asignaturas.index') }}" class="btn btn--borde">Limpiar</a>
    </div>
</form>
