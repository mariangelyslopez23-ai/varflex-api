@extends('layouts.app')

@section('title', 'Empresas Aliadas')
@section('header', 'Empresas Aliadas / Proveedores')

@section('content')
    <div class="max-w-7xl mx-auto">
        
        <!-- Botón Volver Atrás -->
        <div class="mb-6">
            <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 bg-white hover:bg-gray-100 text-varflex-blue border-2 border-varflex-blue px-4 py-2 rounded-xl font-bold transition shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver atrás
            </a>
        </div>

        <div class="mb-6 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Lista de Proveedores</h2>
                <p class="text-gray-500 text-sm mt-1">Empresas aliadas que suministran materia prima.</p>
            </div>
            <a href="{{ route('proveedores.create') }}" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-4 py-2 rounded-xl font-bold transition shadow flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Nuevo Proveedor
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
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
                    @forelse($proveedores as $prov)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-4 px-6 font-bold text-gray-800">{{ $prov->nombre }}</td>
                            <td class="py-4 px-6 text-gray-600 font-mono text-sm">{{ $prov->rif ?? 'N/A' }}</td>
                            <td class="py-4 px-6 text-sm text-gray-600">
                                {{ $prov->telefono ?? '' }}<br>
                                <span class="text-xs text-gray-400">{{ $prov->email ?? '' }}</span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($prov->activo)
                                    <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 text-xs font-bold px-3 py-1.5 rounded-full border border-green-200">
                                        <span class="w-2 h-2 rounded-full bg-green-500"></span> Activo
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 text-xs font-bold px-3 py-1.5 rounded-full border border-red-200">
                                        <span class="w-2 h-2 rounded-full bg-red-500"></span> Inactivo
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('proveedores.edit', $prov) }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">Editar</a>
                                    <form action="{{ route('proveedores.toggleStatus', $prov) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="{{ $prov->activo ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                            {{ $prov->activo ? 'Inhabilitar' : 'Habilitar' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-500">No hay proveedores registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $proveedores->links() }}</div>
    </div>
@endsection