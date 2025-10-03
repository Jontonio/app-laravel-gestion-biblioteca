
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <wireui:scripts />
    @stack('styles')
    <script src="//unpkg.com/alpinejs" defer></script>

</head>
<body>
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar (FIJO - NO se recarga) -->
        @auth
            <x-layouts.sidebar />
        @endauth

        <!-- Área de contenido (DINÁMICO - se actualiza con wire:navigate) -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top navbar (opcional) -->
            <header class="bg-white shadow-sm z-10">
                <div class="flex items-center justify-between px-6 py-4">

                    <h2 class="text-xl font-semibold text-gray-800">
                        @yield('title', 'Dashboard')
                    </h2>

                    <!-- Usuario -->
                    @auth
                         <x-dropdown align="right">
                            <x-slot name="trigger">
                                <button class="flex items-center text-sm focus:outline-none">

                                    <span class="ml-2">{{Auth::user()->name}}</span>
                                    <x-icon name="chevron-down" class="w-4 h-4 ml-1" />
                                </button>
                            </x-slot>
                            <x-dropdown.item icon="user" label="Perfil" href="#" />
                            <x-dropdown.item separator />
                            <x-dropdown.item icon="arrow-right-on-rectangle" label="Cerrar sesión">
                                <form method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left">Cerrar sesión</button>
                                </form>
                            </x-dropdown.item>
                        </x-dropdown>
                    @endauth
                </div>
            </header>

            <!-- Main content (aquí se renderiza el contenido dinámico) -->
            <main class="flex-1 overflow-y-auto p-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts

    <!-- WireUI Notifications -->
    <wireui:notifications />

    <!-- Scripts adicionales -->
    @stack('scripts')
</body>
</html>

