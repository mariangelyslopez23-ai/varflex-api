@extends('layouts.app')

@section('title', 'Gestión de Máquinas')
@section('header', 'Gestión de Extrusoras')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-800">Lista de Máquinas</h2>
        <a href="{{ route('maquinas.create') }}" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-4 py-2 rounded-lg font-semibold transition shadow flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Nueva Máquina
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
                    <th class="py-4 px-6 font-semibold">Código / Nombre</th>
                    <th class="py-4 px-6 font-semibold">Marca / Modelo</th>
                    <th class="py-4 px-6 font-semibold">Capacidad</th>
                    <th class="py-4 px-6 font-semibold text-center">Estado</th>
                    <th class="py-4 px-6 font-semibold text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($maquinas as $maquina)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-4 px-6">
                            <div class="font-bold text-varflex-blue">{{ $maquina->codigo }}</div>
                            <div class="text-sm text-gray-800">{{ $maquina->nombre }}</div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="text-sm text-gray-800">{{ $maquina->marca ?? 'N/A' }}</div>
                            <div class="text-xs text-gray-500">{{ $maquina->modelo ?? 'N/A' }}</div>
                        </td>
                        <td class="py-4 px-6 text-gray-600">
                            {{ number_format($maquina->capacidad_kg_h, 2) }} Kg/h
                        </td>
                        <td class="py-4 px-6 text-center">
                            @if($maquina->estado === 'operativa')
                                <span class="inline-flex items-center gap-1 text-green-600 text-sm font-semibold bg-green-50 px-3 py-1 rounded-full border border-green-200">
                                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span> Operativa
                                </span>
                            @elseif($maquina->estado === 'mantenimiento')
                                <span class="inline-flex items-center gap-1 text-orange-600 text-sm font-semibold bg-orange-50 px-3 py-1 rounded-full border border-orange-200">
                                    <span class="w-2 h-2 rounded-full bg-orange-500"></span> Mantenimiento
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-red-600 text-sm font-semibold bg-red-50 px-3 py-1 rounded-full border border-red-200">
                                    <span class="w-2 h-2 rounded-full bg-red-500"></span> Parada
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('maquinas.edit', $maquina) }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">Editar</a>
                                <form action="{{ route('maquinas.toggleStatus', $maquina) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition" title="Alternar estado Operativa/Parada">
                                        Cambiar Estado
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray-500">No hay máquinas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">{{ $maquinas->links() }}</div>
@endsection