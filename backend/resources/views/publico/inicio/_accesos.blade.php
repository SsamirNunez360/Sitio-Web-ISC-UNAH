@php
    $accesos = [
        ['ruta' => 'plan', 'titulo' => 'Plan de estudio', 'texto' => 'Las 53 asignaturas, sus requisitos y el flujograma interactivo.'],
        ['ruta' => 'maestros', 'titulo' => 'Maestros', 'texto' => 'Conozca a los docentes, sus títulos y las clases que imparten.'],
        ['ruta' => 'actividades', 'titulo' => 'Actividades', 'texto' => 'Ferias, giras, semanas de la carrera y proyectos de los estudiantes.'],
        ['ruta' => 'clases', 'titulo' => 'Clases aperturadas', 'texto' => 'Secciones, horarios y laboratorios del periodo.'],
    ];
@endphp

<section class="seccion seccion--gris">
    <div class="contenedor">
        <h2>Explore la carrera</h2>
        <div class="accesos">
            @foreach ($accesos as $acceso)
                <a href="{{ route($acceso['ruta']) }}" class="tarjeta acceso-rapido">
                    <h3>{{ $acceso['titulo'] }}</h3>
                    <p>{{ $acceso['texto'] }}</p>
                    <span aria-hidden="true">Ver más →</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
