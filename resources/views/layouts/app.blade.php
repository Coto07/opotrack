<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'OpoTrack')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">OpoTrack</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Inicio</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('temario.index') }}">Temario</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('calendario.index') }}">Calendario</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('tests.create') }}">Hacer test</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('tests.index') }}">Historial</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('marcas.index') }}">Pruebas físicas</a></li>
                        
                        @if (auth()->user()->esAdmin())
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.inicio') }}">Administración</a></li>
                        @endif
                        <li class="nav-item"><span class="nav-link text-white-50">{{ auth()->user()->name }}</span></li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm">Cerrar sesión</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a></li>
                        <li class="nav-item"><a class="btn btn-light btn-sm" href="{{ route('registro') }}">Registrarse</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        {{-- Mensajes de éxito y error (vienen del controlador con ->with()) --}}
        @if (session('exito'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('exito') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('contenido')
    </main>
</body>
</html>