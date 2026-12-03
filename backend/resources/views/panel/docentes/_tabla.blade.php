<div class="tabla-contenedor">
    <table class="tabla">
        <caption class="sr-only">Docentes de la carrera</caption>
        <thead>
            <tr>
                <th scope="col"><span class="sr-only">Foto</span></th>
                <th scope="col">Docente</th>
                <th scope="col">Tipo</th>
                <th scope="col">Áreas que domina</th>
                <th scope="col">Clases</th>
                <th scope="col">Estado</th>
                <th scope="col"><span class="sr-only">Acciones</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($docentes as $docente)
                <tr>
                    <td>@include('panel.docentes._foto', ['tamano' => 40])</td>
                    <td><strong>{{ $docente->nombre_corto }}</strong><br><span class="ayuda">{{ $docente->correo ?? $docente->nombre_completo }}</span></td>
                    <td>{{ \App\Models\Docente::TIPOS[$docente->tipo] }}</td>
                    <td>
                        @forelse ($docente->areas() as $area)
                            <span class="punto" style="background: {{ $area->color }}" title="{{ $area->nombre }}"></span>
                        @empty
                            —
                        @endforelse
                    </td>
                    <td>{{ $docente->asignaturas->count() }}</td>
                    <td>
                        <span class="etiqueta">{{ $docente->activo ? 'Activo' : 'Inactivo' }}</span>
                        @unless ($docente->publicado) <span class="etiqueta">Oculto</span> @endunless
                    </td>
                    <td>
                        <div class="tabla__acciones">
                            <a href="{{ route('panel.docentes.show', $docente) }}" class="btn btn--borde btn--chico">Ver</a>
                            <a href="{{ route('panel.docentes.edit', $docente) }}" class="btn btn--primario btn--chico">Editar</a>
                            @include('partials.eliminar', ['accion' => route('panel.docentes.destroy', $docente), 'nombre' => $docente->nombre_corto])
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
