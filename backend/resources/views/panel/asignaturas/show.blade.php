@extends('layouts.panel')

@section('titulo', $asignatura->nombre)

@section('panel')
    <div class="cabecera">
        <h2>{{ $asignatura->codigo ? $asignatura->codigo . ' · ' : '' }}{{ $asignatura->nombre }}</h2>
        <div class="cabecera__acciones">
            <a href="{{ route('panel.asignaturas.index') }}" class="btn btn--borde">← Volver</a>
            <a href="{{ route('panel.asignaturas.edit', $asignatura) }}" class="btn btn--primario">Editar</a>
            @include('partials.eliminar', ['accion' => route('panel.asignaturas.destroy', $asignatura), 'nombre' => $asignatura->nombre, 'clase' => ''])
        </div>
    </div>

    <div class="tarjeta">
        <dl class="datos">
            <dt>Área</dt>
            <dd><span class="punto" style="background: {{ $asignatura->area->color }}"></span>{{ $asignatura->area->nombre }}</dd>
            <dt>Unidades valorativas</dt><dd>{{ $asignatura->uv }}</dd>
            <dt>Ubicación en el plan</dt><dd>{{ $asignatura->anio }}.º año, {{ $asignatura->periodo }}.º periodo{{ $asignatura->columna ? ', columna ' . $asignatura->columna : '' }}</dd>
            <dt>Tipo</dt><dd><span class="etiqueta">{{ ucfirst($asignatura->tipo) }}</span></dd>
            <dt>Laboratorio</dt><dd>{{ $asignatura->es_laboratorio ? 'Sí' : 'No' }}</dd>
            <dt>Requisitos</dt>
            <dd>{{ $asignatura->requisitos->map(fn ($r) => $r->codigo . ' ' . $r->nombre)->implode(', ') ?: 'Ninguno' }}</dd>
            <dt>Habilita</dt>
            <dd>{{ $asignatura->habilita->map(fn ($r) => $r->codigo . ' ' . $r->nombre)->implode(', ') ?: 'Ninguna' }}</dd>
        </dl>

        <p class="auditoria">
            Creada por {{ $asignatura->creador?->name ?? '—' }} el {{ $asignatura->created_at?->format('d/m/Y H:i') }}
            @if ($asignatura->updated_by)
                · Última edición por {{ $asignatura->editor?->name }} el {{ $asignatura->updated_at?->format('d/m/Y H:i') }}
            @endif
        </p>
    </div>
@endsection
