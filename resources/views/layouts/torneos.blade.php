<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Torneos')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @yield('head')
</head>
<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('torneos.index') }}">Gestión de Torneos</a>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                @auth
                    <span class="text-white">Hola, {{ Auth::user()->name }}</span>
                    <a class="btn btn-sm btn-outline-light" href="{{ route('mi-calendario') }}">Mi calendario</a>
                    <a class="btn btn-sm btn-success" href="{{ route('torneos.create') }}">Nuevo torneo</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light">Cerrar sesión</button>
                    </form>
                @endauth
                @guest
                    <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">Iniciar sesión</a>
                    <a class="btn btn-sm btn-outline-light" href="{{ route('register') }}">Registrarse</a>
                @endguest
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @if (session('exito'))
            <div class="alert alert-success">{{ session('exito') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $mensaje)
                        <li>{{ $mensaje }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('contenido')
    </main>
</body>
</html>