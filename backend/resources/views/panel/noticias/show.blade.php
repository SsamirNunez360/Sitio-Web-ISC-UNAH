@extends('layouts.panel')

@section('titulo', $noticia->titulo)

@section('panel')
    <div class="cabecera">
        <h2>{{ $noticia->titulo }}</h2>
        <div class="cabecera__acciones">
            <a href="{{ route('panel.noticias.index') }}" class="btn btn--borde">← Volver</a>
            <a href="{{ route('panel.noticias.edit', $noticia) }}" class="btn btn--primario">Editar</a>
            @include('partials.eliminar', ['accion' => route('panel.noticias.destroy', $noticia), 'nombre' => $noticia->titulo, 'clase' => ''])
        </div>
    </div>

    <article class="tarjeta formulario">
        <p>
            <span class="pildora">{{ \App\Models\Noticia::CATEGORIAS[$noticia->categoria] }}</span>
            <span class="etiqueta etiqueta--{{ $noticia->estado() }}">{{ ucfirst($noticia->estado()) }}</span>
            @if ($noticia->publicado_en)
                <span class="ayuda">· {{ $noticia->publicado_en->translatedFormat('j \d\e F \d\e Y') }}</span>
            @endif
        </p>
        @if ($noticia->imagen)
            <img src="{{ $noticia->imagenUrl() }}" alt="" class="noticia__imagen">
        @endif
        <p><strong>{{ $noticia->resumen }}</strong></p>
        <div>{!! nl2br(e($noticia->contenido)) !!}</div>

        <p class="auditoria">
            Escrita por {{ $noticia->creador?->name ?? '—' }} el {{ $noticia->created_at?->format('d/m/Y H:i') }}
            @if ($noticia->updated_by)
                · Última edición por {{ $noticia->editor?->name }} el {{ $noticia->updated_at?->format('d/m/Y H:i') }}
            @endif
            · Dirección pública: /noticias/{{ $noticia->slug }}
        </p>
    </article>
@endsection
