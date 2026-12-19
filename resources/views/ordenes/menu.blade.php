@extends('layouts.app')

@section('title', 'Menú Producción')
@section('header', 'Producción (OPE)')

@section('content')
    <div class="max-w-6xl mx-auto">
        
        <!-- Título Principal -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white">Extrusión</h1>
            <p class="text-white text-lg mt-1">Seleccione la acción que desea realizar en el módulo de producción.</p>
        </div>

        <!-- Grid de Tarjetas Táctiles -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- 1. Crear OPE (Solo Administrador) -->
            @role('Administrador')
            <a href="{{ route('ordenes.create') }}" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-transparent hover:border-blue-400 hover:shadow-md transition-all duration-300 flex flex-col items-start text-left group">
                <div class="bg-blue-50 text-blue-600 p-4 rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-varflex-blue transition-colors">Crear OPE</h3>
                <p class="text-gray-500 text-sm">Generar una nueva orden de producción en el sistema.</p>
            </a>
            @endrole

            <!-- 2. Lista de Registros -->
            <a href="{{ route('ordenes.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-transparent hover:border-purple-400 hover:shadow-md transition-all duration-300 flex flex-col items-start text-left group">
                <div class="bg-purple-50 text-purple-600 p-4 rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-purple-600 transition-colors">Lista de Registros</h3>
                <p class="text-gray-500 text-sm">Ver el historial de producción, mermas y consumos.</p>
            </a>

            <!-- 3. Registro Diario (Al lado de Lista de Registros) -->
            <a href="{{ route('registro_diario.create', 1) }}" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-transparent hover:border-orange-400 hover:shadow-md transition-all duration-300 flex flex-col items-start text-left group">
                <div class="bg-orange-50 text-orange-600 p-4 rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-orange-600 transition-colors">Registro Diario</h3>
                <p class="text-gray-500 text-sm">Ingresar consumo de materiales y reporte de producción.</p>
            </a>

            <!-- 4. Bobinas Terminadas (Reemplaza Revisar OPE) -->
            <a href="{{ route('bobinas.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-transparent hover:border-green-400 hover:shadow-md transition-all duration-300 flex flex-col items-start text-left group">
                <div class="bg-green-50 text-green-600 p-4 rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-green-600 transition-colors">Bobinas Terminadas</h3>
                <p class="text-gray-500 text-sm">Ver producción por extrusora, kg por día y rendimiento por hora.</p>
            </a>

            <!-- 5. Reportes OPE (Solo Administrador/Supervisor) -->
            @hasanyrole('Administrador|Supervisor')
            <a href="#" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-transparent hover:border-red-400 hover:shadow-md transition-all duration-300 flex flex-col items-start text-left group">
                <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-red-600 transition-colors">Reportes OPE</h3>
                <p class="text-gray-500 text-sm">Análisis de eficiencia, rendimiento de máquinas y operadores.</p>
            </a>
            @endhasanyrole

        </div>
    </div>
@endsection