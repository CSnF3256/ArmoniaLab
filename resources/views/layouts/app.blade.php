<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ArmoníaLab - Plataforma de Teoría Musical')</title>
    <meta name="description" content="@yield('meta_description', 'Aprende teoría musical con construcción de acordes, ejercicios interactivos y recomendaciones personalizadas en ArmoníaLab.')">
    <meta name="author" content="Camila Silva y Joel Chico">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ArmoníaLab">
    <meta property="og:title" content="@yield('title', 'ArmoníaLab - Plataforma de Teoría Musical')">
    <meta property="og:description" content="@yield('meta_description', 'Aprende teoría musical con construcción de acordes, ejercicios interactivos y recomendaciones personalizadas en ArmoníaLab.')">
    <meta property="og:locale" content="es_EC">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="stylesheet" href="/css/app.css?v=5">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <a class="skip-link" href="#main-content">Saltar al contenido principal</a>

    <header class="site-header">
        <nav class="container nav" aria-label="Navegación principal">
            <div class="brand-group">
                <a class="brand" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>
                    <span class="brand-icon">🎵</span> ArmoníaLab
                </a>
                <span class="brand-tag">Core MVC Musical</span>
            </div>

            <div class="nav-links">
                <a href="{{ route('acordes.index') }}" class="{{ request()->routeIs('acordes.index') ? 'active' : '' }}" @if(request()->routeIs('acordes.index')) aria-current="page" @endif>🎹 Constructor de Acordes</a>

                @auth
                    <a href="{{ route('acordes.biblioteca') }}" class="{{ request()->routeIs('acordes.biblioteca') ? 'active' : '' }}" @if(request()->routeIs('acordes.biblioteca')) aria-current="page" @endif>📚 Biblioteca</a>
                    <a href="{{ route('ejercicios.index') }}" class="{{ request()->routeIs('ejercicios.*') ? 'active' : '' }}" @if(request()->routeIs('ejercicios.*')) aria-current="page" @endif>✍️ Ejercicios</a>
                    @if(auth()->user()->isEstudiante())
                        <a href="{{ route('progreso.index') }}" class="{{ request()->routeIs('progreso.*') ? 'active' : '' }}" @if(request()->routeIs('progreso.*')) aria-current="page" @endif>📊 Mi Progreso</a>
                    @endif
                    <a href="{{ route('cursos.index') }}" class="{{ request()->routeIs('cursos.*') ? 'active' : '' }}" @if(request()->routeIs('cursos.*')) aria-current="page" @endif>🎓 Cursos</a>

                    @if(auth()->user()->isAdmin() || auth()->user()->isDocente())
                        <a href="{{ route('admin.dashboard') }}" class="admin-badge-nav {{ request()->routeIs('admin.*') ? 'active' : '' }}" @if(request()->routeIs('admin.*')) aria-current="page" @endif>⚙️ Panel Admin</a>
                    @endif

                    <div class="user-pill">
                        <span class="user-role-tag {{ auth()->user()->role }}">{{ ucfirst(auth()->user()->role) }}</span>
                        <span class="user-name">{{ auth()->user()->name }}</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="inline-form">
                        @csrf
                        <button class="link-button logout-btn" type="submit" title="Cerrar sesión">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}" @if(request()->routeIs('login')) aria-current="page" @endif>Iniciar sesión</a>
                    <a class="button small {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}" @if(request()->routeIs('register')) aria-current="page" @endif>Crear cuenta</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="container main-content" id="main-content" tabindex="-1">
        @if (session('success'))
            <div class="alert success" role="status" aria-live="polite">
                <span class="alert-icon">✓</span>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('resultado_exito'))
            <div class="alert success" role="status" aria-live="polite">
                <span class="alert-icon">🎉</span>
                <div>{{ session('resultado_exito') }}</div>
            </div>
        @endif

        @if (session('resultado_error'))
            <div class="alert danger" role="alert" aria-live="assertive">
                <span class="alert-icon">⚠️</span>
                <div>{{ session('resultado_error') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert danger" role="alert" aria-live="assertive">
                <span class="alert-icon">❌</span>
                <div>
                    <strong>Por favor corrige los siguientes errores:</strong>
                    <ul class="error-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-content">
            <p><strong>ArmoníaLab</strong> — Plataforma de aprendizaje de teoría musical y visualización armónica.</p>
            <p class="footer-meta">UDLA | ITIZ-2201 Ingeniería Web | Proyecto de Análisis y Core MVC | Camila Silva & Joel Chico</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
