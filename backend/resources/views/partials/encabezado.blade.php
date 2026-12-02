<header class="identidad">
    <div class="contenedor identidad__barra">
        <a href="{{ route('inicio') }}" class="identidad__campus">
            <img src="{{ asset('img/logos/campus-choluteca-color.webp') }}" alt="UNAH Campus Choluteca" width="1000" height="337">
        </a>
        <div class="identidad__derecha">
            <img class="identidad__facultad" src="{{ asset('img/logos/facultad-ingenieria.webp') }}" alt="Facultad de Ingeniería UNAH" width="400" height="400">
            <a href="{{ route('inicio') }}" class="identidad__carrera">
                <span class="identidad__nombre">Ingeniería en<br>Sistemas Computacionales</span>
                <img src="{{ asset('img/logos/isc.webp') }}" alt="Logo de Ingeniería en Sistemas Computacionales" width="400" height="400">
            </a>
        </div>
    </div>
</header>

<nav class="navegacion" aria-label="Menú principal">
    <div class="contenedor navegacion__barra">
        <button type="button" class="navegacion__hamburguesa" aria-expanded="false" aria-controls="menu-principal" data-menu-boton>
            <span aria-hidden="true" data-icono>☰</span> Menú
        </button>

        <div id="menu-principal" class="menu">
            <ul class="menu__lista">
                @foreach (config('sitio.enlaces') as $ruta => $texto)
                    <li>
                        <a href="{{ route($ruta) }}" @class(['menu__enlace', 'menu__enlace--activo' => request()->routeIs($ruta)])
                            @if (request()->routeIs($ruta)) aria-current="page" @endif>{{ $texto }}</a>
                    </li>
                @endforeach
            </ul>

            <div class="menu__sesion">
                @auth
                    <a href="{{ route('panel.inicio') }}" class="btn btn--secundario">Panel</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn menu__salir">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn--secundario">Iniciar sesión</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
