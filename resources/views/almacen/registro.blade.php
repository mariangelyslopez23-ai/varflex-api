@extends('layouts.app')

@section('title', 'Registro de Materia Prima')
@section('header', 'Registro de Materia Prima')

@section('content')
    <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-md p-8 border border-gray-100">
        
        <form action="{{ route('almacen.registro.store') }}" method="POST">
            @csrf
            
            <!-- 1. DATOS DEL LOTE -->
            <div class="mb-8 bg-gray-50 p-6 rounded-2xl border border-gray-200 border-t-4 border-t-varflex-blue">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="bg-varflex-blue text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">1</span>
                    Datos del Lote
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-gray-700 font-bold mb-1 text-xs uppercase">No. Lote (Autogenerado)</label>
                        <input type="text" value="{{ $proximoLote }}" readonly class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-blue-50 text-varflex-blue font-bold cursor-not-allowed text-sm">
                        <input type="hidden" name="lote" value="{{ $proximoLote }}">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-bold mb-1 text-xs uppercase">Fecha de Recepción</label>
                        <input type="date" name="fecha_recepcion" value="{{ old('fecha_recepcion', date('Y-m-d')) }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-varflex-green text-sm">
                    </div>
                </div>
            </div>

            <!-- 2. ESPECIFICACIONES DEL MATERIAL -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2 border-b border-gray-200 pb-2">
                    <span class="bg-varflex-blue text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">2</span>
                    Especificaciones del Material
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1 text-xs uppercase">Tipo de Material</label>
                        <select name="tipo_filtro" id="tipo_filtro" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-varflex-green text-sm" onchange="filtrarCodigos()">
                            <option value="">Todos...</option>
                            @foreach($tipos as $tipo)
                                <option value="{{ $tipo }}">{{ $tipo }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-1 text-xs uppercase">Marca</label>
                        <select name="marca_filtro" id="marca_filtro" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-varflex-green text-sm" onchange="filtrarCodigos()">
                            <option value="">Seleccione...</option>
                            @foreach($marcas as $marca)
                                <option value="{{ $marca }}">{{ $marca }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-medium mb-1 text-xs uppercase">Código del Material</label>
                        <select name="material_id" id="material_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-varflex-green text-sm font-bold">
                            <option value="">Seleccione...</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- 3. RECEPCIÓN -->
            <div class="mb-8 bg-green-50/50 p-6 rounded-2xl border border-green-200">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="bg-varflex-green text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">3</span>
                    Datos de Recepción
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1 text-xs uppercase">Cantidad (Kg)</label>
                        <input type="number" step="0.01" name="cantidad_kg" value="{{ old('cantidad_kg') }}" required placeholder="Ej: 1500.50" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-varflex-green font-bold text-lg">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-1 text-xs uppercase">Proveedor</label>
                        <input type="text" name="proveedor" value="{{ old('proveedor') }}" placeholder="Ej: Braskem" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-varflex-green text-sm">
                    </div>
                </div>
            </div>

            <!-- BOTONES -->
            <div class="flex justify-end gap-3 border-t border-gray-200 pt-5 mt-4">
                <a href="{{ route('almacen.menu') }}" class="px-5 py-2 border-2 border-gray-300 rounded-lg text-gray-700 font-bold hover:bg-gray-50 transition text-sm">Cancelar</a>
                <button type="submit" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-6 py-2 rounded-lg font-bold transition shadow-md flex items-center gap-2 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Guardar Entrada
                </button>
            </div>
        </form>
    </div>

    <!-- SCRIPT PARA FILTRADO DINÁMICO -->
    <script>
        const todosLosMateriales = @json($materiales);
        
        function filtrarCodigos() {
            const marcaSeleccionada = document.getElementById('marca_filtro').value;
            const tipoSeleccionado = document.getElementById('tipo_filtro').value;
            const selectMaterial = document.getElementById('material_id');
            
            selectMaterial.innerHTML = '<option value="">Seleccione...</option>';
            
            const filtrados = todosLosMateriales.filter(mat => {
                const coincideMarca = marcaSeleccionada === '' || mat.marca === marcaSeleccionada;
                const coincideTipo = tipoSeleccionado === '' || mat.tipo === tipoSeleccionado;
                return coincideMarca && coincideTipo;
            });
            
            filtrados.forEach(mat => {
                const option = document.createElement('option');
                option.value = mat.id;
                option.textContent = `${mat.codigo} - ${mat.nombre}`;
                selectMaterial.appendChild(option);
            });
        }
        
        window.onload = function() {
            filtrarCodigos();
        };
    </script>
@endsection