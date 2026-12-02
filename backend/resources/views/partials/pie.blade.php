<footer class="pie">
    <div class="contenedor pie__columnas">
        <section>
            <img class="pie__campus" src="{{ asset('img/logos/campus-choluteca-blanco.webp') }}" alt="UNAH Campus Choluteca" width="1000" height="337" loading="lazy">
            <div class="pie__marca">
                <img src="{{ asset('img/logos/facultad-ingenieria.webp') }}" alt="Facultad de Ingeniería" width="400" height="400" loading="lazy">
                <img src="{{ asset('img/logos/isc.webp') }}" alt="" width="400" height="400" loading="lazy">
                <strong>Ingeniería en Sistemas Computacionales</strong>
            </div>
            <p class="pie__texto">
                Formamos profesionales capaces de desarrollar soluciones tecnológicas para la transformación digital
                de la zona sur y del país.
            </p>
        </section>

        <nav aria-label="Enlaces rápidos">
            <h2 class="pie__titulo">Enlaces rápidos</h2>
            <ul class="pie__lista">
                @foreach (config('sitio.enlaces') as $ruta => $texto)
                    <li><a href="{{ route($ruta) }}">{{ $texto }}</a></li>
                @endforeach
            </ul>
        </nav>

        <section>
            <h2 class="pie__titulo">Contacto</h2>
            <p class="pie__texto">Departamento de Ingeniería en Sistemas<br>UNAH Campus Choluteca</p>
            <a class="pie__externo" href="{{ config('sitio.facebook') }}" target="_blank" rel="noopener">Facebook de la carrera</a>
        </section>
    </div>

    <div class="pie__base">
        <div class="contenedor pie__base-contenido">
            <span>© {{ date('Y') }} UNAH. Todos los derechos reservados.</span>
            <span class="pie__credito">Proyecto de Programación Web (ISC-305)</span>
        </div>
    </div>
</footer>
