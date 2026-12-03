@extends('layouts.panel')

@section('titulo', 'Docentes')

@section('panel')
    <div class="cabecera">
        <h2>Docentes</h2>
        <div class="cabecera__acciones">
            <a href="{{ route('panel.docentes.papelera') }}" class="btn btn--borde">Papelera</a>
            <a href="{{ route('panel.docentes.create') }}" class="btn btn--primario">+ Nuevo docente</a>
        </div>
    </div>

    @include('panel.docentes._filtros')

    @if ($docentes->isEmpty())
        <div class="tarjeta vacio">
            @if ($filtrando)
                <p>No se encontraron docentes con esos criterios.</p>
                <a href="{{ route('panel.docentes.index') }}" class="btn btn--borde">Limpiar filtros</a>
            @else
                <p>Todavía no hay docentes registrados.</p>
                <a href="{{ route('panel.docentes.create') }}" class="btn btn--primario">Registrar el primero</a>
            @endif
        </div>
    @else
        <p class="resumen">Mostrando {{ $docentes->firstItem() }}–{{ $docentes->lastItem() }} de {{ $docentes->total() }} docentes</p>
        @include('panel.docentes._tabla')
        {{ $docentes->links('partials.paginacion') }}
    @endif
@endsection
