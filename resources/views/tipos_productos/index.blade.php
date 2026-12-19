@extends('layouts.app')

@section('title', 'Tipos de Producto')
@section('header', 'Tipos de Producto Terminado')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-800">Catálogo de Productos</h2>
        <a href="{{ route('tipos_productos.create') }}" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-4 py-2 rounded-lg font-semibold transition shadow flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Nuevo Producto
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm">
                    <th class="py-4 px-6 font-semibold">Nombre del Producto</th>
                    <th class="py-4 px-6 font-semibold">Descripción</th>
                    <th class="py-4 px-6 font-semibold text-center">Estado</th>
                    <th class="py-4 px-6 font-semibold text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($tipos as $tipo)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-4 px-6 font-bold text-gray-800">{{ $tipo->nombre }}</td>
                        <td class="py-4 px-6 text-gray-500">{{ $tipo->descripcion ?? 'Sin descripción' }}</td>
                        <td class="py-4 px-6 text-center">
                            @if($tipo->activo)
                                <span class="inline-flex items-center gap-1 text-green-600 text-sm font-semibold bg-green-50 px-3 py-1 rounded-full border border-green-200">
                                    <span class="w-2 h-2 rounded-full bg-green-500"></span> Activo
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-red-500 text-sm font-semibold bg-red-50 px-3 py-1 rounded-full border border-red-200">
                                    <span class="w-2 h-2 rounded-full bg-red-500"></span> Inactivo
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('tipos_productos.edit', $tipo) }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">Editar</a>
                                <form action="{{ route('tipos_productos.toggleStatus', $tipo) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="{{ $tipo->activo ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                        {{ $tipo->activo ? 'Inhabilitar' : 'Habilitar' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-gray-500">No hay productos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $tipos->links() }}</div>
@endsection