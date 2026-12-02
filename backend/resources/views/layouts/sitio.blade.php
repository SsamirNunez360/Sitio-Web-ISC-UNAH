<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('titulo')@yield('titulo') | @endif{{ config('sitio.nombre') }} | {{ config('sitio.campus') }}</title>
    <meta name="description" content="@yield('descripcion', 'Sitio de la carrera de Ingeniería en Sistemas Computacionales de la UNAH Campus Choluteca: plan de estudio, maestros, actividades, noticias y clases aperturadas.')">
    <meta name="theme-color" content="#2B3A67">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('img/icono-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/componentes.css') }}">
    <link rel="stylesheet" href="{{ asset('css/encabezado.css') }}">
    @stack('estilos')
</head>
<body>
    <a class="saltar" href="#contenido">Saltar al contenido</a>
    @include('partials.encabezado')

    <main id="contenido" class="principal">
        @if (session('estado'))
            <div class="contenedor" style="padding-top: 1rem">
                <div class="alerta alerta--exito" role="status">{{ session('estado') }}</div>
            </div>
        @endif
        @yield('contenido')
    </main>

    @include('partials.pie')
    <script src="{{ asset('js/sitio.js') }}" defer></script>
</body>
</html>
