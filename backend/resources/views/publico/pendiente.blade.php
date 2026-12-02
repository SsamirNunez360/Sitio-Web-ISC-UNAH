@extends('layouts.sitio')

{{-- Página provisional para las secciones que se construyen en los siguientes commits. --}}
@section('titulo', $seccion)

@section('contenido')
    <x-banda-titulo :titulo="$seccion" />
    <section class="seccion">
        <div class="contenedor tarjeta centrada">
            <span class="pildora">En construcción</span>
            <h2>Esta sección estará disponible pronto</h2>
            <p>Estamos preparando el contenido de «{{ $seccion }}».</p>
            <a href="{{ route('inicio') }}" class="btn btn--primario">Volver al inicio</a>
        </div>
    </section>
@endsection
