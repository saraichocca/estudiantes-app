<!doctype html>
<html lang="es" class="antialiased scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ config('app.name', 'Estudiantes') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite('resources/css/app.css')
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans bg-warm-white text-peach-pink relative overflow-x-hidden">
    <!-- Pastel background accents -->
    <div class="pointer-events-none absolute inset-0 -z-10">
        <div class="absolute w-[26rem] h-[26rem] bg-soft-pink/70 blur-3xl -top-24 -left-10 rounded-full"></div>
        <div class="absolute w-[30rem] h-[30rem] bg-pastel-pink/60 blur-[140px] top-32 -right-16 rounded-full"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-warm-white/40 via-warm-white/80 to-warm-white"></div>
    </div>

    <div class="relative min-h-screen flex flex-col">
    <!-- Header Profesional -->
    <header class="bg-gradient-to-r from-soft-pink via-pastel-pink to-peach-pink shadow-xl sticky top-0 z-50 backdrop-blur-md border-b border-white/40">
        <div class="max-w-7xl mx-auto px-8 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="bg-warm-white rounded-2xl p-2 shadow-lg shadow-soft-pink/40">
                    <svg class="w-7 h-7 text-peach-pink" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm0-14c-3.31 0-6 2.69-6 6s2.69 6 6 6 6-2.69 6-6-2.69-6-6-6zm0 10c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-warm-white tracking-tight">Gestión Estudiantes</h1>
                    <p class="text-soft-pink text-xs font-medium">Sistema Administrativo</p>
                </div>
            </div>

            <nav class="flex items-center gap-3 bg-white/10 px-4 py-2 rounded-full backdrop-blur">
                <a href="{{ route('estudiantes.index') }}" class="text-warm-white/90 hover:text-white font-medium transition-colors text-sm px-3">Inicio</a>
                <a href="{{ route('estudiantes.create') }}" class="bg-warm-white text-peach-pink px-6 py-2 rounded-full font-semibold text-sm hover:bg-soft-pink shadow-lg shadow-soft-pink/50 transition-all transform hover:scale-105 active:scale-95">
                    + Nuevo
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-6xl w-full mx-auto px-6 py-10 flex-1">
        <div class="bg-warm-white/90 border border-light-gray rounded-3xl shadow-2xl shadow-soft-pink/30 backdrop-blur p-8">
        @if(session('success'))
            <div x-data="{open:true}" x-show="open" x-init="setTimeout(()=>open=false,3500)" class="mb-6 p-4 bg-soft-pink/70 border-l-4 border-peach-pink text-peach-pink rounded-lg shadow-sm font-medium flex items-center gap-3">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div x-data="{open:true}" x-show="open" x-init="setTimeout(()=>open=false,6000)" class="mb-6 p-4 bg-warm-white border border-peach-pink text-peach-pink rounded-lg shadow-sm font-medium flex items-center gap-3">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-soft-pink via-pastel-pink to-peach-pink text-warm-white text-sm py-8 mt-16 shadow-inner">
        <div class="max-w-7xl mx-auto px-8">
            <div class="flex items-center justify-between">
                <p>&copy; {{ date('Y') }} Gestión de Estudiantes • Sistema Profesional</p>
                <p class="text-warm-white/80">Versión 1.0 • Diseño Moderno</p>
            </div>
        </div>
    </footer>
    </div>
</body>
</html>
