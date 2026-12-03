@extends('layouts.panel')

@section('titulo', 'Noticias')

@section('panel')
    <div class="cabecera">
        <h2>Noticias</h2>
        <div class="cabecera__acciones">
            <a href="{{ route('panel.noticias.papelera') }}" class="btn btn--borde">Papelera</a>
            <a href="{{ route('panel.noticias.create') }}" class="btn btn--primario">+ Nueva noticia</a>
        </div>
    </div>

    @include('panel.noticias._filtros')

    @if ($noticias->isEmpty())
        <div class="tarjeta vacio">
            @if ($filtrando)
                <p>No se encontraron noticias con esos criterios.</p>
                <a href="{{ route('panel.noticias.index') }}" class="btn btn--borde">Limpiar filtros</a>
            @else
                <p>Todavía no hay noticias.</p>
                <a href="{{ route('panel.noticias.create') }}" class="btn btn--primario">Escribir la primera</a>
            @endif
        </div>
    @else
        <p class="resumen">Mostrando {{ $noticias->firstItem() }}–{{ $noticias->lastItem() }} de {{ $noticias->total() }} noticias</p>
        @include('panel.noticias._tabla')
        {{ $noticias->links('partials.paginacion') }}
    @endif
@endsection
