@extends('layouts.sitio')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <section class="acceso">
        <div class="tarjeta acceso__tarjeta">
            <img class="acceso__logo" src="{{ asset('img/logos/isc.webp') }}" alt="Logo de Ingeniería en Sistemas Computacionales" width="400" height="400">
            <h1 class="acceso__titulo">Iniciar sesión</h1>
            <p class="acceso__ayuda">Acceso para docentes, coordinación, jefatura y directiva.</p>

            <form method="POST" action="{{ route('login.store') }}" novalidate>
                @csrf
                <div class="campo">
                    <label for="login">Usuario o correo</label>
                    <input id="login" name="login" type="text" value="{{ old('login') }}" autocomplete="username"
                        placeholder="usuario o nombre@unah.hn" required autofocus @error('login') aria-invalid="true" aria-describedby="login-error" @enderror>
                    @error('login')
                        <span id="login-error" class="campo__error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    @error('password')
                        <span id="password-error" class="campo__error">{{ $message }}</span>
                    @enderror
                </div>

                <label class="recordar">
                    <input type="checkbox" name="recordar" value="1" @checked(old('recordar'))> Mantener la sesión iniciada
                </label>

                <button type="submit" class="btn btn--primario btn--bloque">Ingresar</button>
            </form>
        </div>
    </section>
@endsection
