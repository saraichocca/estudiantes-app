@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-warm-white/95 rounded-3xl shadow-2xl shadow-soft-pink/40 overflow-hidden border border-light-gray">
            <!-- Header -->
            <div class="bg-gradient-to-r from-soft-pink via-pastel-pink to-peach-pink px-8 py-8">
                <p class="text-sm uppercase tracking-[0.3em] text-warm-white/80">Nuevo registro</p>
                <h2 class="text-3xl font-bold text-warm-white mt-2 mb-2">Crear Nuevo Estudiante</h2>
                <p class="text-warm-white/80 text-sm">Completa el formulario para registrar un nuevo estudiante en el sistema</p>
            </div>

            <!-- Formulario -->
            <form action="{{ route('estudiantes.store') }}" method="POST" class="p-8 space-y-6">
                @csrf
                @include('estudiantes._form')

                <!-- Botones -->
                <div class="flex gap-4 pt-6 border-t border-light-gray/70">
                    <button type="submit" class="flex-1 bg-peach-pink hover:bg-pastel-pink hover:text-peach-pink text-warm-white font-semibold py-3 px-6 rounded-2xl transition-all transform hover:scale-105 active:scale-95 shadow-lg shadow-peach-pink/40 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Guardar Estudiante
                    </button>
                    <a href="{{ route('estudiantes.index') }}" class="flex-1 border-2 border-light-gray text-peach-pink font-semibold py-3 px-6 rounded-2xl hover:bg-soft-pink/40 transition-colors text-center">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
