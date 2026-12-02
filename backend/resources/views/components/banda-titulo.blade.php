@props(['titulo', 'subtitulo' => null])

{{-- Banda azul con el título de la página en mayúsculas y amarillo (guía de estilo). --}}
<section class="banda">
    <div class="contenedor">
        <h1 class="banda__titulo">{{ $titulo }}</h1>
        @if ($subtitulo)
            <p class="banda__subtitulo">{{ $subtitulo }}</p>
        @endif
    </div>
</section>
