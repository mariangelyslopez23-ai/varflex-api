@extends('layouts.app')

@section('title', 'Editar Operador')
@section('header', 'Editar Operador')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm p-8">
        <form action="{{ route('operadores.update', $operador) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Nombre</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $operador->nombre) }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                    @error('nombre') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Apellido</label>
                    <input type="text" name="apellido" value="{{ old('apellido', $operador->apellido) }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                    @error('apellido') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Cédula</label>
                    <input type="text" name="cedula" value="{{ old('cedula', $operador->cedula) }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                    @error('cedula') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Teléfono (Opcional)</label>
                    <input type="text" name="telefono" value="{{ old('telefono', $operador->telefono) }}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                    @error('telefono') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">Turno</label>
                <select name="turno" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                    <option value="Turno Diurno" {{ $operador->turno == 'Turno Diurno' ? 'selected' : '' }}>Turno Diurno</option>
                    <option value="Turno Nocturno" {{ $operador->turno == 'Turno Nocturno' ? 'selected' : '' }}>Turno Nocturno</option>
                    <option value="Turno Rotativo" {{ $operador->turno == 'Turno Rotativo' ? 'selected' : '' }}>Turno Rotativo</option>
                </select>
                @error('turno') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-8">
                <label class="block text-gray-700 font-medium mb-2">Vincular a Usuario del Sistema (Opcional)</label>
                <select name="user_id" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent">
                    <option value="">Sin cuenta de usuario (Solo registro)</option>
                    @foreach($usuarios as $user)
                        <option value="{{ $user->id }}" {{ $operador->user_id == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('operadores.index') }}" class="px-6 py-2 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition">Cancelar</a>
                <button type="submit" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-6 py-2 rounded-xl font-semibold transition shadow">Actualizar Operador</button>
            </div>
        </form>
    </div>
@endsection