@extends('layouts.panel')

@section('titulo', 'Nueva asignatura')

@section('panel')
    <div class="cabecera"><h2>Nueva asignatura</h2></div>
    <form method="POST" action="{{ route('panel.asignaturas.store') }}" class="tarjeta formulario" novalidate>
        @csrf
        @include('panel.asignaturas._formulario')
        <div class="form-acciones">
            <button type="submit" class="btn btn--primario">Guardar</button>
            <a href="{{ route('panel.asignaturas.index') }}" class="btn btn--borde">Cancelar</a>
        </div>
    </form>
@endsection
