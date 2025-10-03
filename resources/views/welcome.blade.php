<x-layouts.base>
    <div class="min-h-screen bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
        <div class="text-center">
            <h1 class="text-5xl font-bold text-white mb-6">Bienvenido a MiApp</h1>
            <p class="text-xl text-white/90 mb-8">Sistema de gestión bibliotecaria</p>

            <div class="flex gap-4 justify-center">
                @auth
                    <a href="{{route('admin.dashboard.index')}}" wire:navigate>
                        <x-button xl white label="Ir al Dashboard" />
                    </a>
                @else
                    <a>
                        <x-button href="{{route('login')}}" xl white label="Iniciar sesión" />
                    </a>
                    <a>
                        <x-button href="{{route('register')}}" xl outline white label="Registrarse" />
                    </a>
                @endauth
            </div>
        </div>
    </div>
</x-layouts.base>
