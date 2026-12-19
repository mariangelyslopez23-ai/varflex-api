@extends('layouts.app')

@section('title', 'Clientes')
@section('header', 'Gestión de Clientes')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-800">Lista de Clientes</h2>
        <a href="{{ route('clientes.create') }}" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-4 py-2 rounded-lg font-semibold transition shadow flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Nuevo Cliente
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
                    <th class="py-4 px-6 font-semibold">Nombre / Razón Social</th>
                    <th class="py-4 px-6 font-semibold">RIF</th>
                    <th class="py-4 px-6 font-semibold">Contacto</th>
                    <th class="py-4 px-6 font-semibold text-center">Estado</th>
                    <th class="py-4 px-6 font-semibold text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($clientes as $cli)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-4 px-6 font-medium text-gray-800">{{ $cli->nombre }}</td>
                        <td class="py-4 px-6 text-gray-600 font-mono text-sm">{{ $cli->rif ?? 'N/A' }}</td>
                        <td class="py-4 px-6 text-sm text-gray-600">
                            {{ $cli->telefono ?? '' }}<br>
                            <span class="text-xs text-gray-400">{{ $cli->email ?? '' }}</span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            @if($cli->activo)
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
                                <a href="{{ route('clientes.edit', $cli) }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">Editar</a>
                                <form action="{{ route('clientes.toggleStatus', $cli) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="{{ $cli->activo ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                        {{ $cli->activo ? 'Inhabilitar' : 'Habilitar' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray-500">No hay clientes registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $clientes->links() }}</div>
@endsection