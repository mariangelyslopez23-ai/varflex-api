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
                    <h3 class="text-4xl font-black text-gray-800">47,890</h3>
                    <span class="text-lg text-gray-500 font-medium">Kg</span>
                </div>
                <div class="flex items-center gap-1 mt-2 text-sm font-medium text-green-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path></svg>
                    +12% vs. mes anterior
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
                    <h3 class="text-4xl font-black text-gray-800">12,450</h3>
                    <span class="text-lg text-gray-500 font-medium">Kg</span>
                </div>
                <div class="flex items-center gap-1 mt-2 text-sm font-medium text-red-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path></svg>
                    -5% vs. semana anterior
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
                    <h3 class="text-4xl font-black text-gray-800">94.2</h3>
                    <span class="text-lg text-gray-500 font-medium">%</span>
                </div>
                <div class="flex items-center gap-1 mt-2 text-sm font-medium text-green-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path></svg>
                    +2.5% vs. mes anterior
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
                <!-- Botón simulado para ir al Sprint 4 -->
                <a href="#" class="text-sm font-medium text-varflex-blue hover:text-varflex-blue-dark hover:underline flex items-center gap-1">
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
                        <!-- Orden 1 -->
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 font-bold text-gray-800">OPE-2026-4821</td>
                            <td class="py-4 text-gray-600">SUPERMAX</td>
                            <td class="py-4 text-gray-600">Stuco Gris 10KG</td>
                            <td class="py-4">
                                <div class="flex items-center gap-2 max-w-[150px] mx-auto">
                                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                                        <div class="bg-varflex-blue h-2.5 rounded-full" style="width: 70%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-gray-700">70%</span>
                                </div>
                            </td>
                            <td class="py-4 text-center">
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-varflex-blue">
                                    <svg class="w-3 h-3 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    En Proceso
                                </span>
                            </td>
                        </tr>
                        <!-- Orden 2 -->
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 font-bold text-gray-800">OPE-2026-9932</td>
                            <td class="py-4 text-gray-600">PEGOVAL C,A</td>
                            <td class="py-4 text-gray-600">Pego Gris 14KG</td>
                            <td class="py-4">
                                <div class="flex items-center gap-2 max-w-[150px] mx-auto">
                                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                                        <div class="bg-varflex-green h-2.5 rounded-full" style="width: 100%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-gray-700">100%</span>
                                </div>
                            </td>
                            <td class="py-4 text-center">
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Completada
                                </span>
                            </td>
                        </tr>
                        <!-- Orden 3 -->
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 font-bold text-gray-800">OPE-2026-7412</td>
                            <td class="py-4 text-gray-600">CAL SANTA BARBARA</td>
                            <td class="py-4 text-gray-600">Cal 8KG</td>
                            <td class="py-4">
                                <div class="flex items-center gap-2 max-w-[150px] mx-auto">
                                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                                        <div class="bg-orange-400 h-2.5 rounded-full" style="width: 20%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-gray-700">20%</span>
                                </div>
                            </td>
                            <td class="py-4 text-center">
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-orange-100 text-orange-600">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Pausada
                                </span>
                            </td>
                        </tr>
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
                    <!-- Barra Lunes -->
                    <div class="flex flex-col items-center w-full gap-2 group">
                        <div class="w-full bg-blue-100 rounded-t-md relative h-full flex items-end justify-center">
                            <div class="w-full bg-varflex-blue rounded-t-md transition-all duration-500" style="height: 40%"></div>
                        </div>
                        <span class="text-xs text-gray-400 font-medium">Lun</span>
                    </div>
                    <!-- Barra Martes -->
                    <div class="flex flex-col items-center w-full gap-2 group">
                        <div class="w-full bg-blue-100 rounded-t-md relative h-full flex items-end justify-center">
                            <div class="w-full bg-varflex-blue rounded-t-md transition-all duration-500" style="height: 70%"></div>
                        </div>
                        <span class="text-xs text-gray-400 font-medium">Mar</span>
                    </div>
                    <!-- Barra Miércoles -->
                    <div class="flex flex-col items-center w-full gap-2 group">
                        <div class="w-full bg-blue-100 rounded-t-md relative h-full flex items-end justify-center">
                            <div class="w-full bg-varflex-blue rounded-t-md transition-all duration-500" style="height: 55%"></div>
                        </div>
                        <span class="text-xs text-gray-400 font-medium">Mié</span>
                    </div>
                    <!-- Barra Jueves -->
                    <div class="flex flex-col items-center w-full gap-2 group">
                        <div class="w-full bg-blue-100 rounded-t-md relative h-full flex items-end justify-center">
                            <div class="w-full bg-varflex-blue rounded-t-md transition-all duration-500" style="height: 90%"></div>
                        </div>
                        <span class="text-xs text-gray-400 font-medium">Jue</span>
                    </div>
                    <!-- Barra Viernes -->
                    <div class="flex flex-col items-center w-full gap-2 group">
                        <div class="w-full bg-blue-100 rounded-t-md relative h-full flex items-end justify-center">
                            <div class="w-full bg-varflex-blue rounded-t-md transition-all duration-500" style="height: 65%"></div>
                        </div>
                        <span class="text-xs text-gray-400 font-medium">Vie</span>
                    </div>
                    <!-- Barra Sábado -->
                    <div class="flex flex-col items-center w-full gap-2 group">
                        <div class="w-full bg-blue-100 rounded-t-md relative h-full flex items-end justify-center">
                            <div class="w-full bg-varflex-blue rounded-t-md transition-all duration-500" style="height: 30%"></div>
                        </div>
                        <span class="text-xs text-gray-400 font-medium">Sáb</span>
                    </div>
                </div>
            </div>

            <!-- Alertas de Stock -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    Alertas de Inventario
                </h3>
                
                <div class="space-y-4">
                    <!-- Alerta 1 -->
                    <div class="flex items-start gap-4 p-4 bg-orange-50 rounded-xl border border-orange-100">
                        <div class="p-2 bg-orange-100 rounded-full shrink-0">
                            <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-sm">Stock Crítico: Polietileno de Baja</p>
                            <p class="text-xs text-gray-600 mt-1">Solo quedan <span class="font-bold text-orange-600">150 Kg</span> en el almacén. El mínimo requerido es de 500 Kg.</p>
                        </div>
                    </div>

                    <!-- Alerta 2 -->
                    <div class="flex items-start gap-4 p-4 bg-blue-50 rounded-xl border border-blue-100">
                        <div class="p-2 bg-blue-100 rounded-full shrink-0">
                            <svg class="w-5 h-5 text-varflex-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-sm">Turno Nocturno Pendiente</p>
                            <p class="text-xs text-gray-600 mt-1">El operador <span class="font-semibold text-varflex-blue">Francisco Fleitas</span> no ha registrado el inicio de la orden OPE-2026-7412.</p>
                        </div>
                    </div>
                    
                    <!-- Alerta 3 -->
                    <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                        <div class="p-2 bg-gray-200 rounded-full shrink-0">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-sm">Mantenimiento Preventivo</p>
                            <p class="text-xs text-gray-600 mt-1">La extrusora principal (M-01) requiere limpieza de cabezal esta semana.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection