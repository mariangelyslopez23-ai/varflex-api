@extends('layouts.app')
@section('title', 'Editar Marca')
@section('header', 'Editar Marca')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-md p-8">
        <form action="{{ route('catalogo.marcas.update', $marca) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Nombre de la Marca</label>
                <input type="text" name="nombre" value="{{ old('nombre', $marca->nombre) }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green">
            </div>
            <div class="flex justify-end gap-3">
                <a href="{{ route('catalogo.marcas.index') }}" class="px-6 py-2 border border-gray-300 rounded-xl text-gray-700">Cancelar</a>
                <button type="submit" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-6 py-2 rounded-xl font-semibold">Actualizar Marca</button>
            </div>
        </form>
    </div>
@endsection