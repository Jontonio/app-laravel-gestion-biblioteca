<main>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
            <h2 class="text-2xl font-bold mb-6 text-center">Iniciar Sesión</h2>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-4">
                    <x-input
                        label="Correo Electrónico"
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        required
                    />
                </div>

                <div class="mb-4">
                    <x-input
                        label="Contraseña"
                        type="password"
                        name="password"
                        id="password"
                        required
                    />
                </div>

                <div class="mb-6 flex items-center">
                    <input
                        type="checkbox"
                        name="remember"
                        id="remember"
                        class="mr-2 h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                    >
                    <label for="remember" class="text-gray-700 text-sm">Recordarme</label>
                </div>

                <button
                    type="submit"
                    class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition duration-300 font-medium"
                >
                    Iniciar Sesión
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-600 text-sm">
                    ¿No tienes cuenta?
                    <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-700 font-medium">
                        Regístrate aquí
                    </a>
                </p>
            </div>
        </div>
    </div>
</main>
