{{-- Formulario GET: los criterios viajan en la URL y la paginación los conserva (withQueryString). --}}
<form method="GET" action="{{ route('panel.docentes.index') }}" class="filtros" role="search">
    <div class="campo">
        <label for="buscar">Buscar</label>
        <input id="buscar" name="buscar" type="search" value="{{ request('buscar') }}" placeholder="Nombre o correo">
    </div>
    <div class="campo">
        <label for="tipo">Tipo</label>
        <select id="tipo" name="tipo">
            <option value="">Todos</option>
            @foreach (\App\Models\Docente::TIPOS as $valor => $texto)
                <option value="{{ $valor }}" @selected(request('tipo') === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
    </div>
    <div class="campo">
        <label for="activo">Estado</label>
        <select id="activo" name="activo">
            <option value="">Todos</option>
            <option value="1" @selected(request('activo') === '1')>Activo</option>
            <option value="0" @selected(request('activo') === '0')>Inactivo</option>
        </select>
    </div>
    <div class="campo">
        <label for="area_id">Área que domina</label>
        <select id="area_id" name="area_id">
            <option value="">Todas</option>
            @foreach ($areas as $area)
                <option value="{{ $area->id }}" @selected(request('area_id') == $area->id)>{{ $area->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="filtros__botones">
        <button type="submit" class="btn btn--primario">Buscar</button>
        <a href="{{ route('panel.docentes.index') }}" class="btn btn--borde">Limpiar</a>
    </div>
</form>
