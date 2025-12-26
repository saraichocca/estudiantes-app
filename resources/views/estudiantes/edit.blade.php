@extends('layouts.app')

@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-500 px-8 py-8">
                <h2 class="text-3xl font-bold text-white mb-2">Editar Estudiante</h2>
                <p class="text-blue-100 text-sm">Actualiza la información del estudiante</p>
            </div>

            <!-- Formulario -->
            <form action="{{ route('estudiantes.update', $estudiante) }}" method="POST" class="p-8 space-y-6">
                @csrf
                @method('PUT')

                @include('estudiantes._form')

                <!-- Botones -->
                <div class="flex gap-4 pt-6 border-t border-gray-200">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition-all transform hover:scale-105 active:scale-95 shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Actualizar Estudiante
                    </button>
                    <a href="{{ route('estudiantes.index') }}" class="flex-1 border-2 border-gray-300 text-gray-700 font-bold py-3 px-6 rounded-lg hover:bg-gray-50 transition-colors text-center">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
