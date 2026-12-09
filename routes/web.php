<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OperadorController;
use App\Http\Controllers\MaquinaController;
use App\Http\Controllers\OrdenProduccionController;

// Redirigir la raíz al login
Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas de invitado (si ya está logueado, lo saca de aquí)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Rutas protegidas
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // --- Módulo de Gestión de Usuarios ---
    Route::resource('users', UserController::class)->except(['show', 'destroy']);
    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggleStatus');
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

    // --- Módulo de Operadores ---
    Route::resource('operadores', OperadorController::class)->except(['show', 'destroy']);
    Route::patch('/operadores/{operador}/toggle-status', [OperadorController::class, 'toggleStatus'])->name('operadores.toggleStatus');

        // --- Módulo de Máquinas ---
    Route::resource('maquinas', MaquinaController::class)->except(['show', 'destroy']);
    Route::patch('/maquinas/{maquina}/toggle-status', [MaquinaController::class, 'toggleStatus'])->name('maquinas.toggleStatus');

        //     // --- Módulo de Órdenes de Producción ---
    
    // 1. Ruta manual del menú (Debe ir PRIMERO)
    Route::get('/ordenes/menu', function () {
        return view('ordenes.menu');
    })->name('ordenes.menu');

    // 2. Rutas automáticas (Deben ir DESPUÉS)
    Route::resource('ordenes', OrdenProduccionController::class)->except(['show']);