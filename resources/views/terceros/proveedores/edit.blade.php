@extends('layouts.app')

@section('title', 'Editar Proveedor')
@section('header', 'Editar Empresa Aliada')

@section('content')
    <div class="max-w-2xl mx-auto">
        
        <!-- Botón Volver Atrás -->
        <div class="mb-6">
            <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 bg-white hover:bg-gray-100 text-varflex-blue border-2 border-varflex-blue px-4 py-2 rounded-xl font-bold transition shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver atrás
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-8">
            <form action="{{ route('proveedores.update', $proveedore) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-5">
                    <label class="block text-gray-700 font-medium mb-2">Nombre / Razón Social</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $proveedore->nombre) }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                    @error('nombre') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">RIF (Opcional)</label>
                        <input type="text" name="rif" value="{{ old('rif', $proveedore->rif) }}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Teléfono (Opcional)</label>
                        <input type="text" name="telefono" value="{{ old('telefono', $proveedore->telefono) }}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Correo (Opcional)</label>
                        <input type="email" name="email" value="{{ old('email', $proveedore->email) }}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Persona de Contacto (Opcional)</label>
                        <input type="text" name="contacto_nombre" value="{{ old('contacto_nombre', $proveedore->contacto_nombre) }}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-gray-700 font-medium mb-2">Dirección (Opcional)</label>
                    <textarea name="direccion" rows="2" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">{{ old('direccion', $proveedore->direccion) }}</textarea>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('proveedores.index') }}" class="px-6 py-2 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition">Cancelar</a>
                    <button type="submit" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-6 py-2 rounded-xl font-semibold transition shadow">Actualizar Proveedor</button>
                </div>
            </form>
        </div>
    </div>
@endsection