@extends('layouts.panel')

@section('titulo', 'Editar ' . $docente->nombre_corto)

@section('panel')
    <div class="cabecera"><h2>Editar {{ $docente->nombre_corto }}</h2></div>
    <form method="POST" action="{{ route('panel.docentes.update', $docente) }}" enctype="multipart/form-data" class="tarjeta formulario" novalidate>
        @csrf
        @method('PUT')
        @include('panel.docentes._formulario')
        <div class="form-acciones">
            <button type="submit" class="btn btn--primario">Guardar cambios</button>
            <a href="{{ route('panel.docentes.show', $docente) }}" class="btn btn--borde">Cancelar</a>
        </div>
    </form>
@endsection
