@php
    $etapas = [
        ['clase' => 'antes', 'titulo' => 'Nuestros graduados',
            'texto' => 'A cada Ingeniero en Sistemas que se graduó con este nombre: su esfuerzo abrió el camino y dio prestigio a la carrera en la zona sur.'],
        ['clase' => 'puente', 'titulo' => 'Quienes vivimos el cambio',
            'texto' => 'A quienes ingresamos a Ingeniería en Sistemas y continuamos como Ingeniería en Sistemas Computacionales: somos el puente entre ambas etapas.'],
        ['clase' => 'ahora', 'titulo' => 'Las nuevas generaciones',
            'texto' => 'A quienes comienzan hoy: reciben un nombre nuevo y una historia que los respalda.'],
    ];
@endphp

<section class="seccion" aria-labelledby="legado-titulo">
    <div class="contenedor">
        <header class="legado__encabezado">
            <h2 id="legado-titulo">Un mismo camino, dos nombres</h2>
            <p>
                Desde el I PAC 2026 la carrera se llama Ingeniería en Sistemas Computacionales. Cambió el nombre, no la
                historia: lo que somos hoy se construyó con el trabajo de todas las generaciones.
            </p>
        </header>

        <ol class="etapas">
            @foreach ($etapas as $etapa)
                <li class="etapa etapa--{{ $etapa['clase'] }}">
                    <div class="etapa__logos" aria-hidden="true">
                        @if ($etapa['clase'] !== 'ahora')
                            <img class="etapa__logo etapa__logo--antes" src="{{ asset('img/logos/is-anterior.webp') }}" alt="" width="400" height="400" loading="lazy">
                        @endif
                        @if ($etapa['clase'] !== 'antes')
                            <img class="etapa__logo etapa__logo--ahora" src="{{ asset('img/logos/isc.webp') }}" alt="" width="400" height="400" loading="lazy">
                        @endif
                    </div>
                    <h3>{{ $etapa['titulo'] }}</h3>
                    <p>{{ $etapa['texto'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
