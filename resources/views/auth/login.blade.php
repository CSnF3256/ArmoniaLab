@extends('layouts.app')
@section('title', 'Iniciar sesión')
@section('content')
<section class="form-card narrow">
    <h1>Iniciar sesión</h1>
    <p>Accede a la sección protegida de cursos.</p>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label for="email">Correo electrónico</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password" required>
        @error('password') <p class="error">{{ $message }}</p> @enderror

        <div class="remember-me-row">
            <label for="remember_me" class="remember-me-label">
                <input id="remember_me" type="checkbox" name="remember" class="remember-me-checkbox">
                <span class="remember-me-text">Recordarme</span>
            </label>
        </div>

        <button class="button full" type="submit">Ingresar</button>
    </form>
    <p class="form-footer">¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a>.</p>
</section>
@endsection
