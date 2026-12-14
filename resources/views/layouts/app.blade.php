<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'QosqoFarma') · QosqoFarma</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <style>
        .aviso-ok    { border-left: 6px solid #2f7d52; }
        .aviso-error { border-left: 6px solid #b3261e; }
        .acciones    { display: flex; gap: 1rem; align-items: center; }
        .acciones form { margin: 0; }
        .estado-activo   { background: #e6f2ea; color: #2f7d52; padding: 0.15rem 0.45rem; border-radius: 4px; }
        .estado-inactivo { background: #f6e3e3; color: #b3261e; padding: 0.15rem 0.45rem; border-radius: 4px; }
        .top-bar {
            width: 100%;
            padding: 0.25rem 1rem;
            border-bottom: 1px solid #e5ecf2;
            background: #ffffff;
            margin-bottom: 1.5rem;
        }
        .top-bar nav {
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .top-bar nav > ul:first-child li:first-child { padding-left: 0; }
        .top-bar nav > ul:last-child li:last-child   { padding-right: 0; }
        .top-bar nav ul li a {
            font-size: 0.92rem;
            padding: 0.4rem 0.45rem;
        }
        .user-badge {
            text-align: right;
            line-height: 1.2;
            max-width: 190px;
        }
        nav form   { margin: 0; }
        nav button { margin: 0; padding: .35rem .8rem; font-size: 0.88rem; }
        nav a.activa {
            font-weight: 700;
            border-bottom: 3px solid var(--pico-primary, #0172ad);
            border-radius: 0;
            padding-bottom: 0.35rem;
        }
        .brand-link { text-decoration: none; display: inline-flex; align-items: center; padding: 0 !important; }
        .qf-logo { display: inline-flex; align-items: center; gap: 0.55rem; line-height: 1.15; }
        .qf-logo svg { flex-shrink: 0; box-shadow: 0 2px 6px rgba(1, 114, 173, 0.22); border-radius: 12px; }
        .qf-logo__text { display: flex; flex-direction: column; }
        .qf-logo__name { font-size: 1.1rem; font-weight: 600; letter-spacing: -0.02em; color: #0f2942; }
        .qf-logo__name strong { color: #0172ad; font-weight: 800; }
        .qf-logo--lg .qf-logo__name { font-size: 1.55rem; }
        .qf-logo__sub { font-size: 0.78rem; opacity: 0.85; margin-top: 0.15rem; }
        .qf-logo--light .qf-logo__name,
        .qf-logo--light .qf-logo__name strong,
        .qf-logo--light .qf-logo__sub { color: #ffffff; }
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
    @auth
        <header class="top-bar">
            <nav>
                <ul>
                    <li>
                        <a href="{{ route('inicio') }}" class="brand-link" aria-label="QosqoFarma Inicio">
                            <x-logo size="sm" />
                        </a>
                    </li>
                </ul>

                <ul>
                    <li><a href="{{ route('inicio') }}" class="{{ request()->routeIs('inicio') ? 'activa' : '' }}">Inicio</a></li>
                    <li><a href="{{ route('medicamentos.index') }}" class="{{ request()->routeIs('medicamentos.*') ? 'activa' : '' }}">Medicamentos</a></li>
                    @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
                        <li><a href="{{ route('establecimientos.index') }}" class="{{ request()->routeIs('establecimientos.*') ? 'activa' : '' }}">Establecimientos</a></li>
                        <li><a href="{{ route('usuarios.index') }}" class="{{ request()->routeIs('usuarios.*') ? 'activa' : '' }}">Usuarios</a></li>
                    @endif
                    <li><a href="{{ route('inventarios.index') }}" class="{{ request()->routeIs('inventarios.*') ? 'activa' : '' }}">Inventarios</a></li>
                    <li><a href="{{ route('semaforo.index') }}" class="{{ request()->routeIs('semaforo.*') ? 'activa' : '' }}">Semáforo</a></li>
                    <li><a href="{{ route('kardex.index') }}" class="{{ request()->routeIs('kardex.*') ? 'activa' : '' }}">Movimientos</a></li>
                    <li><a href="{{ route('dispensaciones.index') }}" class="{{ request()->routeIs('dispensaciones.*') ? 'activa' : '' }}">Dispensación</a></li>
                </ul>

                <ul>
                    <li class="user-badge"><small>{{ auth()->user()->name }} · {{ auth()->user()->nombreRol() }}</small></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="secondary outline">Salir</button>
                        </form>
                    </li>
                </ul>
            </nav>
        </header>
    @endauth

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