<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ config('app.name', 'Estudiantes') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite('resources/css/app.css')
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F9FCFD;
            color: #AA7C72;
        }

        header {
            background: linear-gradient(to right, #FDDCDF, #E1B4BE);
            color: #000000;
            padding: 1rem 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        header .container {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header .brand {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        header .brand-icon {
            width: 40px;
            height: 40px;
            background: #F9FCFD;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #AA7C72;
            font-weight: bold;
            font-size: 1.25rem;
        }

        header h1 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        header .nav {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        header a {
            color: #AA7C72;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: opacity 0.2s;
        }

        header a:hover {
            opacity: 0.9;
        }

        header .btn-nuevo {
            background: #F9FCFD;
            color: #AA7C72;
            padding: 0.625rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }

        header .btn-nuevo:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        main {
            max-width: 1280px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
        }

        .alert.success {
            background-color: #FDDCDF;
            border-left: 4px solid #E1B4BE;
            color: #AA7C72;
        }

        .alert.error {
            background-color: #fee2e2;
            border-left: 4px solid #ef4444;
            color: #dc2626;
        }

        footer {
            background: linear-gradient(to right, #FDDCDF, #E1B4BE);
            color: #000000;
            text-align: center;
            padding: 2rem;
            margin-top: 4rem;
            font-size: 0.875rem;
        }

        footer p {
            margin: 0.5rem 0;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="brand">
                <div class="brand-icon">📚</div>
                <div>
                    <h1>Sistema de Estudiantes</h1>
                    <p style="font-size: 0.75rem; margin-top: 0.25rem; opacity: 0.9;">Gestión Académica</p>
                </div>
            </div>

            <nav class="nav">
                <a href="{{ route('estudiantes.index') }}">Lista de Estudiantes</a>
                <a href="{{ route('estudiantes.create') }}" class="btn-nuevo">Nuevo Estudiante</a>
            </nav>
        </div>
    </header>

    <main>
        @if(session('success'))
            <div class="alert success" x-data="{show:true}" x-show="show" x-init="setTimeout(() => show=false, 3500)">
                <span>✓</span>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert error" x-data="{show:true}" x-show="show" x-init="setTimeout(() => show=false, 6000)">
                <span>✕</span>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} Gestión de Estudiantes • Sistema Profesional</p>
        <p>Versión 1.0 • Diseño Moderno</p>
    </footer>
</body>
</html>
