@extends('layouts.app')

@section('content')
    <!-- Encabezado con búsqueda -->
    <div class="mb-10 space-y-6">
        <div class="bg-gradient-to-r from-soft-pink via-pastel-pink to-peach-pink rounded-3xl px-8 py-8 flex flex-col md:flex-row md:items-center md:justify-between shadow-2xl shadow-soft-pink/30">
            <div class="text-warm-white">
                <p class="uppercase tracking-[0.4em] text-xs font-semibold text-warm-white/70">Panel académico</p>
                <h1 class="text-4xl font-bold mt-2">Listado de Estudiantes</h1>
                <p class="text-base mt-2 text-warm-white/80">Administra, busca y crea estudiantes dentro de una atmósfera suave y moderna.</p>
            </div>
            <div class="flex flex-col gap-3 mt-6 md:mt-0">
                <a href="{{ route('estudiantes.create') }}" class="inline-flex items-center justify-center gap-2 bg-warm-white text-peach-pink px-6 py-3 rounded-2xl font-semibold shadow-lg shadow-peach-pink/40 hover:bg-soft-pink hover:text-peach-pink/90 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nuevo Estudiante
                </a>
                <div class="bg-warm-white/15 rounded-2xl px-6 py-3 text-warm-white/90">
                    <p class="text-xs uppercase tracking-wide">Total registrados</p>
                    <p class="text-2xl font-bold">{{ $estudiantes->total() }}</p>
                </div>
            </div>
        </div>

        <!-- Barra de búsqueda y controles -->
        <div class="bg-warm-white/90 border border-light-gray/70 rounded-2xl shadow-xl shadow-soft-pink/30 px-6 py-5">
            <form method="GET" action="{{ route('estudiantes.index') }}" class="flex flex-col lg:flex-row gap-4">
                <div class="flex-1 relative">
                    <input name="search" value="{{ request('search') }}" placeholder="Buscar por nombre..." type="text" class="w-full px-5 py-3 pl-12 border border-light-gray rounded-2xl focus:outline-none focus:ring-4 focus:ring-pastel-pink/60 focus:border-transparent transition-all bg-warm-white text-peach-pink placeholder:text-pastel-pink/70 shadow-inner">
                    <svg class="absolute left-4 top-3.5 w-5 h-5 text-pastel-pink" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="bg-peach-pink text-warm-white px-6 py-3 rounded-2xl font-semibold shadow-lg shadow-peach-pink/40 hover:bg-soft-pink hover:text-peach-pink transition-all">Buscar</button>
                    <a href="{{ route('estudiantes.index') }}" class="px-6 py-3 rounded-2xl border border-light-gray text-peach-pink font-semibold hover:border-peach-pink/70">Limpiar</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla principal -->
    <div x-data="bulkSelection()" class="bg-warm-white/95 rounded-3xl shadow-2xl shadow-soft-pink/30 overflow-hidden border border-light-gray/60">
        <!-- Barra superior con controles -->
        <div class="bg-soft-pink/60 border-b border-light-gray px-8 py-5 flex items-center justify-between backdrop-blur">
            <div class="flex items-center gap-4">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input x-data x-ref="master" x-on:click="$dispatch('toggle-all')" type="checkbox" class="w-5 h-5 text-pastel-pink rounded border-light-gray focus:ring-2 focus:ring-pastel-pink cursor-pointer" />
                    <span class="text-sm font-semibold text-peach-pink">Seleccionar todo</span>
                </label>

                @if(true)
                <form id="bulk-delete-form" action="{{ route('estudiantes.bulk-destroy') }}" method="POST">
                    @csrf
                    <input type="hidden" name="selected" x-bind:value="selected.join(',')">
                    <button type="submit" class="inline-flex items-center gap-2 bg-peach-pink text-warm-white hover:bg-pastel-pink hover:text-peach-pink px-4 py-2 rounded-xl font-semibold text-sm transition-all disabled:opacity-40 disabled:cursor-not-allowed" :disabled="selected.length==0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Eliminar
                    </button>
                </form>
                @endif
            </div>
            <p class="text-sm text-peach-pink font-semibold">Total: <span class="text-pastel-pink">{{ $estudiantes->total() }}</span></p>
        </div>

        <!-- Tabla -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-soft-pink/40 border-b border-light-gray">
                        <th class="px-8 py-4 text-left">
                            <input type="checkbox" class="w-5 h-5 text-pastel-pink rounded border-light-gray focus:ring-2 focus:ring-pastel-pink" />
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-peach-pink uppercase tracking-wider">ID Estudiante</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-peach-pink uppercase tracking-wider">Nombre</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-peach-pink uppercase tracking-wider">Código</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-peach-pink uppercase tracking-wider">Teléfono</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-peach-pink uppercase tracking-wider">DNI</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-peach-pink uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-gray/70">
                    @forelse($estudiantes as $est)
                        <tr class="hover:bg-soft-pink/30 transition-colors">
                            <td class="px-8 py-4">
                                <input x-model="selectedItems['{{ $est->idestudiante }}']" @change="$dispatch('change-selection')" type="checkbox" value="{{ $est->idestudiante }}" class="w-5 h-5 text-pastel-pink rounded border-light-gray focus:ring-2 focus:ring-pastel-pink cursor-pointer" />
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-peach-pink">#{{ $est->idestudiante }}</td>
                            <td class="px-6 py-4 text-sm font-semibold text-peach-pink">{{ $est->nombre }}</td>
                            <td class="px-6 py-4 text-sm text-peach-pink/80 font-mono">{{ $est->codigoestudiante }}</td>
                            <td class="px-6 py-4 text-sm text-peach-pink/80">{{ $est->telefono ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-peach-pink/80">{{ $est->Dni ?? '-' }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('estudiantes.edit', $est) }}" class="bg-peach-pink hover:bg-pastel-pink hover:text-peach-pink text-warm-white p-2 rounded-xl transition-colors transform hover:scale-110 active:scale-95" title="Editar">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('estudiantes.destroy', $est) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este estudiante?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-soft-pink hover:bg-pastel-pink text-peach-pink p-2 rounded-xl border border-peach-pink transition-colors transform hover:scale-110 active:scale-95" title="Eliminar">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                    <a href="{{ route('estudiantes.edit', $est) }}" class="bg-warm-white text-peach-pink border border-light-gray hover:border-peach-pink p-2 rounded-xl transition-colors transform hover:scale-110 active:scale-95" title="Ver detalles">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-8 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-16 h-16 text-pastel-pink mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                    <p class="text-peach-pink font-semibold text-lg">No hay estudiantes registrados</p>
                                    <p class="text-pastel-pink text-sm mt-2">Comienza creando uno nuevo</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        @if($estudiantes->hasPages())
        <div class="px-8 py-4 bg-soft-pink/40 border-t border-light-gray flex items-center justify-between">
            <div class="text-sm text-peach-pink/80">
                Mostrando <span class="font-semibold text-peach-pink">{{ $estudiantes->firstItem() ?? 0 }}</span> a <span class="font-semibold text-peach-pink">{{ $estudiantes->lastItem() ?? 0 }}</span> de <span class="font-semibold text-peach-pink">{{ $estudiantes->total() }}</span> resultados
            </div>
            <div>
                {{ $estudiantes->links('pagination::tailwind') }}
            </div>
        </div>
        @endif
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('bulkSelection', () => ({
                selected: [],
                selectedItems: {},
                init() {
                    this.selected = [];
                    this.selectedItems = {};
                    this.$root.addEventListener('change-selection', () => {
                        this.selected = Object.keys(this.selectedItems).filter(k => this.selectedItems[k]);
                        const inputs = document.querySelectorAll('input[name="selected"]');
                        inputs.forEach(i => i.value = this.selected.join(','));
                    });

                    this.$root.addEventListener('toggle-all', () => {
                        const checkboxes = this.$root.querySelectorAll('tbody input[type=checkbox]');
                        const anyUnchecked = Array.from(checkboxes).some(cb => !cb.checked);
                        checkboxes.forEach(cb => { cb.checked = anyUnchecked; cb.dispatchEvent(new Event('change')); });
                    });
                }
            }))
        })
    </script>
@endsection
