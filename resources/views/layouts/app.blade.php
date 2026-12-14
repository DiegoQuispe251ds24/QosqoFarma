<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'QosqoFarma') · QosqoFarma</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <style>
        .aviso-ok    { border-left: 6px solid #2f7d52; }
        .aviso-error { border-left: 6px solid #b3261e; }
        .acciones    { display: flex; gap: 1rem; align-items: center; }
        .acciones form { margin: 0; }
        .estado-activo   { background: #e6f2ea; color: #2f7d52; padding: 0.15rem 0.45rem; border-radius: 4px; }
        .estado-inactivo { background: #f6e3e3; color: #b3261e; padding: 0.15rem 0.45rem; border-radius: 4px; }
        nav form   { margin: 0; }
        nav button { margin: 0; padding: .35rem .9rem; }
        .est-disponible { background: #e6f2ea; color: #1f6b45; padding: 0.15rem 0.45rem; border-radius: 4px; }
        .est-por_vencer { background: #fbf4e6; color: #8a5a00; padding: 0.15rem 0.45rem; border-radius: 4px; }
        .est-cuarentena { background: #e8f0f8; color: #2d5b8a; padding: 0.15rem 0.45rem; border-radius: 4px; }
        .est-agotado    { background: #ececec; color: #4a4a4a; padding: 0.15rem 0.45rem; border-radius: 4px; }
        .est-vencido    { background: #f6e3e3; color: #b3261e; padding: 0.15rem 0.45rem; border-radius: 4px; }
        .est-retirado   { background: #f6e3e3; color: #7a1c16; padding: 0.15rem 0.45rem; border-radius: 4px; }
        .sem-rojo    { border-left: 5px solid #b3261e; }
        .sem-ambar   { border-left: 5px solid #d97706; }
        .sem-verde   { border-left: 5px solid #1f6b45; }
        .sem-critico { border-left: 5px solid #2d5b8a; }
    </style>
</head>
<body>
    <header class="container">
        <nav>
            <ul>
                <li><strong><a href="{{ route('inicio') }}">QosqoFarma</a></strong></li>
            </ul>

            @auth
                <ul>
                    <li><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li><a href="{{ route('medicamentos.index') }}">Medicamentos</a></li>
                    @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
                        <li><a href="{{ route('establecimientos.index') }}">Establecimientos</a></li>
                        <li><a href="{{ route('usuarios.index') }}">Usuarios</a></li>
                    @endif
                    <li><a href="{{ route('inventarios.index') }}">Inventarios</a></li>
                    <li><a href="{{ route('semaforo.index') }}">Semáforo</a></li>
                    <li><a href="{{ route('kardex.index') }}">Movimientos</a></li>
                    <li><a href="{{ route('dispensaciones.index') }}">Dispensación</a></li>
                </ul>
                <ul>
                    <li><small>{{ auth()->user()->name }} · {{ auth()->user()->nombreRol() }}</small></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="secondary outline">Salir</button>
                        </form>
                    </li>
                    
                </ul>
            @endauth
        </nav>
    </header>

    <main class="container">
        @if (session('ok'))
            <article class="aviso-ok">{{ session('ok') }}</article>
        @endif
        @if (session('error'))
            <article class="aviso-error">{{ session('error') }}</article>
        @endif

        @yield('contenido')
    </main>
</body>
</html>