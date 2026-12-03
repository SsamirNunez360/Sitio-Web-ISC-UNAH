@extends('layouts.panel')

@section('titulo', 'Papelera de noticias')

@section('panel')
    <div class="cabecera">
        <h2>Papelera de noticias</h2>
        <a href="{{ route('panel.noticias.index') }}" class="btn btn--borde">← Volver a noticias</a>
    </div>

    <form method="GET" class="filtros" role="search" style="grid-template-columns: 1fr auto">
        <div class="campo">
            <label for="buscar">Buscar en la papelera</label>
            <input id="buscar" name="buscar" type="search" value="{{ request('buscar') }}" placeholder="Título o resumen">
        </div>
        <div class="filtros__botones">
            <button type="submit" class="btn btn--primario">Buscar</button>
            <a href="{{ route('panel.noticias.papelera') }}" class="btn btn--borde">Limpiar</a>
        </div>
    </form>

    @if ($noticias->isEmpty())
        <div class="tarjeta vacio"><p>{{ request()->filled('buscar') ? 'No hay noticias eliminadas con ese criterio.' : 'La papelera está vacía.' }}</p></div>
    @else
        <div class="tabla-contenedor">
            <table class="tabla">
                <thead>
                    <tr><th>Título</th><th>Categoría</th><th>Eliminada por</th><th>Fecha</th><th><span class="sr-only">Acciones</span></th></tr>
                </thead>
                <tbody>
                    @foreach ($noticias as $noticia)
                        <tr>
                            <td><strong>{{ $noticia->titulo }}</strong></td>
                            <td>{{ \App\Models\Noticia::CATEGORIAS[$noticia->categoria] }}</td>
                            <td>{{ $noticia->eliminador?->name ?? '—' }}</td>
                            <td>{{ $noticia->deleted_at->format('d/m/Y H:i') }}</td>
                            <td class="tabla__acciones">
                                <form method="POST" action="{{ route('panel.noticias.restaurar', $noticia->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn--secundario btn--chico">Restaurar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $noticias->links('partials.paginacion') }}
    @endif
@endsection
