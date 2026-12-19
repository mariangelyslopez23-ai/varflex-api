@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Panel de Control')

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">
        
        <!-- Fila 1: Tarjetas KPI -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- KPI: Producción Mes -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between border-t-4 border-t-varflex-blue">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-gray-500 font-medium">Producción Mes</p>
                    <div class="p-2 rounded-lg bg-blue-50 text-varflex-blue">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <h3 class="text-4xl font-black text-gray-800">{{ number_format($produccionMes ?? 0, 0) }}</h3>
                    <span class="text-lg text-gray-500 font-medium">Kg</span>
                </div>
                <div class="flex items-center gap-1 mt-2 text-sm font-medium text-green-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path></svg>
                    Datos en tiempo real
                </div>
            </div>

            <!-- KPI: Kg en Stock -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between border-t-4 border-t-varflex-green">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-gray-500 font-medium">Kg en Stock</p>
                    <div class="p-2 rounded-lg bg-green-50 text-varflex-green">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <h3 class="text-4xl font-black text-gray-800">{{ number_format($kgEnStock ?? 0, 0) }}</h3>
                    <span class="text-lg text-gray-500 font-medium">Kg</span>
                </div>
                <div class="flex items-center gap-1 mt-2 text-sm font-medium text-red-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path></svg>
                    Según entradas registradas
                </div>
            </div>

            <!-- KPI: Eficiencia -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between border-t-4 border-t-gray-400">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-gray-500 font-medium">Eficiencia Línea</p>
                    <div class="p-2 rounded-lg bg-gray-50 text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <h3 class="text-4xl font-black text-gray-800">{{ $eficiencia ?? 0 }}</h3>
                    <span class="text-lg text-gray-500 font-medium">%</span>
                </div>
                <div class="flex items-center gap-1 mt-2 text-sm font-medium text-green-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path></svg>
                    Programado vs Producido
                </div>
            </div>
        </div>

        <!-- Fila 2: Tabla de Órdenes Recientes -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-varflex-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Órdenes en Proceso / Pendientes
                </h3>
                <a href="{{ route('ordenes.index') }}" class="text-sm font-medium text-varflex-blue hover:text-varflex-blue-dark hover:underline flex items-center gap-1">
                    Ver todas
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 text-sm text-gray-500">
                            <th class="pb-3 font-medium">N° Orden</th>
                            <th class="pb-3 font-medium">Cliente</th>
                            <th class="pb-3 font-medium">Producto</th>
                            <th class="pb-3 font-medium text-center">Progreso</th>
                            <th class="pb-3 font-medium text-center">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($ordenesRecientes as $orden)
                            @php
                                $porcentaje = $orden->cantidad_programada_kg > 0 
                                    ? min(round(($orden->cantidad_producida_kg / $orden->cantidad_programada_kg) * 100), 100) 
                                    : 0;
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-4 font-bold text-gray-800">{{ $orden->folio }}</td>
                                <td class="py-4 text-gray-600">{{ $orden->cliente->nombre ?? 'N/A' }}</td>
                                <td class="py-4 text-gray-600">{{ $orden->tipoProducto->nombre ?? 'N/A' }}</td>
                                <td class="py-4">
                                    <div class="flex items-center gap-2 max-w-[150px] mx-auto">
                                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                                            <div class="bg-varflex-blue h-2.5 rounded-full" style="width: {{ $porcentaje }}%"></div>
                                        </div>
                                        <span class="text-xs font-bold text-gray-700">{{ $porcentaje }}%</span>
                                    </div>
                                </td>
                                <td class="py-4 text-center">
                                    @if($orden->estado === 'completada')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                            Completada
                                        </span>
                                    @elseif($orden->estado === 'en_proceso')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-varflex-blue">
                                            En Proceso
                                        </span>
                                    @elseif($orden->estado === 'pausada')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-orange-100 text-orange-600">
                                            Pausada
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-700">
                                            Pendiente
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-gray-500">No hay órdenes pendientes o en proceso.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Fila 3: Gráfico de Producción y Alertas -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Gráfico de Producción por Días -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-varflex-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Producción de la Semana (Kg)
                </h3>
                
                <div class="flex items-end justify-between gap-2 h-48 mt-4 px-2">
                    @php
                        $maxKg = collect($produccionSemana ?? [])->max('kg');
                        if ($maxKg <= 0) $maxKg = 1;
                    @endphp
                    @foreach($produccionSemana ?? [] as $dia)
                        @php $altura = ($dia['kg'] / $maxKg) * 100; @endphp
                        <div class="flex flex-col items-center w-full gap-2 group">
                            <div class="w-full bg-blue-100 rounded-t-md relative h-full flex items-end justify-center">
                                <div class="w-full bg-varflex-blue rounded-t-md transition-all duration-500" style="height: {{ $altura }}%"></div>
                            </div>
                            <span class="text-xs text-gray-400 font-medium">{{ $dia['dia'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Alertas de Stock -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    Alertas y Notificaciones
                </h3>
                
                <div class="space-y-4">
                    <div class="flex items-start gap-4 p-4 bg-blue-50 rounded-xl border border-blue-100">
                        <div class="p-2 bg-blue-100 rounded-full shrink-0">
                            <svg class="w-5 h-5 text-varflex-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-sm">Operadores Activos</p>
                            <p class="text-xs text-gray-600 mt-1">Actualmente hay <span class="font-bold text-varflex-blue">{{ $operadoresActivos ?? 0 }}</span> operadores activos en el sistema.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 bg-orange-50 rounded-xl border border-orange-100">
                        <div class="p-2 bg-orange-100 rounded-full shrink-0">
                            <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-sm">Máquinas Operativas</p>
                            <p class="text-xs text-gray-600 mt-1">Hay <span class="font-bold text-orange-600">{{ $maquinasOperativas ?? 0 }}</span> máquinas disponibles para producción.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection