@extends('layouts.panel')

@section('titulo', 'Nuevo docente')

@section('panel')
    <div class="cabecera"><h2>Nuevo docente</h2></div>
    <form method="POST" action="{{ route('panel.docentes.store') }}" enctype="multipart/form-data" class="tarjeta formulario" novalidate>
        @csrf
        @include('panel.docentes._formulario')
        <div class="form-acciones">
            <button type="submit" class="btn btn--primario">Guardar</button>
            <a href="{{ route('panel.docentes.index') }}" class="btn btn--borde">Cancelar</a>
        </div>
    </form>
@endsection
