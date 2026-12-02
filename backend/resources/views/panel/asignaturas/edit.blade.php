@extends('layouts.panel')

@section('titulo', 'Editar ' . $asignatura->nombre)

@section('panel')
    <div class="cabecera"><h2>Editar {{ $asignatura->codigo ?? $asignatura->nombre }}</h2></div>
    <form method="POST" action="{{ route('panel.asignaturas.update', $asignatura) }}" class="tarjeta formulario" novalidate>
        @csrf
        @method('PUT')
        @include('panel.asignaturas._formulario')
        <div class="form-acciones">
            <button type="submit" class="btn btn--primario">Guardar cambios</button>
            <a href="{{ route('panel.asignaturas.show', $asignatura) }}" class="btn btn--borde">Cancelar</a>
        </div>
    </form>
@endsection
