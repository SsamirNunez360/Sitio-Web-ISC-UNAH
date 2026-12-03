@extends('layouts.panel')

@section('titulo', $docente->nombre_corto)

@section('panel')
    <div class="cabecera">
        <div style="display: flex; align-items: center; gap: 1rem">
            @include('panel.docentes._foto', ['tamano' => 72])
            <div>
                <h2>{{ $docente->tratamiento }} {{ $docente->nombre_completo }}</h2>
                <span class="ayuda">Se le conoce como {{ $docente->nombre_corto }}</span>
            </div>
        </div>
        <div class="cabecera__acciones">
            <a href="{{ route('panel.docentes.index') }}" class="btn btn--borde">← Volver</a>
            <a href="{{ route('panel.docentes.edit', $docente) }}" class="btn btn--primario">Editar</a>
            @include('partials.eliminar', ['accion' => route('panel.docentes.destroy', $docente), 'nombre' => $docente->nombre_corto, 'clase' => ''])
        </div>
    </div>

    <div class="tarjeta">
        <dl class="datos">
            <dt>Tipo</dt><dd>{{ \App\Models\Docente::TIPOS[$docente->tipo] }}</dd>
            <dt>Grado</dt><dd>{{ \App\Models\Docente::GRADOS[$docente->grado] ?? 'Sin indicar' }}</dd>
            <dt>Título</dt><dd>{{ $docente->titulo ?? 'Sin indicar' }}</dd>
            <dt>Correo</dt><dd>{{ $docente->correo ?? 'Sin indicar' }}</dd>
            <dt>Estado</dt><dd>{{ $docente->activo ? 'Activo' : 'Inactivo' }} · {{ $docente->publicado ? 'Publicado en Maestros' : 'Oculto del directorio' }}</dd>
            <dt>Áreas que domina</dt>
            <dd>
                @forelse ($docente->areas() as $area)
                    <span class="etiqueta"><span class="punto" style="background: {{ $area->color }}"></span>{{ $area->nombre }}</span>
                @empty
                    Ninguna (asígnele clases)
                @endforelse
            </dd>
            <dt>Puede impartir</dt>
            <dd>{{ $docente->asignaturas->map(fn ($a) => $a->codigo . ' ' . $a->nombre)->implode(', ') ?: 'Ninguna' }}</dd>
            <dt>Trayectoria</dt><dd>{!! nl2br(e($docente->trayectoria ?? 'Sin indicar')) !!}</dd>
        </dl>

        <p class="auditoria">
            Registrado por {{ $docente->creador?->name ?? '—' }} el {{ $docente->created_at?->format('d/m/Y H:i') }}
            @if ($docente->updated_by)
                · Última edición por {{ $docente->editor?->name }} el {{ $docente->updated_at?->format('d/m/Y H:i') }}
            @endif
        </p>
    </div>
@endsection
