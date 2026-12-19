@extends('layouts.app')

@section('title', 'Nuevo Operador')
@section('header', 'Registrar Operadores')

@section('content')
    <div class="max-w-2xl mx-auto">
        
        <!-- Botón Volver Atrás -->
        <div class="mb-6">
            <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 bg-white hover:bg-gray-100 text-varflex-blue border-2 border-varflex-blue px-4 py-2 rounded-xl font-bold transition shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver atrás
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-8">
            <form action="{{ route('operadores.store') }}" method="POST" id="formOperadores" novalidate>
                @csrf

                <div id="contenedor-operadores" class="space-y-5 mb-6">
                    <!-- El primer operador se genera con JS -->
                </div>

                <div class="flex justify-start mb-8">
                    <button type="button" onclick="agregarOperador()" class="inline-flex items-center gap-2 bg-varflex-green hover:bg-varflex-green-dark text-white px-4 py-2 rounded-xl font-bold transition shadow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Agregar otro operador
                    </button>
                </div>

                <div class="flex justify-end gap-3 border-t border-gray-200 pt-6">
                    <a href="{{ route('operadores.index') }}" class="px-6 py-2 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition">Cancelar</a>
                    <button type="submit" id="btnSubmit" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-6 py-2 rounded-xl font-semibold transition shadow">Guardar Operadores</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Validación en tiempo real y manejo dinámico -->
    <script>
        let contadorOperadores = 0;

        const reglas = {
            nombre: {
                validar: (v) => v.trim().length >= 2,
                mensaje: 'El nombre debe tener al menos 2 caracteres.'
            },
            apellido: {
                validar: (v) => v.trim().length >= 2,
                mensaje: 'El apellido debe tener al menos 2 caracteres.'
            },
            cedula: {
                validar: (v) => /^\d{6,10}$/.test(v.trim()),
                mensaje: 'La cédula debe tener entre 6 y 10 dígitos numéricos.'
            },
            telefono: {
                validar: (v) => v.trim() === '' || /^\d{10,12}$/.test(v.trim()),
                mensaje: 'El teléfono debe tener entre 10 y 12 dígitos numéricos.'
            }
        };

        function agregarOperador() {
            contadorOperadores++;
            const index = contadorOperadores;

            const html = `
                <div class="operador-item border border-gray-200 rounded-2xl p-5 bg-gray-50" id="operador-${index}">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold text-gray-800">Operador #${index}</h3>
                        ${index > 1 ? `
                        <button type="button" onclick="eliminarOperador(${index})" class="text-red-500 hover:text-red-700 p-2" title="Eliminar operador">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                        ` : ''}
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Nombre</label>
                            <input type="text" name="operadores[${index}][nombre]" id="nombre-${index}" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent transition-colors">
                            <p class="text-red-500 text-xs mt-1 hidden" id="error-nombre-${index}"></p>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Apellido</label>
                            <input type="text" name="operadores[${index}][apellido]" id="apellido-${index}" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent transition-colors">
                            <p class="text-red-500 text-xs mt-1 hidden" id="error-apellido-${index}"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Cédula</label>
                            <input type="text" name="operadores[${index}][cedula]" id="cedula-${index}" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent transition-colors">
                            <p class="text-red-500 text-xs mt-1 hidden" id="error-cedula-${index}"></p>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Teléfono (Opcional)</label>
                            <input type="text" name="operadores[${index}][telefono]" id="telefono-${index}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent transition-colors">
                            <p class="text-red-500 text-xs mt-1 hidden" id="error-telefono-${index}"></p>
                        </div>
                    </div>
                </div>
            `;

            document.getElementById('contenedor-operadores').insertAdjacentHTML('beforeend', html);
            adjuntarValidaciones(index);
        }

        function eliminarOperador(index) {
            const item = document.getElementById(`operador-${index}`);
            if (item) item.remove();
        }

        function adjuntarValidaciones(index) {
            ['nombre', 'apellido', 'cedula', 'telefono'].forEach(campo => {
                const input = document.getElementById(`${campo}-${index}`);
                if (!input) return;

                const validar = () => {
                    const regla = reglas[campo];
                    const valor = input.value;
                    const errorEl = document.getElementById(`error-${campo}-${index}`);
                    const esValido = regla.validar(valor);

                    if (esValido) {
                        input.classList.remove('border-red-500', 'ring-red-300');
                        input.classList.add('border-green-500', 'ring-green-200');
                        if (errorEl) errorEl.classList.add('hidden');
                    } else {
                        input.classList.remove('border-green-500', 'ring-green-200');
                        input.classList.add('border-red-500', 'ring-red-300');
                        if (errorEl) {
                            errorEl.textContent = regla.mensaje;
                            errorEl.classList.remove('hidden');
                        }
                    }
                    return esValido;
                };

                input.addEventListener('blur', validar);
                input.addEventListener('input', validar);
            });
        }

        function validarTodo() {
            let todoValido = true;
            document.querySelectorAll('.operador-item').forEach(item => {
                const id = item.id.replace('operador-', '');
                ['nombre', 'apellido', 'cedula', 'telefono'].forEach(campo => {
                    const input = document.getElementById(`${campo}-${id}`);
                    if (!input) return;
                    const regla = reglas[campo];
                    if (!regla.validar(input.value)) {
                        todoValido = false;
                    }
                });
            });
            return todoValido;
        }

        document.getElementById('formOperadores').addEventListener('submit', function(e) {
            if (!validarTodo()) {
                e.preventDefault();
                const primerError = document.querySelector('.border-red-500');
                if (primerError) primerError.focus();
            }
        });

        window.onload = function() {
            agregarOperador();
        };
    </script>
@endsection