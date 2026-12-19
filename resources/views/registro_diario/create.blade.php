@extends('layouts.app')

@section('title', 'Registro Diario')
@section('header', 'Registro Diario - Operador')

@section('content')
    <div class="max-w-7xl mx-auto pb-10">
        
        <form action="{{ route('registro_diario.store', $orden) }}" method="POST" id="formRegistro">
            @csrf

            <!-- CABECERA ORDEN -->
            <div class="mb-8 bg-white p-6 rounded-2xl shadow-sm border-t-8 border-t-varflex-green">
                <h3 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-8 h-8 text-varflex-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Orden: <span class="text-varflex-blue">{{ $orden->folio }}</span>
                </h3>
                
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    <div class="bg-blue-50 p-3 rounded-xl border border-blue-100">
                        <p class="text-xs text-gray-500 font-bold uppercase">Turno</p>
                        <select name="turno" required class="w-full bg-transparent border-none font-bold text-gray-800 text-lg p-0 focus:ring-0">
                            <option value="Diurno" {{ ($reporte->turno ?? '') == 'Diurno' ? 'selected' : '' }}>Diurno</option>
                            <option value="Nocturno" {{ ($reporte->turno ?? '') == 'Nocturno' ? 'selected' : '' }}>Nocturno</option>
                        </select>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-xl border border-blue-100">
                        <p class="text-xs text-gray-500 font-bold uppercase">Operador</p>
                        <select name="operador_nombre" required class="w-full bg-transparent border-none font-bold text-gray-800 text-sm p-0 focus:ring-0">
                            @foreach($operadores as $op)
                                <option value="{{ $op->nombre }} {{ $op->apellido }}">{{ $op->nombre }} {{ $op->apellido }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-xl border border-blue-100">
                        <p class="text-xs text-gray-500 font-bold uppercase">Máquina</p>
                        <p class="font-bold text-gray-800 text-lg">{{ $orden->maquina->nombre ?? 'N/A' }}</p>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-xl border border-blue-100">
                        <p class="text-xs text-gray-500 font-bold uppercase">Producto</p>
                        <p class="font-bold text-gray-800 text-sm truncate">{{ $orden->tipoProducto->nombre ?? 'N/A' }}</p>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-xl border border-blue-100">
                        <p class="text-xs text-gray-500 font-bold uppercase">Horas Efectivas</p>
                        <input type="number" step="0.01" name="horas_efectivas" id="horas_efectivas" value="{{ $reporte->horas_efectivas ?? 8 }}" class="w-full bg-transparent border-none font-bold text-varflex-blue text-lg p-0 focus:ring-0" oninput="calcularTodo()">
                    </div>
                </div>
            </div>

            <!-- CONSUMO DE MATERIALES -->
            <div class="bg-orange-50/50 p-6 rounded-2xl border border-orange-100 mb-8 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                        <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        Consumo de Materia Prima
                    </h3>
                    <button type="button" onclick="agregarFila()" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl font-bold transition shadow flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Agregar Turno/Hora
                    </button>
                </div>

                <div id="contenedor-filas" class="space-y-4"></div>

                <div class="mt-6 bg-white p-4 rounded-xl border-2 border-orange-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex justify-between items-center bg-orange-100 p-4 rounded-lg">
                            <span class="font-bold text-orange-800">Total Agregado a Mezcladora:</span>
                            <span class="text-2xl font-black text-orange-900" id="total-mezcladora">0.00 Kg</span>
                        </div>
                        <div class="flex justify-between items-center bg-red-100 p-4 rounded-lg">
                            <span class="font-bold text-red-800">Total Agregado a Extrusora:</span>
                            <span class="text-2xl font-black text-red-900" id="total-extrusora">0.00 Kg</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PRODUCCIÓN DE BOBINAS -->
            <div class="bg-green-50/50 p-6 rounded-2xl border border-green-100 mb-8 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Producción de Bobinas (Kg)
                    </h3>
                    <button type="button" onclick="agregarBobina()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl font-bold transition shadow flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Agregar Bobina
                    </button>
                </div>

                <div id="contenedor-bobinas" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4"></div>

                <div class="mt-6 pt-4 border-t border-green-200 flex justify-end items-center gap-4 bg-white p-4 rounded-xl">
                    <span class="text-lg font-bold text-gray-700">Total Producido:</span>
                    <span class="text-4xl font-black text-green-600" id="total-bobinas">0.00 Kg</span>
                    <input type="hidden" name="total_bobinas" id="input-total-bobinas" value="0">
                </div>
            </div>

            <!-- RESUMEN FINAL (MERMA) -->
            <div class="bg-gradient-to-r from-red-50 to-orange-50 p-6 rounded-2xl border-2 border-red-200 mb-8 shadow-sm">
                <h3 class="text-xl font-bold text-red-800 mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                    Resumen Final del Turno
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white p-5 rounded-xl shadow-sm border border-red-200">
                        <p class="text-sm text-gray-500 font-bold mb-1">Merma del Proceso</p>
                        <p class="text-3xl font-black text-red-600" id="merma-kg">0.00 Kg</p>
                        <p class="text-xs text-gray-400 mt-1">(Extrusora - Bobinas)</p>
                    </div>
                    <div class="bg-white p-5 rounded-xl shadow-sm border border-red-200">
                        <p class="text-sm text-gray-500 font-bold mb-1">% de Merma</p>
                        <p class="text-3xl font-black text-red-600" id="merma-porcentaje">0.00 %</p>
                        <p class="text-xs text-gray-400 mt-1" id="merma-alerta">Calculando...</p>
                    </div>
                    <div class="bg-white p-5 rounded-xl shadow-sm border border-blue-200">
                        <p class="text-sm text-gray-500 font-bold mb-1">Rendimiento</p>
                        <p class="text-3xl font-black text-blue-600" id="rendimiento">0.00 Kg/h</p>
                        <p class="text-xs text-gray-400 mt-1">Basado en horas efectivas</p>
                    </div>
                </div>
            </div>

            <!-- BOTONES -->
            <div class="flex justify-end gap-4 border-t border-gray-200 pt-6 mt-8">
                <a href="{{ route('ordenes.index') }}" class="px-6 py-3 border-2 border-gray-300 rounded-xl text-gray-700 font-bold hover:bg-gray-50 transition">Cancelar</a>
                <button type="submit" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-8 py-3 rounded-xl font-bold text-lg transition shadow-lg flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Guardar Registro
                </button>
            </div>
        </form>
    </div>

    <!-- JAVASCRIPT UNIFICADO -->
    <script>
        const materiales = @json($materiales);
        let contadorFilas = 0;
        let contadorBobinas = 0;

        function agregarFila() {
            contadorFilas++;
            
            let opcionesBaja = '<option value="">Seleccione...</option>';
            let opcionesLineal = '<option value="">Seleccione...</option>';
            let opcionesColorante = '<option value="">Seleccione...</option>';
            
            materiales.forEach(mat => {
                const stock = Number(mat.stock_disponible ?? 0).toFixed(0);
                const opcion = `<option value="${mat.id}">${mat.codigo} - ${mat.marca} (Stock: ${stock} Kg)</option>`;
                if (mat.tipo === 'Baja') opcionesBaja += opcion;
                if (mat.tipo === 'Lineal') opcionesLineal += opcion;
                if (mat.tipo === 'Colorante' || mat.tipo === 'Otro') opcionesColorante += opcion;
            });
            
            const html = `
                <div class="bg-white p-4 rounded-xl shadow-sm border border-orange-200 fila-material" id="fila-${contadorFilas}">
                    <div class="flex justify-between items-center mb-3">
                        <span class="bg-orange-100 text-orange-800 font-bold px-3 py-1 rounded-lg">Registro #${contadorFilas}</span>
                        <button type="button" onclick="eliminarFila(${contadorFilas})" class="text-red-400 hover:text-red-600 p-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div class="bg-blue-50 p-3 rounded-lg">
                            <label class="block text-xs font-bold text-blue-800 mb-1">Polietileno Baja</label>
                            <select name="filas[${contadorFilas}][material_baja_id]" class="w-full p-2 border border-blue-300 rounded text-sm mb-2">
                                ${opcionesBaja}
                            </select>
                            <input type="number" step="0.01" name="filas[${contadorFilas}][baja_kg]" placeholder="Kg" class="w-full p-2 border border-blue-300 rounded font-bold" oninput="calcularTodo()">
                        </div>
                        <div class="bg-green-50 p-3 rounded-lg">
                            <label class="block text-xs font-bold text-green-800 mb-1">Polietileno Lineal</label>
                            <select name="filas[${contadorFilas}][material_lineal_id]" class="w-full p-2 border border-green-300 rounded text-sm mb-2">
                                ${opcionesLineal}
                            </select>
                            <input type="number" step="0.01" name="filas[${contadorFilas}][lineal_kg]" placeholder="Kg" class="w-full p-2 border border-green-300 rounded font-bold" oninput="calcularTodo()">
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg">
                            <label class="block text-xs font-bold text-purple-800 mb-1">Colorante</label>
                            <select name="filas[${contadorFilas}][material_colorante_id]" class="w-full p-2 border border-purple-300 rounded text-sm mb-2">
                                ${opcionesColorante}
                            </select>
                            <input type="number" step="0.01" name="filas[${contadorFilas}][colorante_kg]" placeholder="Kg" class="w-full p-2 border border-purple-300 rounded font-bold" oninput="calcularTodo()">
                        </div>
                        <div class="bg-red-50 p-3 rounded-lg">
                            <label class="block text-xs font-bold text-red-800 mb-1">Kg a Extrusora</label>
                            <input type="number" step="0.01" name="filas[${contadorFilas}][extrusora_kg]" placeholder="Kg" class="w-full p-2 border border-red-300 rounded font-bold text-red-800 mt-7" oninput="calcularTodo()">
                        </div>
                    </div>
                </div>
            `;
            document.getElementById('contenedor-filas').insertAdjacentHTML('beforeend', html);
            calcularTodo();
        }

        function eliminarFila(id) {
            const fila = document.getElementById(`fila-${id}`);
            if (fila) fila.remove();
            calcularTodo();
        }

        function agregarBobina() {
            contadorBobinas++;
            const html = `
                <div class="flex items-center gap-3 bg-white p-3 rounded-xl shadow-sm border border-green-200 bobina-item" id="bobina-${contadorBobinas}">
                    <span class="font-bold text-gray-500 w-8 bg-gray-100 text-center rounded py-1">#${contadorBobinas}</span>
                    <input type="number" step="0.01" name="bobinas[${contadorBobinas}][peso]" placeholder="Kg" class="flex-1 p-2 border-b-2 border-gray-300 focus:border-green-500 focus:outline-none text-lg font-bold" oninput="calcularTodo()">
                    <button type="button" onclick="eliminarBobina(${contadorBobinas})" class="text-red-400 hover:text-red-600 p-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </div>
            `;
            document.getElementById('contenedor-bobinas').insertAdjacentHTML('beforeend', html);
            calcularTodo();
        }

        function eliminarBobina(id) {
            const bobina = document.getElementById(`bobina-${id}`);
            if (bobina) bobina.remove();
            calcularTodo();
        }

        function calcularTodo() {
            let totalMezcladora = 0;
            let totalExtrusora = 0;
            let totalBobinas = 0;
            let horas = parseFloat(document.getElementById('horas_efectivas').value) || 0;

            document.querySelectorAll('.fila-material').forEach(fila => {
                const inputs = fila.querySelectorAll('input[type="number"]');
                const baja = parseFloat(inputs[0].value) || 0;
                const lineal = parseFloat(inputs[1].value) || 0;
                const colorante = parseFloat(inputs[2].value) || 0;
                const extrusora = parseFloat(inputs[3].value) || 0;

                totalMezcladora += (baja + lineal + colorante);
                totalExtrusora += extrusora;
            });

            document.querySelectorAll('.bobina-item input').forEach(input => {
                totalBobinas += parseFloat(input.value) || 0;
            });

            document.getElementById('total-mezcladora').innerText = totalMezcladora.toFixed(2) + ' Kg';
            document.getElementById('total-extrusora').innerText = totalExtrusora.toFixed(2) + ' Kg';
            document.getElementById('total-bobinas').innerText = totalBobinas.toFixed(2) + ' Kg';
            document.getElementById('input-total-bobinas').value = totalBobinas.toFixed(2);

            const mermaKg = totalExtrusora - totalBobinas;
            const mermaPorcentaje = totalExtrusora > 0 ? (mermaKg / totalExtrusora) * 100 : 0;
            
            document.getElementById('merma-kg').innerText = mermaKg.toFixed(2) + ' Kg';
            document.getElementById('merma-porcentaje').innerText = mermaPorcentaje.toFixed(2) + ' %';
            
            const alerta = document.getElementById('merma-alerta');
            if (mermaPorcentaje > 5) {
                alerta.innerText = '⚠️ Por encima del estándar';
                alerta.className = 'text-xs text-red-500 font-bold mt-1';
            } else {
                alerta.innerText = '✅ Dentro del estándar';
                alerta.className = 'text-xs text-green-500 font-bold mt-1';
            }

            const rendimiento = horas > 0 ? (totalBobinas / horas) : 0;
            document.getElementById('rendimiento').innerText = rendimiento.toFixed(2) + ' Kg/h';
        }

        window.onload = function() {
            agregarFila();
            agregarBobina();
        };
    </script>
@endsection