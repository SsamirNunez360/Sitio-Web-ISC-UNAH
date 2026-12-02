@extends('layouts.sitio')

{{-- Inicio del panel. Los módulos (asignaturas, docentes, etc.) se agregan en los siguientes commits. --}}
@section('titulo', 'Panel')

@section('contenido')
    <x-banda-titulo titulo="Panel administrativo" :subtitulo="'Bienvenido, ' . $usuario->name" />
    <section class="seccion">
        <div class="contenedor tarjeta" style="max-width: 720px">
            <h2>Su cuenta</h2>
            <p><strong>Usuario:</strong> {{ $usuario->username }}</p>
            <p><strong>Correo:</strong> {{ $usuario->email }}</p>
            <p><strong>Rol:</strong> <span class="pildora">{{ config('sitio.roles.' . $usuario->role?->nombre, 'Sin rol') }}</span></p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn--borde">Cerrar sesión</button>
            </form>
        </div>
    </section>
@endsection
