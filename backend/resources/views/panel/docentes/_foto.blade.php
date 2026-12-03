{{-- Foto del docente o sus iniciales si no tiene. Uso: @include('panel.docentes._foto', ['tamano' => 40]) --}}
@if ($docente->foto)
    <img class="avatar" src="{{ $docente->fotoUrl() }}" alt="" width="{{ $tamano }}" height="{{ $tamano }}" style="width: {{ $tamano }}px; height: {{ $tamano }}px">
@else
    <span class="avatar avatar--iniciales" style="width: {{ $tamano }}px; height: {{ $tamano }}px; font-size: {{ $tamano / 2.6 }}px" aria-hidden="true">
        {{ collect(explode(' ', $docente->nombre_completo))->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode('') }}
    </span>
@endif
