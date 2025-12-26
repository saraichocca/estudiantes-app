@extends('layouts.app-simple')

@section('content')
<style>
    .page-header {
        margin-bottom: 2rem;
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: #000000;
        margin-bottom: 0.5rem;
    }

    .page-subtitle {
        color: #000000;
        font-size: 0.875rem;
    }

    .search-section {
        background: linear-gradient(to right, #FDDCDF, #E1B4BE);
        padding: 1.5rem;
        border-radius: 0.75rem;
        margin-bottom: 2rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .search-wrapper {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .search-input {
        flex: 1;
        min-width: 250px;
        padding: 0.75rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-family: inherit;
        transition: border-color 0.2s;
    }

    .search-input:focus {
        outline: none;
        border-color: #E1B4BE;
        box-shadow: 0 0 0 3px rgba(225, 180, 190, 0.1);
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        font-family: inherit;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
    }

    .btn-primary {
        background-color: #F9FCFD;
        color: #AA7C72;
        border: 2px solid #E1B4BE;
    }

    .btn-primary:hover {
        background-color: #E1B4BE;
        color: #AA7C72;
        box-shadow: 0 4px 12px rgba(225, 180, 190, 0.2);
    }

    .btn-danger {
        background-color: #ef4444;
        color: white;
    }

    .btn-danger:hover {
        background-color: #dc2626;
    }

    .btn-edit {
        background-color: #3b82f6;
        color: white;
        padding: 0.5rem 1rem;
        font-size: 0.75rem;
    }

    .btn-edit:hover {
        background-color: #2563eb;
    }

    .btn-small {
        padding: 0.5rem 1rem;
        font-size: 0.75rem;
    }

    .table-container {
        background: white;
        border-radius: 0.75rem;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background-color: #f3f4f6;
        border-bottom: 2px solid #e5e7eb;
    }

    th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        color: #1f2937;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }

    td {
        padding: 1rem;
        border-bottom: 1px solid #e5e7eb;
        font-size: 0.875rem;
    }

    tbody tr:hover {
        background-color: #f9fafb;
    }

    tbody tr:last-child td {
        border-bottom: none;
    }



    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #000000;
        background: linear-gradient(to right, #FDDCDF, #E1B4BE);
        border-radius: 0.75rem;
    }

    .empty-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .empty-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #000000;
        margin-bottom: 0.5rem;
    }

    .pagination {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
        margin-top: 2rem;
        padding: 0 1rem;
    }

    .pagination a, .pagination span {
        padding: 0.5rem 0.75rem;
        border: 1px solid #e5e7eb;
        border-radius: 0.375rem;
        text-decoration: none;
        color: #1f2937;
        font-size: 0.875rem;
        cursor: pointer;
    }

    .pagination a:hover {
        background-color: #0d9488;
        border-color: #0d9488;
        color: white;
    }

    .pagination span.active {
        background-color: #0d9488;
        border-color: #0d9488;
        color: white;
    }

    .actions {
        display: flex;
        gap: 0.5rem;
    }

    .action-form {
        display: inline;
    }
</style>

<div class="page-header">
    <h2 class="page-title">Registros de Estudiantes</h2>
    <p class="page-subtitle">Total: {{ $estudiantes->total() }} estudiantes registrados</p>
</div>

<div class="search-section">
    <form method="GET" action="{{ route('estudiantes.index') }}" class="search-wrapper">
        <input type="text" name="search" placeholder="Buscar por nombre..." 
               value="{{ request('search') }}" class="search-input">
        <button type="submit" class="btn btn-primary">🔍 Buscar</button>
        @if(request('search'))
            <a href="{{ route('estudiantes.index') }}" class="btn btn-primary" style="background-color: #6b7280;">Limpiar</a>
        @endif
    </form>
</div>

@if($estudiantes->count() > 0)
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Código</th>
                <th>Teléfono</th>
                <th>DNI</th>
                <th style="width: 150px;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($estudiantes as $estudiante)
            <tr>
                <td>#{{ $estudiante->idestudiante }}</td>
                <td><strong>{{ $estudiante->nombre }}</strong></td>
                <td>{{ $estudiante->codigoestudiante }}</td>
                <td>{{ $estudiante->telefono ?? 'N/A' }}</td>
                <td>{{ $estudiante->Dni ?? 'N/A' }}</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('estudiantes.edit', $estudiante->idestudiante) }}" class="btn btn-edit">✎ Editar</a>
                        <form class="action-form" method="POST" action="{{ route('estudiantes.destroy', $estudiante->idestudiante) }}" onsubmit="return confirm('¿Seguro que deseas eliminar?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-small" style="background-color: #ef4444; color: white;">🗑 Borrar</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="pagination">
    {{ $estudiantes->links() }}
</div>

@else
<div class="table-container">
    <div class="empty-state">
        <div class="empty-icon">📋</div>
        <p class="empty-title">No hay estudiantes registrados</p>
        <p style="margin-bottom: 1.5rem;">Comienza agregando un nuevo estudiante</p>
        <a href="{{ route('estudiantes.create') }}" class="btn btn-primary">+ Crear Primer Estudiante</a>
    </div>
</div>
@endif


@endsection
