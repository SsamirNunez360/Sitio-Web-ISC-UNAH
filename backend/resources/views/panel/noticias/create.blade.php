@extends('layouts.panel')

@section('titulo', 'Nueva noticia')

@section('panel')
    <div class="cabecera"><h2>Nueva noticia</h2></div>
    <form method="POST" action="{{ route('panel.noticias.store') }}" enctype="multipart/form-data" class="tarjeta formulario" novalidate>
        @csrf
        @include('panel.noticias._formulario')
        <div class="form-acciones">
            <button type="submit" class="btn btn--primario">Guardar</button>
            <a href="{{ route('panel.noticias.index') }}" class="btn btn--borde">Cancelar</a>
        </div>
    </form>
@endsection
