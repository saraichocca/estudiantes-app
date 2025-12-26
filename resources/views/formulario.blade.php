<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex items-start py-12 bg-background text-foreground">
    <div class="w-full max-w-lg mx-auto px-6">
        <div class="card">
        @if(session('mensaje'))
            <div class="mb-4 p-2 bg-soft-pink text-peach-pink rounded">{{ session('mensaje') }}</div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-2 bg-red-100 text-red-800 rounded">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/guardar" method="POST">
            @csrf
            <h2 class="text-2xl font-semibold mb-6">Nuevo Estudiante</h2>

            <label class="block text-sm font-medium mb-1">Nombre</label>
            <input type="text" name="nombre" placeholder="Nombre" required value="{{ old('nombre') }}" class="form-input mb-4">

            <label class="block text-sm font-medium mb-1">Dirección</label>
            <input type="text" name="direccion" placeholder="Dirección" required value="{{ old('direccion') }}" class="form-input mb-4">

            <label class="block text-sm font-medium mb-1">Ciudad</label>
            <input type="text" name="ciudad" placeholder="Ciudad" required value="{{ old('ciudad') }}" class="form-input mb-6">

            <button type="submit" class="btn-primary w-full">Guardar</button>
        </form>
        </div>
    </div>
    </div>
</body>
</html>
