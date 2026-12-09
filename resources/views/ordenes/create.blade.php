@extends('layouts.app')

@section('title', 'Nueva Orden')
@section('header', 'Generar Orden de Producción')

@section('content')
    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-md p-8 border border-gray-100">
        <form action="{{ route('ordenes.store') }}" method="POST">
            @csrf
            
            <!-- 1. CABECERA -->
            <div class="mb-8 bg-gray-50 p-6 rounded-2xl border border-gray-200 border-t-4 border-t-varflex-blue">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="bg-varflex-blue text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">1</span>
                    Datos de la Orden
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-5 gap-5">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2 text-sm">No. Orden</label>
                        <!-- Mostramos el folio calculado de forma visual -->
                        <input type="text" value="{{ $proximoFolio }}" readonly class="w-full border border-gray-300 rounded-xl px-4 py-3 bg-blue-50 text-varflex-blue font-bold cursor-not-allowed">
                        <!-- Enviamos el dato real de forma oculta -->
                        <input type="hidden" name="folio" value="{{ $proximoFolio }}">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2 text-sm">No. Solicitud</label>
                        <input type="text" value="{{ $proximaSolicitud }}" readonly class="w-full border border-gray-300 rounded-xl px-4 py-3 bg-gray-100 text-gray-500 cursor-not-allowed">
                        <input type="hidden" name="solicitud_pedido" value="{{ $proximaSolicitud }}">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2 text-sm">Fecha</label>
                        <input type="date" name="fecha" value="{{ date('Y-m-d') }}" readonly class="w-full border border-gray-300 rounded-xl px-4 py-3 bg-gray-100 text-gray-500 cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2 text-sm">Máquina Asignada</label>
                        <select name="maquina_id" required class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-varflex-green">
                            <option value="">Seleccione...</option>
                            @foreach($maquinas as $maq)
                                <option value="{{ $maq->id }}" {{ old('maquina_id') == $maq->id ? 'selected' : '' }}>{{ $maq->codigo }} - {{ $maq->nombre }}</option>
                            @endforeach
                        </select>
                        @error('maquina_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2 text-sm">Cliente</label>
                        <select name="cliente_id" required class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-varflex-green">
                            <option value="">Seleccione...</option>
                            @foreach($clientes as $cli)
                                <option value="{{ $cli->id }}" {{ old('cliente_id') == $cli->id ? 'selected' : '' }}>{{ $cli->nombre }}</option>
                            @endforeach
                        </select>
                        @error('cliente_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- 2. ESPECIFICACIONES -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2 border-b border-gray-200 pb-2">
                    <span class="bg-varflex-blue text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">2</span>
                    Especificaciones de Producción
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Tipo de Producto Terminado</label>
                        <input type="text" name="producto" value="{{ old('producto') }}" placeholder="Ej: Bobina Blanca Tratada" required class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-varflex-green">
                        @error('producto') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Medida (cm)</label>
                        <input type="text" name="medida_cm" value="{{ old('medida_cm') }}" placeholder="Ej: 74x8" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-varflex-green">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Cantidad Kg a Procesar</label>
                        <input type="number" step="0.01" name="cantidad_programada_kg" value="{{ old('cantidad_programada_kg') }}" required class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-varflex-green font-bold text-lg">
                        @error('cantidad_programada_kg') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Ancho</label>
                        <input type="text" name="ancho" value="{{ old('ancho') }}" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Fuelle</label>
                        <input type="text" name="fuelle" value="{{ old('fuelle') }}" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Espesor</label>
                        <input type="text" name="espesor" value="{{ old('espesor') }}" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Peso por Millar</label>
                        <input type="text" name="peso_millar" value="{{ old('peso_millar') }}" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Protector UV</label>
                        <select name="protector_uv" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                            <option value="NO" {{ old('protector_uv') == 'NO' ? 'selected' : '' }}>NO</option>
                            <option value="SI" {{ old('protector_uv') == 'SI' ? 'selected' : '' }}>SÍ</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Colorante</label>
                        <input type="text" name="colorante" value="{{ old('colorante', 'BLANCO') }}" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Tratamiento</label>
                        <select name="tratamiento" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                            <option value="NO" {{ old('tratamiento') == 'NO' ? 'selected' : '' }}>NO</option>
                            <option value="SI" {{ old('tratamiento') == 'SI' ? 'selected' : '' }}>SÍ</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Ancho de Bobina</label>
                        <input type="text" name="ancho_bobina" value="{{ old('ancho_bobina') }}" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                    </div>
                </div>
            </div>

            <!-- 3. MEZCLA -->
            <div class="mb-8 bg-green-50/50 p-6 rounded-2xl border border-green-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="bg-varflex-green text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">3</span>
                    Porcentaje de la Mezcla
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-gray-600 text-xs font-bold mb-1">Virgen (LDPE) %</label>
                        <input type="number" step="0.01" name="porcentaje_virgen" value="{{ old('porcentaje_virgen', 0) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-varflex-green">
                    </div>
                    <div>
                        <label class="block text-gray-600 text-xs font-bold mb-1">Transparente %</label>
                        <input type="number" step="0.01" name="porcentaje_transparente" value="{{ old('porcentaje_transparente', 0) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-varflex-green">
                    </div>
                    <div>
                        <label class="block text-gray-600 text-xs font-bold mb-1">Blanca %</label>
                        <input type="number" step="0.01" name="porcentaje_blanca" value="{{ old('porcentaje_blanca', 0) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-varflex-green">
                    </div>
                    <div>
                        <label class="block text-gray-600 text-xs font-bold mb-1">Negra %</label>
                        <input type="number" step="0.01" name="porcentaje_negra" value="{{ old('porcentaje_negra', 0) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-varflex-green">
                    </div>
                    <div>
                        <label class="block text-gray-600 text-xs font-bold mb-1">Carbonato %</label>
                        <input type="number" step="0.01" name="porcentaje_carbonato" value="{{ old('porcentaje_carbonato', 0) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-varflex-green">
                    </div>
                    <div>
                        <label class="block text-gray-600 text-xs font-bold mb-1">Colorante %</label>
                        <input type="number" step="0.01" name="porcentaje_colorante" value="{{ old('porcentaje_colorante', 0) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-varflex-green">
                    </div>
                    <div>
                        <label class="block text-gray-600 text-xs font-bold mb-1">Repasado %</label>
                        <input type="number" step="0.01" name="porcentaje_repasado" value="{{ old('porcentaje_repasado', 0) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-varflex-green">
                    </div>
                </div>
            </div>

            <!-- 4. OPERADORES -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2 border-b border-gray-200 pb-2">
                    <span class="bg-varflex-blue text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">4</span>
                    Asignación y Aprobación
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-bold mb-2 text-sm">Seleccionar Operadores (Máx. 2)</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                            @foreach($operadores as $op)
                                <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 transition has-[:checked]:border-varflex-blue has-[:checked]:bg-blue-50">
                                    <input type="checkbox" name="operadores[]" value="{{ $op->id }}" class="w-5 h-5 rounded border-gray-300 text-varflex-blue focus:ring-varflex-blue">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-semibold text-gray-800">{{ $op->nombre }} {{ $op->apellido }}</span>
                                        <span class="text-xs text-gray-500">Turno: {{ $op->turno->nombre ?? 'N/A' }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('operadores') <span class="text-red-500 text-xs mt-2 block font-bold">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2 text-sm">Aprobado Por</label>
                        <input type="text" name="aprobado_por" value="{{ old('aprobado_por', auth()->user()->name) }}" class="w-full border border-gray-300 rounded-xl px-4 py-3 bg-gray-100 text-gray-600 font-medium">
                    </div>
                </div>
            </div>

            <!-- BOTONES -->
            <div class="flex justify-end gap-4 border-t border-gray-200 pt-6 mt-8">
                <a href="{{ route('ordenes.menu') }}" class="px-8 py-3 border-2 border-gray-300 rounded-xl text-gray-700 font-bold hover:bg-gray-50 hover:border-gray-400 transition">Cancelar</a>
                <button type="submit" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-8 py-3 rounded-xl font-bold text-lg transition shadow-lg flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Generar Orden
                </button>
            </div>
        </form>
    </div>
@endsection