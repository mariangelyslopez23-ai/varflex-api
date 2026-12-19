@extends('layouts.app')

@section('title', 'Menú Catálogo')
@section('header', 'Catálogo')

@section('content')
    <div class="max-w-6xl mx-auto">
        
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Gestión de Catálogo</h1>
            <p class="text-gray-500 text-lg mt-1">Administre las marcas, códigos de materiales y tipos de producto del sistema.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- Tarjeta: Marcas -->
            <a href="{{ route('catalogo.marcas.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-transparent hover:border-blue-400 hover:shadow-md transition-all duration-300 flex flex-col items-start text-left group">
                <div class="bg-blue-50 text-blue-600 p-4 rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-varflex-blue transition-colors">Marcas</h3>
                <p class="text-gray-500 text-sm">Registrar y gestionar las marcas proveedoras.</p>
            </a>

            <!-- Tarjeta: Códigos de Material -->
            <a href="{{ route('catalogo.materiales.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-transparent hover:border-green-400 hover:shadow-md transition-all duration-300 flex flex-col items-start text-left group">
                <div class="bg-green-50 text-green-600 p-4 rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-green-600 transition-colors">Códigos de Material</h3>
                <p class="text-gray-500 text-sm">Asociar códigos a las marcas y tipos de material.</p>
            </a>

            <!-- Tarjeta: Tipos de Producto (Movida desde el menú principal) -->
            <a href="{{ route('tipos_productos.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-transparent hover:border-purple-400 hover:shadow-md transition-all duration-300 flex flex-col items-start text-left group">
                <div class="bg-purple-50 text-purple-600 p-4 rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-purple-600 transition-colors">Tipos de Producto</h3>
                <p class="text-gray-500 text-sm">Categorías de producto terminado para las órdenes de producción.</p>
            </a>

        </div>
    </div>
@endsection