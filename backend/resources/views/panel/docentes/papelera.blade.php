@extends('layouts.panel')

@section('titulo', 'Papelera de docentes')

@section('panel')
    <div class="cabecera">
        <h2>Papelera de docentes</h2>
        <a href="{{ route('panel.docentes.index') }}" class="btn btn--borde">← Volver a docentes</a>
    </div>

    <form method="GET" class="filtros" role="search" style="grid-template-columns: 1fr auto">
        <div class="campo">
            <label for="buscar">Buscar en la papelera</label>
            <input id="buscar" name="buscar" type="search" value="{{ request('buscar') }}" placeholder="Nombre o correo">
        </div>
        <div class="filtros__botones">
            <button type="submit" class="btn btn--primario">Buscar</button>
            <a href="{{ route('panel.docentes.papelera') }}" class="btn btn--borde">Limpiar</a>
        </div>
    </form>

    @if ($docentes->isEmpty())
        <div class="tarjeta vacio"><p>{{ request()->filled('buscar') ? 'No hay docentes eliminados con ese criterio.' : 'La papelera está vacía.' }}</p></div>
    @else
        <div class="tabla-contenedor">
            <table class="tabla">
                <thead>
                    <tr><th>Docente</th><th>Tipo</th><th>Eliminado por</th><th>Fecha</th><th><span class="sr-only">Acciones</span></th></tr>
                </thead>
                <tbody>
                    @foreach ($docentes as $docente)
                        <tr>
                            <td><strong>{{ $docente->nombre_corto }}</strong><br><span class="ayuda">{{ $docente->nombre_completo }}</span></td>
                            <td>{{ \App\Models\Docente::TIPOS[$docente->tipo] }}</td>
                            <td>{{ $docente->eliminador?->name ?? '—' }}</td>
                            <td>{{ $docente->deleted_at->format('d/m/Y H:i') }}</td>
                            <td class="tabla__acciones">
                                <form method="POST" action="{{ route('panel.docentes.restaurar', $docente->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn--secundario btn--chico">Restaurar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $docentes->links('partials.paginacion') }}
    @endif
@endsection
