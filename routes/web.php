<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Página principal: redirige al login
Route::redirect('/', '/login')->name('inicio');

// Verificación de conexión a MySQL (Paso 1). Solo existe en entorno local.
if (app()->environment('local')) {
    Route::get('/estado', [HomeController::class, 'index'])->name('estado');
}

// Rutas para usuarios que no han iniciado sesión
Route::middleware('guest')->group(function () {
    // Mostrar formulario de login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // Procesar inicio de sesión: máximo 5 intentos por minuto (el 6.º recibe error 429)
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Rutas protegidas para usuarios autenticados
Route::middleware('auth')->group(function () {
    // Panel administrativo
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Cerrar sesión
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
