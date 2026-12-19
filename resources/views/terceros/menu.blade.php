@extends('layouts.app')

@section('title', 'Menú Terceros')
@section('header', 'Terceros')

@section('content')
    <div class="max-w-6xl mx-auto">
        
        <!-- Botón Volver Atrás -->
        <div class="mb-6">
            <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 bg-white hover:bg-gray-100 text-varflex-blue border-2 border-varflex-blue px-4 py-2 rounded-xl font-bold transition shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver atrás
            </a>
        </div>

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Gestión de Terceros</h1>
            <p class="text-gray-500 text-lg mt-1">Administre clientes, operadores, máquinas y empresas aliadas.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- Clientes -->
            <a href="{{ route('clientes.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-transparent hover:border-blue-400 hover:shadow-md transition-all duration-300 flex flex-col items-start text-left group">
                <div class="bg-blue-50 text-blue-600 p-4 rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-varflex-blue transition-colors">Clientes</h3>
                <p class="text-gray-500 text-sm">Registrar y gestionar los clientes de la empresa.</p>
            </a>

            <!-- Operadores -->
            <a href="{{ route('operadores.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-transparent hover:border-green-400 hover:shadow-md transition-all duration-300 flex flex-col items-start text-left group">
                <div class="bg-green-50 text-green-600 p-4 rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-green-600 transition-colors">Operadores</h3>
                <p class="text-gray-500 text-sm">Gestionar el personal de planta y sus turnos.</p>
            </a>

            <!-- Máquinas -->
            <a href="{{ route('maquinas.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-transparent hover:border-purple-400 hover:shadow-md transition-all duration-300 flex flex-col items-start text-left group">
                <div class="bg-purple-50 text-purple-600 p-4 rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-purple-600 transition-colors">Máquinas</h3>
                <p class="text-gray-500 text-sm">Registrar y monitorear las extrusoras y equipos.</p>
            </a>

            <!-- Empresas Aliadas -->
            <a href="{{ route('proveedores.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border-2 border-transparent hover:border-orange-400 hover:shadow-md transition-all duration-300 flex flex-col items-start text-left group">
                <div class="bg-orange-50 text-orange-600 p-4 rounded-xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-orange-600 transition-colors">Empresas Aliadas</h3>
                <p class="text-gray-500 text-sm">Gestión de proveedores y empresas colaboradoras.</p>
            </a>

        </div>
    </div>
@endsection