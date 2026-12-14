@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <style>
        body {
            background: radial-gradient(circle at top right, #e6f2f8 0%, #f4f7fa 45%, #edf3f1 100%);
        }
        .login-wrap {
            min-height: calc(100vh - 3rem);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 0;
        }
        .login-card {
            width: 100%;
            max-width: 920px;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(15, 41, 66, 0.12);
            border: 1px solid rgba(1, 114, 173, 0.1);
        }
        .login-aside {
            background: linear-gradient(150deg, #0b466b 0%, #0172ad 55%, #17735d 100%);
            color: #ffffff;
            padding: 2.75rem 2.4rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 2rem;
        }
        .login-aside h2 {
            color: #ffffff;
            font-size: 1.45rem;
            line-height: 1.3;
            margin: 1.5rem 0 0.75rem;
        }
        .login-aside p {
            color: rgba(255, 255, 255, 0.86);
            font-size: 0.94rem;
            margin-bottom: 0;
        }
        .login-features {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        .login-features li {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.88rem;
            color: rgba(255, 255, 255, 0.94);
            background: rgba(255, 255, 255, 0.1);
            padding: 0.55rem 0.8rem;
            border-radius: 10px;
        }
        .login-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.22);
            font-weight: 700;
            font-size: 0.78rem;
            flex-shrink: 0;
        }
        .login-form-box {
            padding: 2.75rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-form-box h1 {
            font-size: 1.65rem;
            margin-bottom: 0.3rem;
            color: #0f2942;
        }
        .login-subtitle {
            color: #5b6b7c;
            font-size: 0.93rem;
            margin-bottom: 1.5rem;
        }
        .login-alert {
            background: #fdf2f2;
            border-left: 4px solid #b3261e;
            color: #7a1c16;
            padding: 0.75rem 0.95rem;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-bottom: 1.25rem;
        }
        .login-form-box label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #24374b;
        }
        .login-remember {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 400 !important;
            margin: 0.25rem 0 1.35rem;
            cursor: pointer;
        }
        .login-remember input {
            margin: 0;
        }
        .login-submit {
            width: 100%;
            font-weight: 600;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            box-shadow: 0 6px 16px rgba(1, 114, 173, 0.25);
        }
        .login-foot {
            text-align: center;
            margin-top: 1.25rem;
            color: #7a8a9b;
            font-size: 0.8rem;
        }
        @media (max-width: 768px) {
            .login-card {
                grid-template-columns: 1fr;
                max-width: 460px;
            }
            .login-aside {
                padding: 1.75rem 1.5rem;
            }
            .login-features {
                display: none;
            }
            .login-form-box {
                padding: 2rem 1.5rem;
            }
        }
    </style>

    <div class="login-wrap">
        <div class="login-card">
            <aside class="login-aside">
                <div>
                    <x-logo size="lg" theme="light" :subtitle="true" />
                    <h2>Control farmacéutico seguro y trazable</h2>
                    <p>Administra lotes, alertas sanitarias y dispensación por establecimiento en tiempo real.</p>
                </div>

                <ul class="login-features">
                    <li><span class="login-badge">✓</span> Descuento automático por vencimiento (FEFO)</li>
                    <li><span class="login-badge">✓</span> Semáforo preventivo y alertas de stock crítico</li>
                    <li><span class="login-badge">✓</span> Auditoría completa de movimientos por IPRESS</li>
                </ul>
            </aside>

            <section class="login-form-box">
                <h1>Iniciar sesión</h1>
                <p class="login-subtitle">Ingresa tus credenciales institucionales para continuar.</p>

                @if ($errors->any())
                    <div class="login-alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf

                    <label>Correo electrónico
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="usuario@qosqofarma.pe"
                               autocomplete="email"
                               required
                               autofocus>
                    </label>

                    <label>Contraseña
                        <input type="password"
                               name="password"
                               placeholder="••••••••"
                               autocomplete="current-password"
                               required>
                    </label>

                    <label class="login-remember">
                        <input type="checkbox" name="remember" @checked(old('remember'))>
                        Mantener la sesión iniciada
                    </label>

                    <button type="submit" class="login-submit">Ingresar al sistema</button>
                </form>

                <div class="login-foot">
                    Red de Establecimientos de Salud · Cusco
                </div>
            </section>
        </div>
    </div>
@endsection