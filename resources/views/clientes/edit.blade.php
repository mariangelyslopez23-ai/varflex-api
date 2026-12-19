@extends('layouts.app')

@section('title', 'Editar Cliente')
@section('header', 'Editar Cliente')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm p-8">
        <form action="{{ route('clientes.update', $cliente) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-medium mb-2">Nombre / Razón Social</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $cliente->nombre) }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                    @error('nombre') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">RIF (Opcional)</label>
                    <input type="text" name="rif" value="{{ old('rif', $cliente->rif) }}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                    @error('rif') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Teléfono (Opcional)</label>
                    <input type="text" name="telefono" value="{{ old('telefono', $cliente->telefono) }}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-medium mb-2">Correo Electrónico (Opcional)</label>
                    <input type="email" name="email" value="{{ old('email', $cliente->email) }}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-medium mb-2">Dirección (Opcional)</label>
                    <textarea name="direccion" rows="2" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">{{ old('direccion', $cliente->direccion) }}</textarea>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-8">
                <a href="{{ route('clientes.index') }}" class="px-6 py-2 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition">Cancelar</a>
                <button type="submit" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-6 py-2 rounded-xl font-semibold transition shadow">Actualizar Cliente</button>
            </div>
        </form>
    </div>
@endsection