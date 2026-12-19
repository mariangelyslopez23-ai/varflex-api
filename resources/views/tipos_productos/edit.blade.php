@extends('layouts.app')

@section('title', 'Editar Tipo de Producto')
@section('header', 'Editar Producto Terminado')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm p-8">
        <form action="{{ route('tipos_productos.update', $tipos_producto) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">Nombre del Producto</label>
                <input type="text" name="nombre" value="{{ old('nombre', $tipos_producto->nombre) }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                @error('nombre') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-8">
                <label class="block text-gray-700 font-medium mb-2">Descripción (Opcional)</label>
                <textarea name="descripcion" rows="3" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">{{ old('descripcion', $tipos_producto->descripcion) }}</textarea>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('tipos_productos.index') }}" class="px-6 py-2 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition">Cancelar</a>
                <button type="submit" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-6 py-2 rounded-xl font-semibold transition shadow">Actualizar Producto</button>
            </div>
        </form>
    </div>
@endsection