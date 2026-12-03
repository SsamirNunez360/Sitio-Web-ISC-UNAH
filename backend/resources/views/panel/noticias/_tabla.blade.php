<div class="tabla-contenedor">
    <table class="tabla">
        <caption class="sr-only">Noticias de la carrera</caption>
        <thead>
            <tr>
                <th scope="col">Título</th>
                <th scope="col">Categoría</th>
                <th scope="col">Estado</th>
                <th scope="col">Publicación</th>
                <th scope="col"><span class="sr-only">Acciones</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($noticias as $noticia)
                <tr>
                    <td><strong>{{ $noticia->titulo }}</strong><br><span class="ayuda">{{ \Illuminate\Support\Str::limit($noticia->resumen, 90) }}</span></td>
                    <td><span class="pildora">{{ \App\Models\Noticia::CATEGORIAS[$noticia->categoria] }}</span></td>
                    <td><span class="etiqueta etiqueta--{{ $noticia->estado() }}">{{ ucfirst($noticia->estado()) }}</span></td>
                    <td>{{ $noticia->publicado_en?->format('d/m/Y') ?? '—' }}</td>
                    <td>
                        <div class="tabla__acciones">
                            <a href="{{ route('panel.noticias.show', $noticia) }}" class="btn btn--borde btn--chico">Ver</a>
                            <a href="{{ route('panel.noticias.edit', $noticia) }}" class="btn btn--primario btn--chico">Editar</a>
                            @include('partials.eliminar', ['accion' => route('panel.noticias.destroy', $noticia), 'nombre' => $noticia->titulo])
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
