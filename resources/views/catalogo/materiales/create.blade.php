@extends('layouts.app')
@section('title', 'Nuevo Código de Material')
@section('header', 'Registrar Código de Material')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-md p-8">
        <form action="{{ route('catalogo.materiales.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Código</label>
                    <input type="text" name="codigo" required class="w-full border border-gray-300 rounded-xl px-4 py-2" placeholder="Ej: LDPE-6200">
                    @error('codigo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Tipo</label>
                    <select name="tipo" required class="w-full border border-gray-300 rounded-xl px-4 py-2">
                        <option value="">Seleccione...</option>
                        <option value="Baja">Baja</option>
                        <option value="Lineal">Lineal</option>
                        <option value="303">303</option>
                        <option value="Colorante">Colorante</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>
            </div>

            <div class="mb-5">
                <label class="block text-gray-700 font-bold mb-2">Nombre del Material</label>
                <input type="text" name="nombre" required class="w-full border border-gray-300 rounded-xl px-4 py-2" placeholder="Ej: Polietileno de Baja Densidad">
            </div>

            <div class="mb-8">
                <label class="block text-gray-700 font-bold mb-2">Marca (Seleccione de las registradas)</label>
                <!-- 👇 SELECT DE MARCAS 👇 -->
                <select name="marca" required class="w-full border border-gray-300 rounded-xl px-4 py-2">
                    <option value="">Seleccione una marca...</option>
                    @foreach($marcas as $marca)
                        <option value="{{ $marca->nombre }}">{{ $marca->nombre }}</option>
                    @endforeach
                </select>
                @error('marca') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('catalogo.materiales.index') }}" class="px-6 py-2 border border-gray-300 rounded-xl text-gray-700">Cancelar</a>
                <button type="submit" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-6 py-2 rounded-xl font-semibold">Guardar Código</button>
            </div>
        </form>
    </div>
@endsection