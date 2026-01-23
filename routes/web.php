<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\auth\AuthController;
use App\Http\Controllers\auth\UserController;
use App\Http\Controllers\LibrosController;
use App\Http\Controllers\PrestamosController;
use Illuminate\Support\Facades\Route;

// ruta principal
Route::get('/', function () {
    return view('welcome');
});

// Rutas de autenticación
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ruta de cerrar sesión
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ruta de dashboard de admin
Route::prefix('admin')->middleware(['auth'])->group(function () {

    Route::resource('admin', AdminController::class)
        ->only(['index', 'store', 'edit', 'update'])
        ->names('admin.dashboard');

    Route::resource('libros', LibrosController::class)
        ->only(['index', 'store', 'edit', 'update'])
        ->names('admin.libros');

    Route::resource('prestamos', PrestamosController::class)
        ->only(['index', 'store', 'edit', 'update'])
        ->names('admin.prestamos');

    Route::resource('usuarios', UserController::class)
        ->only(['index', 'store', 'edit', 'update'])
        ->names('admin.usuarios');
});

// Este es una plantilla de rutas para un sistema de gestión de biblioteca con autenticación y panel de administración.
