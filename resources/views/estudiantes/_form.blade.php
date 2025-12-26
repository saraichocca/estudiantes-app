<div class="space-y-6">
    @if($errors->any())
        <div class="p-4 bg-soft-pink/60 border-l-4 border-peach-pink rounded-2xl">
            <h3 class="font-bold text-peach-pink mb-2">Errores encontrados:</h3>
            <ul class="list-disc list-inside text-peach-pink/80 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- ID Estudiante (Solo lectura si está editando) -->
        @if(isset($estudiante))
            <div>
                <label class="block text-sm font-bold text-peach-pink mb-2">ID Estudiante</label>
                <input type="text" value="{{ $estudiante->idestudiante }}" disabled class="w-full px-4 py-3 border-2 border-light-gray rounded-2xl bg-light-gray/30 cursor-not-allowed text-peach-pink">
            </div>
        @endif

        <!-- Nombre -->
        <div>
            <label class="block text-sm font-bold text-peach-pink mb-2">Nombre Completo *</label>
            <input type="text" name="nombre" value="{{ old('nombre', $estudiante->nombre ?? '') }}" required placeholder="Ej. Juan Carlos López" class="w-full px-4 py-3 border-2 border-light-gray rounded-2xl focus:outline-none focus:ring-4 focus:ring-pastel-pink/60 focus:border-transparent transition-all bg-warm-white text-peach-pink placeholder:text-pastel-pink/70">
        </div>

        <!-- Código -->
        <div>
            <label class="block text-sm font-bold text-peach-pink mb-2">Código de Estudiante *</label>
            <input type="text" name="codigoestudiante" value="{{ old('codigoestudiante', $estudiante->codigoestudiante ?? '') }}" required placeholder="Ej. EST-2024-001" class="w-full px-4 py-3 border-2 border-light-gray rounded-2xl focus:outline-none focus:ring-4 focus:ring-pastel-pink/60 focus:border-transparent transition-all bg-warm-white text-peach-pink placeholder:text-pastel-pink/70">
        </div>

        <!-- Teléfono -->
        <div>
            <label class="block text-sm font-bold text-peach-pink mb-2">Teléfono</label>
            <input type="text" name="telefono" value="{{ old('telefono', $estudiante->telefono ?? '') }}" placeholder="Ej. +51 987654321" class="w-full px-4 py-3 border-2 border-light-gray rounded-2xl focus:outline-none focus:ring-4 focus:ring-pastel-pink/60 focus:border-transparent transition-all bg-warm-white text-peach-pink placeholder:text-pastel-pink/70">
        </div>

        <!-- DNI -->
        <div>
            <label class="block text-sm font-bold text-peach-pink mb-2">DNI</label>
            <input type="text" name="Dni" value="{{ old('Dni', $estudiante->Dni ?? '') }}" placeholder="Ej. 12345678" class="w-full px-4 py-3 border-2 border-light-gray rounded-2xl focus:outline-none focus:ring-4 focus:ring-pastel-pink/60 focus:border-transparent transition-all bg-warm-white text-peach-pink placeholder:text-pastel-pink/70">
        </div>
    </div>
</div>
