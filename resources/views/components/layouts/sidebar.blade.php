<!-- Sidebar -->
<aside class="w-64 h-screen bg-gradient-to-b from-gray-900 to-gray-800 text-gray-100 flex flex-col shadow-xl rounded-r-2xl">
    <!-- Logo -->
    <div class="h-16 flex items-center justify-center border-b border-gray-700">
        <span class="text-2xl font-extrabold tracking-wide text-indigo-400">Admin Biblioteca</span>
    </div>

    <!-- Items del menú -->
    <nav class="flex-1 px-3 py-6 space-y-2">
        <!-- Dashboard -->
        <a href="{{route('admin.dashboard.index')}}"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('admin.dashboard.*') ? 'bg-indigo-600 text-white' : 'hover:bg-indigo-600 hover:text-white' }}">
            <x-icon name="home" class="w-5 h-5 mr-3
                {{ request()->routeIs('admin.dashboard.*') ? 'text-white' : 'text-indigo-400 group-hover:text-white' }}" />
            <span class="font-medium">Dashboard</span>
        </a>

        <!-- Libros -->
        <a href="{{ route('admin.libros.index') }}"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('admin.libros.*') ? 'bg-indigo-600 text-white' : 'hover:bg-indigo-600 hover:text-white' }}">
            <x-icon name="book-open" class="w-5 h-5 mr-3
                {{ request()->routeIs('admin.libros.*') ? 'text-white' : 'text-indigo-400 group-hover:text-white' }}" />
            <span class="font-medium">Libros</span>
        </a>

        <!-- Usuarios -->
        <a href="{{route('admin.usuarios.index')}}"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('admin.usuarios.*') ? 'bg-indigo-600 text-white' : 'hover:bg-indigo-600 hover:text-white' }}">
            <x-icon name="users" class="w-5 h-5 mr-3
                {{ request()->routeIs('admin.usuarios.*') ? 'text-white' : 'text-indigo-400 group-hover:text-white' }}" />
            <span class="font-medium">Usuarios</span>
        </a>

        <!-- Préstamos -->
        <a href="{{ route('admin.prestamos.index') }}"
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group
                  {{ request()->routeIs('admin.prestamos.*') ? 'bg-indigo-600 text-white' : 'hover:bg-indigo-600 hover:text-white' }}">
            <x-icon name="archive-box" class="w-5 h-5 mr-3
                {{ request()->routeIs('admin.prestamos.*') ? 'text-white' : 'text-indigo-400 group-hover:text-white' }}" />
            <span class="font-medium">Préstamos</span>
        </a>
    </nav>

    <!-- Footer -->
    <div class="p-4 border-t border-gray-700">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="flex items-center w-full px-4 py-3 rounded-xl transition-all duration-200 group
                    hover:bg-red-600 hover:text-white">
                <x-icon name="arrow-right-start-on-rectangle"
                    class="w-5 h-5 mr-3 text-red-400 group-hover:text-white" />
                <span class="font-medium">Salir</span>
            </button>
        </form>
    </div>
</aside>
