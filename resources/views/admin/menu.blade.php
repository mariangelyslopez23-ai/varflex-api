@extends('layouts.app')

@section('title', 'Menú Administrador')
@section('header', 'Administrador')

@section('content')
    <div class="max-w-6xl mx-auto">
        
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Gestión Administrativa</h1>
            <p class="text-gray-500 text-lg mt-1">Seleccione la acción que desea realizar como administrador.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- Usuarios -->
            <a href="{{ route('users.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-transparent hover:border-blue-400 hover:shadow-md transition-all duration-300 flex flex-col items-start text-left group">
                <div class="bg-blue-50 text-blue-600 p-4 rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-varflex-blue transition-colors">Usuarios</h3>
                <p class="text-gray-500 text-sm">Gestionar accesos, roles y contraseñas del sistema.</p>
            </a>

            <!-- Bitácora -->
            <a href="{{ route('admin.bitacora.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-transparent hover:border-green-400 hover:shadow-md transition-all duration-300 flex flex-col items-start text-left group">
                <div class="bg-green-50 text-green-600 p-4 rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-green-600 transition-colors">Bitácora del Sistema</h3>
                <p class="text-gray-500 text-sm">Ver el historial de acciones realizadas por los usuarios.</p>
            </a>

        </div>
    </div>
@endsection