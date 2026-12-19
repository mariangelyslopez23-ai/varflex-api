@extends('layouts.app')

@section('title', 'Bobinas Terminadas')
@section('header', 'Bobinas Terminadas')

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">
        
        <!-- Resumen General -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-t-4 border-t-varflex-green">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-gray-500 font-medium">Total Producido</p>
                    <div class="p-2 rounded-lg bg-green-50 text-varflex-green">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                </div>
                <h3 class="text-4xl font-black text-gray-800">{{ number_format($totalKgProducidos, 0) }}</h3>
                <span class="text-lg text-gray-500 font-medium">Kg</span>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-t-4 border-t-varflex-blue">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-gray-500 font-medium">Órdenes Totales</p>
                    <div class="p-2 rounded-lg bg-blue-50 text-varflex-blue">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                </div>
                <h3 class="text-4xl font-black text-gray-800">{{ $totalOrdenes }}</h3>
                <span class="text-lg text-gray-500 font-medium">Órdenes</span>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-t-4 border-t-gray-400">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-gray-500 font-medium">Promedio por Orden</p>
                    <div class="p-2 rounded-lg bg-gray-50 text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                </div>
                <h3 class="text-4xl font-black text-gray-800">{{ number_format($promedioKgPorOrden, 0) }}</h3>
                <span class="text-lg text-gray-500 font-medium">Kg / Orden</span>
            </div>
        </div>

        <!-- Listado de Bobinas por Orden -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-varflex-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Producción por Extrusora y Día
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 text-sm text-gray-500">
                            <th class="pb-3 font-medium">N° Orden</th>
                            <th class="pb-3 font-medium">Fecha</th>
                            <th class="pb-3 font-medium">Extrusora</th>
                            <th class="pb-3 font-medium">Cliente / Producto</th>
                            <th class="pb-3 font-medium text-right">Programado</th>
                            <th class="pb-3 font-medium text-right">Producido</th>
                            <th class="pb-3 font-medium text-right">Kg / Hora</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($ordenes as $orden)
                            @php
                                $horas = 8;
                                $kgPorHora = $horas > 0 ? $orden->cantidad_producida_kg / $horas : 0;
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-4 font-bold text-gray-800">{{ $orden->folio }}</td>
                                <td class="py-4 text-gray-600 text-sm">{{ $orden->created_at->format('d/m/Y') }}</td>
                                <td class="py-4">
                                    <span class="bg-blue-100 text-varflex-blue text-xs font-bold px-3 py-1 rounded-full">
                                        {{ $orden->maquina->nombre ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="py-4 text-gray-600 text-sm">
                                    {{ $orden->cliente->nombre ?? 'N/A' }}<br>
                                    <span class="text-xs text-gray-400">{{ $orden->tipoProducto->nombre ?? '' }}</span>
                                </td>
                                <td class="py-4 text-right text-gray-600">{{ number_format($orden->cantidad_programada_kg, 0) }} Kg</td>
                                <td class="py-4 text-right font-bold text-varflex-green">{{ number_format($orden->cantidad_producida_kg, 0) }} Kg</td>
                                <td class="py-4 text-right text-gray-600">{{ number_format($kgPorHora, 0) }} Kg/h</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-gray-500">No hay órdenes registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4">{{ $ordenes->links() }}</div>
        </div>
    </div>
@endsection