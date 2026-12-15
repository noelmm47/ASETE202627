<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Biblioteca')</title>
    {{-- NO pongas @vite(...) si no has hecho npm install && npm run build --}}
</head>
<body>
<nav>
    @auth
        <a href="{{ route('materiales.index') }}">Catálogo</a>
        @if(auth()->user()->rol === 'admin')
            | <a href="{{ route('admin.index') }}">Panel admin</a>
        @endif
        | <span>{{ auth()->user()->email }}</span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit">Salir</button>
        </form>
    @else
        <a href="{{ route('login') }}">Entrar</a>
    @endauth
</nav>

<main>
    @if(session('ok'))
        <p class="ok">{{ session('ok') }}</p>
    @endif
    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    @yield('contenido')
</main>
</body>
</html>