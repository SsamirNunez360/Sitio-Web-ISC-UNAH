<div class="tabla-contenedor">
    <table class="tabla">
        <caption class="sr-only">Asignaturas del plan de estudio</caption>
        <thead>
            <tr>
                <th scope="col">Código</th>
                <th scope="col">Nombre</th>
                <th scope="col">UV</th>
                <th scope="col">Año / periodo</th>
                <th scope="col">Área</th>
                <th scope="col">Tipo</th>
                <th scope="col"><span class="sr-only">Acciones</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($asignaturas as $asignatura)
                <tr>
                    <td><strong>{{ $asignatura->codigo ?? '—' }}</strong></td>
                    <td>{{ $asignatura->nombre }}</td>
                    <td>{{ $asignatura->uv }}</td>
                    <td>{{ $asignatura->anio }}.º año · {{ $asignatura->periodo }}.º periodo</td>
                    <td><span class="punto" style="background: {{ $asignatura->area->color }}"></span>{{ $asignatura->area->nombre }}</td>
                    <td><span class="etiqueta">{{ ucfirst($asignatura->tipo) }}</span></td>
                    <td>
                        <div class="tabla__acciones">
                            <a href="{{ route('panel.asignaturas.show', $asignatura) }}" class="btn btn--borde btn--chico">Ver</a>
                            <a href="{{ route('panel.asignaturas.edit', $asignatura) }}" class="btn btn--primario btn--chico">Editar</a>
                            @include('partials.eliminar', ['accion' => route('panel.asignaturas.destroy', $asignatura), 'nombre' => $asignatura->nombre])
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
