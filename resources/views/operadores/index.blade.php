@extends('layouts.app')

@section('title', 'Gestión de Operadores')
@section('header', 'Gestión de Operadores')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-800">Lista de Operadores</h2>
        <a href="{{ route('operadores.create') }}" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-4 py-2 rounded-lg font-semibold transition shadow flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Nuevo Operador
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
                    <th class="py-4 px-6 font-semibold">Operador</th>
                    <th class="py-4 px-6 font-semibold">Cédula</th>
                    <th class="py-4 px-6 font-semibold">Turno</th>
                    <th class="py-4 px-6 font-semibold text-center">Estado</th>
                    <th class="py-4 px-6 font-semibold text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($operadores as $op)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-4 px-6">
                            <div class="font-medium text-gray-800">{{ $op->nombre }} {{ $op->apellido }}</div>
                            <div class="text-xs text-gray-500">User: {{ $op->user ? $op->user->email : 'No asignado' }}</div>
                        </td>
                        <td class="py-4 px-6 text-gray-600 font-mono">{{ $op->cedula }}</td>
                        
                        <!-- 👇 CELDA DEL TURNO CORREGIDA Y MEJORADA 👇 -->
                        <td class="py-4 px-6">
                            @if($op->turno)
                                <span class="inline-flex items-center gap-1.5 bg-blue-50 text-varflex-blue text-xs font-semibold px-2.5 py-1.5 rounded-md border border-blue-100">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ $op->turno->nombre }}
                                </span>
                            @else
                                <span class="text-gray-400 text-xs italic">Sin turno</span>
                            @endif
                        </td>
                        <!-- 👆 FIN DE LA CELDA DEL TURNO 👆 -->

                        <td class="py-4 px-6 text-center">
                            @if($op->activo)
                                <span class="inline-flex items-center gap-1 text-green-600 text-sm font-semibold">
                                    <span class="w-2 h-2 rounded-full bg-green-500"></span> Activo
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-red-500 text-sm font-semibold">
                                    <span class="w-2 h-2 rounded-full bg-red-500"></span> Inactivo
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('operadores.edit', $op) }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">Editar</a>
                                <form action="{{ route('operadores.toggleStatus', $op) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="{{ $op->activo ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                        {{ $op->activo ? 'Inhabilitar' : 'Habilitar' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray-500">No hay operadores registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">{{ $operadores->links() }}</div>
@endsection