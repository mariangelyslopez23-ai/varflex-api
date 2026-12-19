@extends('layouts.app')

@section('title', 'Nuevo Usuario')
@section('header', 'Registrar Nuevo Usuario')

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
            <form action="{{ route('users.store') }}" method="POST" id="formUsuario" novalidate>
                @csrf
                
                <!-- Cédula y Nombre -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Cédula</label>
                        <input type="text" name="cedula" id="cedula" value="{{ old('cedula') }}" required
                               class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent transition-colors">
                        <p class="text-red-500 text-xs mt-1 hidden" id="error-cedula"></p>
                        @error('cedula') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Nombre</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                               class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent transition-colors">
                        <p class="text-red-500 text-xs mt-1 hidden" id="error-name"></p>
                        @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Apellido y Correo -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Apellido</label>
                        <input type="text" name="apellido" id="apellido" value="{{ old('apellido') }}" required
                               class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent transition-colors">
                        <p class="text-red-500 text-xs mt-1 hidden" id="error-apellido"></p>
                        @error('apellido') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Correo Electrónico</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                               class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent transition-colors">
                        <p class="text-red-500 text-xs mt-1 hidden" id="error-email"></p>
                        @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Teléfono y Contraseña -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Teléfono</label>
                        <input type="tel" name="telefono" id="telefono" value="{{ old('telefono') }}" required
                               class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent transition-colors">
                        <p class="text-red-500 text-xs mt-1 hidden" id="error-telefono"></p>
                        @error('telefono') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Contraseña</label>
                        <input type="password" name="password" id="password" required minlength="6"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent transition-colors">
                        <p class="text-red-500 text-xs mt-1 hidden" id="error-password"></p>
                        <p class="text-gray-400 text-xs mt-1">Mínimo 6 caracteres.</p>
                        @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Rol -->
                <div class="mb-8">
                    <label class="block text-gray-700 font-medium mb-2">Rol del Usuario</label>
                    <select name="role" id="role" required class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-varflex-green focus:border-transparent transition-colors">
                        <option value="">Seleccione un rol...</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-red-500 text-xs mt-1 hidden" id="error-role"></p>
                    @error('role') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('users.index') }}" class="px-6 py-2 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition">Cancelar</a>
                    <button type="submit" id="btnSubmit" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-6 py-2 rounded-xl font-semibold transition shadow">Guardar Usuario</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Validación en tiempo real -->
    <script>
        // Definir reglas de validación por campo
        const reglas = {
            cedula: {
                validar: (v) => /^\d{6,10}$/.test(v.trim()),
                mensaje: 'La cédula debe tener entre 6 y 10 dígitos numéricos.'
            },
            name: {
                validar: (v) => v.trim().length >= 2,
                mensaje: 'El nombre debe tener al menos 2 caracteres.'
            },
            apellido: {
                validar: (v) => v.trim().length >= 2,
                mensaje: 'El apellido debe tener al menos 2 caracteres.'
            },
            email: {
                validar: (v) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()),
                mensaje: 'Ingrese un correo electrónico válido.'
            },
            telefono: {
                validar: (v) => /^\d{10,12}$/.test(v.trim()),
                mensaje: 'El teléfono debe tener entre 10 y 12 dígitos numéricos.'
            },
            password: {
                validar: (v) => v.length >= 6,
                mensaje: 'La contraseña debe tener al menos 6 caracteres.'
            },
            role: {
                validar: (v) => v !== '',
                mensaje: 'Debe seleccionar un rol.'
            }
        };

        // Validar un campo individual
        function validarCampo(input) {
            const nombre = input.id;
            const regla = reglas[nombre];
            if (!regla) return true;

            const valor = input.value;
            const errorEl = document.getElementById('error-' + nombre);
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
        }

        // Validar todos los campos
        function validarTodo() {
            let todoValido = true;
            Object.keys(reglas).forEach(campo => {
                const input = document.getElementById(campo);
                if (input && !validarCampo(input)) {
                    todoValido = false;
                }
            });
            return todoValido;
        }

        // Aplicar validación en tiempo real a cada input
        document.querySelectorAll('#formUsuario input, #formUsuario select').forEach(input => {
            if (!reglas[input.id]) return;
            
            // Validar al salir del campo (blur)
            input.addEventListener('blur', () => validarCampo(input));
            
            // Validar al escribir (input)
            input.addEventListener('input', () => validarCampo(input));
            
            // Validar al cambiar (para selects)
            input.addEventListener('change', () => validarCampo(input));
        });

        // Validar antes de enviar el formulario
        document.getElementById('formUsuario').addEventListener('submit', function(e) {
            if (!validarTodo()) {
                e.preventDefault();
                // Enfocar el primer campo con error
                const primerError = document.querySelector('.border-red-500');
                if (primerError) primerError.focus();
            }
        });

        // Botón de submit deshabilitado hasta que todo sea válido (opcional)
        // Se puede activar solo si todos los campos son válidos
        function actualizarBotonSubmit() {
            const btn = document.getElementById('btnSubmit');
            const todoValido = validarTodo();
            btn.disabled = !todoValido;
            btn.classList.toggle('opacity-50', !todoValido);
            btn.classList.toggle('cursor-not-allowed', !todoValido);
        }

        // Llamar a la función al cargar y en cada cambio
        document.querySelectorAll('#formUsuario input, #formUsuario select').forEach(input => {
            input.addEventListener('input', actualizarBotonSubmit);
            input.addEventListener('change', actualizarBotonSubmit);
        });
    </script>
@endsection