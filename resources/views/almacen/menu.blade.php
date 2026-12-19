@extends('layouts.app')

@section('title', 'Menú Almacén')
@section('header', 'Almacén')

@section('content')
    <div class="max-w-6xl mx-auto">
        
        <!-- Título Principal -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white">Gestión de Almacén</h1>
            <p class="text-white text-lg mt-1">Seleccione la acción que desea realizar en el módulo de inventario.</p>
        </div>

        <!-- Grid de Tarjetas Táctiles -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- 1. Registro de Materia Prima -->
            <a href="{{ route('almacen.registro') }}" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-transparent hover:border-blue-400 hover:shadow-md transition-all duration-300 flex flex-col items-start text-left group">
                <div class="bg-blue-50 text-blue-600 p-4 rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-varflex-blue transition-colors">Registro de Materia Prima</h3>
                <p class="text-gray-500 text-sm">Registrar la llegada de nuevos materiales al almacén.</p>
            </a>

            <!-- 2. Listado de Materia Prima -->
            <a href="{{ route('almacen.listado') }}" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-transparent hover:border-green-400 hover:shadow-md transition-all duration-300 flex flex-col items-start text-left group">
                <div class="bg-green-50 text-green-600 p-4 rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-green-600 transition-colors">Listado de Materia Prima</h3>
                <p class="text-gray-500 text-sm">Consultar el stock actual y los códigos de materiales.</p>
            </a>

            <!-- 3. Producto Terminado -->
            <a href="{{ route('almacen.productos') }}" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-transparent hover:border-purple-400 hover:shadow-md transition-all duration-300 flex flex-col items-start text-left group">
                <div class="bg-purple-50 text-purple-600 p-4 rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-purple-600 transition-colors">Producto Terminado</h3>
                <p class="text-gray-500 text-sm">Ver el inventario de bobinas y bolsas listas para despacho.</p>
            </a>

        </div>
    </div>
@endsection