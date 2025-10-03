<main>
        <div class="min-h-screen flex items-center justify-center bg-gray-100">
            <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
                <h2 class="text-2xl font-bold mb-6 text-center">Crear Cuenta</h2>

                {{-- @if ($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif --}}

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-4">
                        <x-input
                            label="Nombre Completo"
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name') }}"
                            placeholder="Juan Pérez"
                            required
                        />
                    </div>

                    <div class="mb-4">
                        <x-input
                            label="Correo Electrónico"
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            placeholder="tu@email.com"
                            required
                        />
                    </div>

                    <div class="mb-4">
                        <x-input
                            label="Contraseña"
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Mínimo 6 caracteres"
                            required
                        />
                        <p class="text-gray-500 text-xs mt-1">La contraseña debe tener al menos 6 caracteres</p>
                    </div>

                    <div class="mb-6">
                        <x-input
                            label="Confirmar Contraseña"
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            placeholder="Repite tu contraseña"
                            required
                        />
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition duration-300 font-medium"
                    >
                        Registrarse
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-gray-600 text-sm">
                        ¿Ya tienes cuenta?
                        <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-700 font-medium">
                            Inicia sesión aquí
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </main>
