@extends('layouts.app')

@section('title', 'Editar Máquina')
@section('header', 'Editar Máquina')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm p-8">
        <form action="{{ route('maquinas.update', $maquina) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Código (Ej. EXT-01)</label>
                    <input type="text" name="codigo" value="{{ old('codigo', $maquina->codigo) }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                    @error('codigo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Nombre de la Máquina</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $maquina->nombre) }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                    @error('nombre') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Marca (Opcional)</label>
                    <input type="text" name="marca" value="{{ old('marca', $maquina->marca) }}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Modelo (Opcional)</label>
                    <input type="text" name="modelo" value="{{ old('modelo', $maquina->modelo) }}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-8">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Capacidad (Kg/hora)</label>
                    <input type="number" step="0.01" name="capacidad_kg_h" value="{{ old('capacidad_kg_h', $maquina->capacidad_kg_h) }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                    @error('capacidad_kg_h') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Estado</label>
                    <select name="estado" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                        <option value="operativa" {{ $maquina->estado == 'operativa' ? 'selected' : '' }}>Operativa</option>
                        <option value="mantenimiento" {{ $maquina->estado == 'mantenimiento' ? 'selected' : '' }}>En Mantenimiento</option>
                        <option value="parada" {{ $maquina->estado == 'parada' ? 'selected' : '' }}>Parada</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('maquinas.index') }}" class="px-6 py-2 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition">Cancelar</a>
                <button type="submit" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-6 py-2 rounded-xl font-semibold transition shadow">Actualizar Máquina</button>
            </div>
        </form>
    </div>
@endsection