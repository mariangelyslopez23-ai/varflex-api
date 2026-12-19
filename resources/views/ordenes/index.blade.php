@extends('layouts.app')

@section('title', 'Lista de Registros')
@section('header', 'Lista de Registros de Producción')

@section('content')
    <div class="max-w-7xl mx-auto">
        
        <!-- Encabezado y Botón -->
        <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Órdenes de Producción</h2>
                <p class="text-gray-500 text-lg mt-1">Monitoreo y registro del estado de producción.</p>
            </div>
            <a href="{{ route('ordenes.create') }}" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-6 py-3 rounded-xl font-bold transition shadow-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Nueva Orden
            </a>
        </div>

        <!-- Mensajes de Éxito -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 shadow-sm flex items-center gap-2 font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Lista de Tarjetas -->
        <div class="space-y-5">
            @forelse($ordenes as $orden)
                @php
                    $porcentaje = $orden->cantidad_programada_kg > 0 ? min(($orden->cantidad_producida_kg / $orden->cantidad_programada_kg) * 100, 100) : 0;
                    $faltanKg = $orden->cantidad_programada_kg - $orden->cantidad_producida_kg;
                @endphp

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    
                    <!-- Fila Superior: Orden + Estado -->
                    <div class="flex flex-wrap justify-between items-start gap-4 mb-5">
                        <div class="flex items-center gap-4">
                            <div class="bg-varflex-blue text-white p-3 rounded-xl shadow-sm">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-gray-800 tracking-tight">{{ $orden->folio }}</h3>
                                <p class="text-gray-500 font-medium text-sm">{{ $orden->created_at->format('d/m/Y h:i A') }}</p>
                            </div>
                        </div>
                        
                        <!-- Estado -->
                        <div>
                            @if($orden->estado === 'pendiente')
                                <div class="flex items-center gap-2 px-4 py-2 rounded-xl border-2 border-gray-300 bg-gray-100 text-gray-700 font-bold">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    PENDIENTE
                                </div>
                            @elseif($orden->estado === 'en_proceso')
                                <div class="flex items-center gap-2 px-4 py-2 rounded-xl border-2 border-blue-300 bg-blue-100 text-varflex-blue font-bold">
                                    <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                                    EN PROCESO
                                </div>
                            @elseif($orden->estado === 'completada')
                                <div class="flex items-center gap-2 px-4 py-2 rounded-xl border-2 border-green-300 bg-green-100 text-green-700 font-bold">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    COMPLETADA
                                </div>
                            @else
                                <div class="flex items-center gap-2 px-4 py-2 rounded-xl border-2 border-orange-300 bg-orange-100 text-orange-600 font-bold">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    PAUSADA
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Información de la Orden -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6 bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="bg-white p-2 rounded-lg shadow-sm text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-gray-500 text-xs font-bold uppercase">Cliente</p>
                                <p class="font-bold text-gray-800 text-sm">{{ $orden->cliente->nombre ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="bg-white p-2 rounded-lg shadow-sm text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-gray-500 text-xs font-bold uppercase">Máquina</p>
                                <p class="font-bold text-gray-800 text-sm">{{ $orden->maquina->nombre ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 md:col-span-2">
                            <div class="bg-white p-2 rounded-lg shadow-sm text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            </div>
                            <div>
                                <p class="text-gray-500 text-xs font-bold uppercase">Producto</p>
                                <p class="font-bold text-gray-800 text-sm">{{ $orden->tipoProducto->nombre ?? 'No asignado' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Barra de Progreso -->
                    <div class="mb-5">
                        <div class="flex justify-between items-end mb-2">
                            <span class="text-sm font-bold text-gray-600">
                                Producción: {{ number_format($orden->cantidad_producida_kg, 2) }} Kg / {{ number_format($orden->cantidad_programada_kg, 2) }} Kg
                            </span>
                            <span class="text-3xl font-black {{ $porcentaje >= 100 ? 'text-green-500' : 'text-varflex-blue' }}">
                                {{ round($porcentaje) }}%
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-5 overflow-hidden shadow-inner">
                            <div class="h-full {{ $porcentaje >= 100 ? 'bg-green-500' : 'bg-varflex-blue' }} transition-all duration-500 rounded-full flex items-center justify-end pr-2" style="width: {{ $porcentaje }}%">
                                @if($porcentaje > 15)
                                    <span class="text-white text-[10px] font-bold">{{ round($porcentaje) }}%</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex justify-between mt-2 text-xs font-bold text-gray-500">
                            <span>0 Kg</span>
                            <span class="{{ $faltanKg > 0 ? 'text-orange-500' : 'text-green-500' }}">
                                {{ $faltanKg > 0 ? "Faltan: " . number_format($faltanKg, 2) . " Kg" : "✅ Meta alcanzada" }}
                            </span>
                            <span>{{ number_format($orden->cantidad_programada_kg, 2) }} Kg</span>
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="flex flex-wrap justify-end gap-3 pt-4 border-t border-gray-100">
                        <!-- Botón Registro Diario -->
                        <a href="{{ route('registro_diario.create', $orden) }}" class="flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 rounded-xl transition-colors font-bold shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Registro Diario
                        </a>

                        <!-- Botón Editar -->
                        <a href="{{ route('ordenes.edit', $orden) }}" class="flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl transition-colors font-bold border border-gray-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            Editar
                        </a>

                        <!-- Botón Drive (INTEGRADO) -->
                        <form action="{{ route('ordenes.subirReporte', $orden) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl transition-colors font-bold shadow-sm" title="Subir reporte a Google Drive">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                Drive
                            </button>
                        </form>

                        <!-- Botón Eliminar -->
                        <form action="{{ route('ordenes.destroy', $orden) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de eliminar esta orden? Esta acción no se puede deshacer.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="flex items-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 px-5 py-2.5 rounded-xl transition-colors font-bold border border-red-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-12 text-center">
                    <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    <h3 class="text-2xl font-bold text-gray-600 mb-2">No hay órdenes registradas</h3>
                    <p class="text-gray-400">Haz clic en "Nueva Orden" para empezar a producir.</p>
                </div>
            @endforelse
        </div>
        
        <!-- Paginación -->
        <div class="mt-8">
            {{ $ordenes->links() }}
        </div>
    </div>
@endsection