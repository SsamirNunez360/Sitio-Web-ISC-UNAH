{{--
    Cambio de nombre de la carrera (I PAC 2026): "Ingeniería en Sistemas" → "Ingeniería en Sistemas Computacionales".
    El HTML ya trae el nombre completo (bueno para buscadores); la animación es CSS (css/inicio.css)
    y el clic en el logo la repite (js/sitio.js).
--}}
<div class="nombre" data-nombre-carrera data-fase="ahora">
    <button type="button" class="nombre__logo" data-nombre-logo aria-label="Logo de Ingeniería en Sistemas Computacionales">
        <img class="nombre__antes" src="{{ asset('img/logos/is-anterior.webp') }}" alt="" width="400" height="400">
        <img class="nombre__ahora" src="{{ asset('img/logos/isc.webp') }}" alt="" width="400" height="400">
        <span class="nombre__brillo" aria-hidden="true"></span>
    </button>

    <div>
        <span class="pildora">UNAH Campus Choluteca</span>
        <h1 class="nombre__titulo">
            <span class="nombre__base">Ingeniería en Sistemas</span>
            <span class="nombre__nuevo">Computacionales</span>
        </h1>
    </div>
</div>
