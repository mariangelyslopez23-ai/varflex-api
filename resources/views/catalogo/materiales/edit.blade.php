@extends('layouts.app')
@section('title', 'Editar Código de Material')
@section('header', 'Editar Código de Material')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-md p-8">
        <form action="{{ route('catalogo.materiales.update', $materiale) }}" method="POST">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Código</label>
                    <input type="text" name="codigo" value="{{ old('codigo', $materiale->codigo) }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Tipo</label>
                    <select name="tipo" required class="w-full border border-gray-300 rounded-xl px-4 py-2">
                        @foreach(['Baja', 'Lineal', '303', 'Colorante', 'Otro'] as $t)
                            <option value="{{ $t }}" {{ $materiale->tipo == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-5">
                <label class="block text-gray-700 font-bold mb-2">Nombre del Material</label>
                <input type="text" name="nombre" value="{{ old('nombre', $materiale->nombre) }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2">
            </div>
            <div class="mb-8">
                <label class="block text-gray-700 font-bold mb-2">Marca</label>
                <select name="marca" required class="w-full border border-gray-300 rounded-xl px-4 py-2">
                    @foreach($marcas as $marca)
                        <option value="{{ $marca->nombre }}" {{ $materiale->marca == $marca->nombre ? 'selected' : '' }}>{{ $marca->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end gap-3">
                <a href="{{ route('catalogo.materiales.index') }}" class="px-6 py-2 border border-gray-300 rounded-xl text-gray-700">Cancelar</a>
                <button type="submit" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-6 py-2 rounded-xl font-semibold">Actualizar Código</button>
            </div>
        </form>
    </div>
@endsection