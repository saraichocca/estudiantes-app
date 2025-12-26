@extends('layouts.app-simple')

@section('content')
<style>
    .form-container {
        max-width: 600px;
        margin: 2rem auto;
        background: white;
        border-radius: 0.75rem;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .form-header {
        background: linear-gradient(to right, #FDDCDF, #E1B4BE);
        color: #AA7C72;
        padding: 2rem;
    }

    .form-header h1 {
        font-size: 1.875rem;
        font-weight: 700;
        margin: 0 0 0.5rem 0;
    }

    .form-header p {
        margin: 0;
        opacity: 0.95;
        font-size: 0.875rem;
    }

    .form-body {
        padding: 2rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    label {
        display: block;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }

    input, textarea, select {
        width: 100%;
        padding: 0.75rem;
        border: 2px solid #e5e7eb;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-family: inherit;
        transition: border-color 0.2s;
        box-sizing: border-box;
    }

    input:focus, textarea:focus, select:focus {
        outline: none;
        border-color: #E1B4BE;
        box-shadow: 0 0 0 3px rgba(225, 180, 190, 0.1);
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    .error-message {
        color: #dc2626;
        font-size: 0.75rem;
        margin-top: 0.25rem;
        display: block;
    }

    .form-group.has-error input,
    .form-group.has-error textarea,
    .form-group.has-error select {
        border-color: #dc2626;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid #e5e7eb;
    }

    .btn {
        flex: 1;
        padding: 0.875rem 1.5rem;
        border: none;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        font-family: inherit;
        text-align: center;
        text-decoration: none;
    }

    .btn-submit {
        background-color: #E1B4BE;
        color: #AA7C72;
    }

    .btn-submit:hover {
        background-color: #AA7C72;
        box-shadow: 0 4px 12px rgba(225, 180, 190, 0.2);
    }

    .btn-cancel {
        background-color: #e5e7eb;
        color: #1f2937;
    }

    .btn-cancel:hover {
        background-color: #d1d5db;
    }

    .btn-cancel {
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .required {
        color: #ef4444;
    }
</style>

<div class="form-container">
    <div class="form-header">
        @if(Route::currentRouteName() === 'estudiantes.create')
            <h1>Nuevo Estudiante</h1>
            <p>Completa el formulario para registrar un nuevo estudiante</p>
        @else
            <h1>Editar Estudiante</h1>
            <p>Actualiza la información del estudiante</p>
        @endif
    </div>

    <div class="form-body">
        @if(Route::currentRouteName() === 'estudiantes.create')
            <form method="POST" action="{{ route('estudiantes.store') }}">
        @else
            <form method="POST" action="{{ route('estudiantes.update', $estudiante->idestudiante) }}">
                @method('PUT')
        @endif
            @csrf

            <div class="form-group @error('nombre') has-error @enderror">
                <label for="nombre">
                    Nombre <span class="required">*</span>
                </label>
                <input type="text" id="nombre" name="nombre" 
                       value="{{ old('nombre', $estudiante->nombre ?? '') }}"
                       placeholder="Ej: Juan Carlos López" required>
                @error('nombre')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group @error('codigoestudiante') has-error @enderror">
                <label for="codigoestudiante">
                    Código Estudiante <span class="required">*</span>
                </label>
                <input type="text" id="codigoestudiante" name="codigoestudiante"
                       value="{{ old('codigoestudiante', $estudiante->codigoestudiante ?? '') }}"
                       placeholder="Ej: EST-2025-001" required>
                @error('codigoestudiante')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group @error('telefono') has-error @enderror">
                <label for="telefono">
                    Teléfono
                </label>
                <input type="tel" id="telefono" name="telefono" 
                       value="{{ old('telefono', $estudiante->telefono ?? '') }}"
                       placeholder="Ej: +34 600 123 456">
                @error('telefono')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group @error('Dni') has-error @enderror">
                <label for="Dni">
                    DNI
                </label>
                <input type="text" id="Dni" name="Dni" 
                       value="{{ old('Dni', $estudiante->Dni ?? '') }}"
                       placeholder="Ej: 12345678A">
                @error('Dni')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-submit">
                    @if(Route::currentRouteName() === 'estudiantes.create')
                        ✓ Crear Estudiante
                    @else
                        ✓ Guardar Cambios
                    @endif
                </button>
                <a href="{{ route('estudiantes.index') }}" class="btn btn-cancel">✕ Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
