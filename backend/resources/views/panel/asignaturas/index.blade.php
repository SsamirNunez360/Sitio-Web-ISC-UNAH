@extends('layouts.panel')

@section('titulo', 'Asignaturas')

@section('panel')
    <div class="cabecera">
        <h2>Asignaturas del plan de estudio</h2>
        <div class="cabecera__acciones">
            <a href="{{ route('panel.asignaturas.papelera') }}" class="btn btn--borde">Papelera</a>
            <a href="{{ route('panel.asignaturas.create') }}" class="btn btn--primario">+ Nueva asignatura</a>
        </div>
    </div>

    @include('panel.asignaturas._filtros')

    @if ($asignaturas->isEmpty())
        <div class="tarjeta vacio">
            @if ($filtrando)
                <p>No se encontraron asignaturas con esos criterios.</p>
                <a href="{{ route('panel.asignaturas.index') }}" class="btn btn--borde">Limpiar filtros</a>
            @else
                <p>Todavía no hay asignaturas registradas.</p>
                <a href="{{ route('panel.asignaturas.create') }}" class="btn btn--primario">Crear la primera</a>
            @endif
        </div>
    @else
        <p class="resumen">
            Mostrando {{ $asignaturas->firstItem() }}–{{ $asignaturas->lastItem() }} de {{ $asignaturas->total() }} asignaturas
        </p>
        @include('panel.asignaturas._tabla')
        {{ $asignaturas->links('partials.paginacion') }}
    @endif
@endsection
