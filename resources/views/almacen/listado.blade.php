@extends('layouts.app')

@section('title', 'Listado de Materia Prima')
@section('header', 'Listado de Materia Prima')

@section('content')
    <div class="max-w-7xl mx-auto">
        
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Stock de Materia Prima</h2>
                <p class="text-gray-500 text-sm mt-1">Historial de entradas registradas en almacén.</p>
            </div>
            <a href="{{ route('almacen.registro') }}" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-5 py-2.5 rounded-xl font-bold transition shadow flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Registrar Entrada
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
                        <th class="py-4 px-6 font-semibold">Fecha</th>
                        <th class="py-4 px-6 font-semibold">Código / Material</th>
                        <th class="py-4 px-6 font-semibold">Marca / Tipo</th>
                        <th class="py-4 px-6 font-semibold text-right">Cantidad</th>
                        <th class="py-4 px-6 font-semibold">Lote / Proveedor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($entradas as $entrada)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-4 px-6 text-gray-600">{{ $entrada->fecha_recepcion }}</td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-varflex-blue">{{ $entrada->material->codigo ?? 'N/A' }}</div>
                                <div class="text-sm text-gray-700">{{ $entrada->material->nombre ?? '' }}</div>
                            </td>
                            <td class="py-4 px-6 text-sm">
                                <span class="bg-blue-100 text-varflex-blue px-2 py-1 rounded text-xs font-bold">{{ $entrada->material->marca ?? 'N/A' }}</span>
                                <span class="text-gray-500 ml-1">{{ $entrada->material->tipo ?? '' }}</span>
                            </td>
                            <td class="py-4 px-6 text-right font-bold text-gray-800">{{ number_format($entrada->cantidad_kg, 2) }} Kg</td>
                            <td class="py-4 px-6 text-sm text-gray-500">
                                {{ $entrada->lote ?? '-' }}<br>
                                <span class="text-xs">{{ $entrada->proveedor ?? '' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-gray-500">
                                No hay entradas registradas aún.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">{{ $entradas->links() }}</div>
    </div>
@endsection