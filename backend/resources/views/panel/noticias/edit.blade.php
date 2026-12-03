@extends('layouts.panel')

@section('titulo', 'Editar noticia')

@section('panel')
    <div class="cabecera"><h2>Editar noticia</h2></div>
    <form method="POST" action="{{ route('panel.noticias.update', $noticia) }}" enctype="multipart/form-data" class="tarjeta formulario" novalidate>
        @csrf
        @method('PUT')
        @include('panel.noticias._formulario')
        <div class="form-acciones">
            <button type="submit" class="btn btn--primario">Guardar cambios</button>
            <a href="{{ route('panel.noticias.show', $noticia) }}" class="btn btn--borde">Cancelar</a>
        </div>
    </form>
@endsection
