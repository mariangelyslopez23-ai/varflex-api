@extends('layouts.app')

@section('title', 'Catálogo - Marcas')
@section('header', 'Catálogo de Marcas')

@section('content')
    <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-md p-8">
        <div class="mb-6 flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800">Marcas Registradas</h2>
            <a href="{{ route('catalogo.marcas.create') }}" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-4 py-2 rounded-lg font-semibold transition shadow flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Nueva Marca
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 shadow-sm">{{ session('success') }}</div>
        @endif

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b text-gray-600 text-sm">
                    <th class="py-3 px-4">Nombre</th>
                    <th class="py-3 px-4 text-center">Estado</th>
                    <th class="py-3 px-4 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($marcas as $marca)
                    <tr>
                        <td class="py-3 px-4 font-bold text-gray-800">{{ $marca->nombre }}</td>
                        <td class="py-3 px-4 text-center">
                            @if($marca->activo)
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-bold">Activo</span>
                            @else
                                <span class="bg-red-100 text-red-600 px-2 py-1 rounded-full text-xs font-bold">Inactivo</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center space-x-2">
                            <a href="{{ route('catalogo.marcas.edit', $marca) }}" class="bg-blue-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">Editar</a>
                            <form action="{{ route('catalogo.marcas.toggleStatus', $marca) }}" method="POST" class="inline">
                                @csrf @method('PATCH')
                                <button class="{{ $marca->activo ? 'bg-red-500' : 'bg-green-500' }} text-white text-xs font-semibold px-3 py-1.5 rounded-lg">
                                    {{ $marca->activo ? 'Inhabilitar' : 'Habilitar' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="py-6 text-center text-gray-500">No hay marcas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $marcas->links() }}</div>
    </div>
@endsection