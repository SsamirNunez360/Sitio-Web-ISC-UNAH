@extends('layouts.sitio')

@section('titulo', 'Inicio')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/inicio.css') }}">
@endpush

@section('contenido')
    <section class="bienvenida">
        <div class="contenedor bienvenida__contenido">
            @include('publico.inicio._nombre-carrera')
            <p class="bienvenida__texto">
                Formamos profesionales que desarrollan soluciones tecnológicas innovadoras para la transformación digital
                y el desarrollo sostenible de la región sur y del país.
            </p>
            <div class="bienvenida__acciones">
                <a href="{{ route('carrera') }}" class="btn btn--primario">Conozca la carrera</a>
                <a href="{{ route('clases') }}" class="btn btn--secundario">Clases aperturadas</a>
            </div>
        </div>
    </section>

    @include('publico.inicio._legado')
    @include('publico.inicio._accesos')
@endsection
