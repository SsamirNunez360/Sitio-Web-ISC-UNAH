@extends('layouts.panel')

@section('titulo', 'Papelera de asignaturas')

@section('panel')
    <div class="cabecera">
        <h2>Papelera de asignaturas</h2>
        <a href="{{ route('panel.asignaturas.index') }}" class="btn btn--borde">← Volver a asignaturas</a>
    </div>

    <form method="GET" class="filtros" role="search" style="grid-template-columns: 1fr auto">
        <div class="campo">
            <label for="buscar">Buscar en la papelera</label>
            <input id="buscar" name="buscar" type="search" value="{{ request('buscar') }}" placeholder="Código o nombre">
        </div>
        <div class="filtros__botones">
            <button type="submit" class="btn btn--primario">Buscar</button>
            <a href="{{ route('panel.asignaturas.papelera') }}" class="btn btn--borde">Limpiar</a>
        </div>
    </form>

    @if ($asignaturas->isEmpty())
        <div class="tarjeta vacio"><p>{{ request()->filled('buscar') ? 'No hay asignaturas eliminadas con ese criterio.' : 'La papelera está vacía.' }}</p></div>
    @else
        <div class="tabla-contenedor">
            <table class="tabla">
                <thead>
                    <tr><th>Código</th><th>Nombre</th><th>Área</th><th>Eliminada por</th><th>Fecha</th><th><span class="sr-only">Acciones</span></th></tr>
                </thead>
                <tbody>
                    @foreach ($asignaturas as $asignatura)
                        <tr>
                            <td><strong>{{ $asignatura->codigo ?? '—' }}</strong></td>
                            <td>{{ $asignatura->nombre }}</td>
                            <td>{{ $asignatura->area?->nombre }}</td>
                            <td>{{ $asignatura->eliminador?->name ?? '—' }}</td>
                            <td>{{ $asignatura->deleted_at->format('d/m/Y H:i') }}</td>
                            <td class="tabla__acciones">
                                <form method="POST" action="{{ route('panel.asignaturas.restaurar', $asignatura->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn--secundario btn--chico">Restaurar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $asignaturas->links('partials.paginacion') }}
    @endif
@endsection
