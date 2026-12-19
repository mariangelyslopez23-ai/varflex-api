@extends('layouts.app')

@section('title', 'Nueva Orden')
@section('header', 'Generar Orden de Producción')

@section('content')
    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-md p-8 border border-gray-100">
        <form action="{{ route('ordenes.store') }}" method="POST">
            @csrf
            
            <!-- 1. DATOS DE LA ORDEN (Cabecera) -->
            <div class="mb-8 bg-gray-50 p-6 rounded-2xl border border-gray-200 border-t-4 border-t-varflex-blue">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="bg-varflex-blue text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">1</span>
                    Datos de la Orden
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2 text-sm">Fecha</label>
                        <input type="date" name="fecha" value="{{ date('Y-m-d') }}" readonly class="w-full border border-gray-300 rounded-xl px-4 py-3 bg-gray-100 text-gray-500 cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2 text-sm">No. Orden</label>
                        <input type="text" value="{{ $proximoFolio }}" readonly class="w-full border border-gray-300 rounded-xl px-4 py-3 bg-blue-50 text-varflex-blue font-bold cursor-not-allowed">
                        <input type="hidden" name="folio" value="{{ $proximoFolio }}">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2 text-sm">No. Solicitud de Pedido</label>
                        <input type="text" value="{{ $proximaSolicitud }}" readonly class="w-full border border-gray-300 rounded-xl px-4 py-3 bg-gray-100 text-gray-500 cursor-not-allowed">
                        <input type="hidden" name="solicitud_pedido" value="{{ $proximaSolicitud }}">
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
                    <div class="md:col-span-4">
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
                    
                    <!-- Producto (2 columnas) -->
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Tipo de Producto Terminado</label>
                        <select name="tipo_producto_id" required class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-varflex-green">
                            <option value="">Seleccione un producto...</option>
                            @foreach($tipos_productos as $tipo)
                                <option value="{{ $tipo->id }}" {{ old('tipo_producto_id') == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                            @endforeach
                        </select>
                        @error('tipo_producto_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                    <!-- Cantidad de Pellets (2 columnas) -->
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Volumen Estimado De Bobinas (Kg)</label>
                        <input type="number" step="0.01" name="cantidad_programada_kg" value="{{ old('cantidad_programada_kg') }}" required class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-varflex-green font-bold text-lg">
                        @error('cantidad_programada_kg') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Largo, Ancho, Fuelle, Colorante -->
                    <div class="md:col-span-1">
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Largo</label>
                        <input type="text" name="largo" value="{{ old('largo') }}" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-varflex-green">
                    </div>
                    <div class="md:col-span-1">
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Ancho</label>
                        <input type="text" name="ancho" value="{{ old('ancho') }}" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-varflex-green">
                    </div>
                    <div class="md:col-span-1">
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Fuelle</label>
                        <input type="text" name="fuelle" value="{{ old('fuelle') }}" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-varflex-green">
                    </div>
                    <div class="md:col-span-1">
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Colorante</label>
                        <select name="colorante" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-varflex-green">
                            <option value="BLANCO" {{ old('colorante') == 'BLANCO' ? 'selected' : '' }}>Blanco</option>
                            <option value="NEGRO" {{ old('colorante') == 'NEGRO' ? 'selected' : '' }}>Negro</option>
                            <option value="ROJO" {{ old('colorante') == 'ROJO' ? 'selected' : '' }}>Rojo</option>
                            <option value="GRIS" {{ old('colorante') == 'GRIS' ? 'selected' : '' }}>Gris</option>
                        </select>
                    </div>

                    <!-- Espesor, Protector UV, Peso por Millar (3 campos de 1 columna + 1 espacio) -->
                    <div class="md:col-span-1">
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Espesor</label>
                        <input type="text" name="espesor" value="{{ old('espesor') }}" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                    </div>
                    <div class="md:col-span-1">
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Protector UV</label>
                        <select name="protector_uv" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                            <option value="NO" {{ old('protector_uv') == 'NO' ? 'selected' : '' }}>NO</option>
                            <option value="SI" {{ old('protector_uv') == 'SI' ? 'selected' : '' }}>SÍ</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Peso por Millar</label>
                        <input type="text" name="peso_millar" value="{{ old('peso_millar') }}" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                    </div>

                    <!-- Tratamiento y Densidad -->
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Tratamiento</label>
                        <select name="tratamiento" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                            <option value="NO" {{ old('tratamiento') == 'NO' ? 'selected' : '' }}>NO</option>
                            <option value="SI" {{ old('tratamiento') == 'SI' ? 'selected' : '' }}>SÍ</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-medium mb-2 text-sm">Densidad a Aplicar (%)</label>
                        <input type="text" name="densidad_aplicar" value="{{ old('densidad_aplicar') }}" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-varflex-green">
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
                        <label class="block text-gray-600 text-xs font-bold mb-1">Virgen Lineal (LLD) %</label>
                        <input type="number" step="0.01" name="porcentaje_virgen_lineal" value="{{ old('porcentaje_virgen_lineal', 0) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-varflex-green">
                    </div>
                    <div>
                        <label class="block text-gray-600 text-xs font-bold mb-1">Colorante</label>
                        <select name="colorante_mezcla" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-varflex-green">
                            <option value="Blanco" {{ old('colorante_mezcla') == 'Blanco' ? 'selected' : '' }}>Blanco</option>
                            <option value="Negro" {{ old('colorante_mezcla') == 'Negro' ? 'selected' : '' }}>Negro</option>
                            <option value="Rojo" {{ old('colorante_mezcla') == 'Rojo' ? 'selected' : '' }}>Rojo</option>
                            <option value="Gris" {{ old('colorante_mezcla') == 'Gris' ? 'selected' : '' }}>Gris</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-600 text-xs font-bold mb-1">% de Colorante</label>
                        <input type="number" step="0.01" name="porcentaje_colorante" value="{{ old('porcentaje_colorante', 0) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-varflex-green">
                    </div>
                </div>
            </div>

            <!-- 4. APROBACIÓN -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2 border-b border-gray-200 pb-2">
                    <span class="bg-varflex-blue text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">4</span>
                    Aprobación de Orden
                </h3>
                <div class="max-w-md mx-auto">
                    <label class="block text-gray-700 font-bold mb-2 text-sm text-center">Firma (Aprobado Por)</label>
                    <input type="text" name="aprobado_por" value="{{ old('aprobado_por', auth()->user()->name) }}" class="w-full border border-gray-300 rounded-xl px-4 py-3 bg-gray-50 text-gray-800 font-bold text-center text-lg shadow-inner">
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