<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OperadorController;
use App\Http\Controllers\MaquinaController;
use App\Http\Controllers\OrdenProduccionController;
use App\Http\Controllers\TipoProductoController; 
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ReporteExtrusionController; 
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\BobinaController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\BitacoraController;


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
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    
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

    // --- Módulo de Tipos de Producto ---
    Route::resource('tipos_productos', TipoProductoController::class)->except(['show', 'destroy']);
    Route::patch('/tipos_productos/{tipos_producto}/toggle-status', [TipoProductoController::class, 'toggleStatus'])->name('tipos_productos.toggleStatus');

    // --- Módulo de Clientes ---
    Route::resource('clientes', ClienteController::class)->except(['show', 'destroy']);
    Route::patch('/clientes/{cliente}/toggle-status', [ClienteController::class, 'toggleStatus'])->name('clientes.toggleStatus');

        // --- Módulo de Registro Diario ---
    Route::get('/ordenes/{orden}/registro-diario', [ReporteExtrusionController::class, 'create'])->name('registro_diario.create');
    Route::post('/ordenes/{orden}/registro-diario', [ReporteExtrusionController::class, 'store'])->name('registro_diario.store');

       use App\Http\Controllers\EntradaMateriaPrimaController;

// ... (el resto de tus rutas)

    // --- Módulo de Almacén ---
    Route::get('/almacen/menu', function () {
        return view('almacen.menu');
    })->name('almacen.menu');
    
    // Registro de Materia Prima (GET para ver formulario, POST para guardar)
    Route::get('/almacen/registro', [EntradaMateriaPrimaController::class, 'create'])->name('almacen.registro');
    Route::post('/almacen/registro', [EntradaMateriaPrimaController::class, 'store'])->name('almacen.registro.store');
    
    // Listado de Materia Prima (Index)
    Route::get('/almacen/listado', [EntradaMateriaPrimaController::class, 'index'])->name('almacen.listado');

     Route::get('/almacen/productos', function () {
        return view('almacen.productos');
    })->name('almacen.productos');

    // --- Módulo de Catálogo ---
Route::get('/catalogo/menu', function () {
    return view('catalogo.menu');
})->name('catalogo.menu');

// Marcas
Route::resource('catalogo/marcas', MarcaController::class)->names('catalogo.marcas')->except(['show', 'destroy']);
Route::patch('/catalogo/marcas/{marca}/toggle-status', [MarcaController::class, 'toggleStatus'])->name('catalogo.marcas.toggleStatus');

// Códigos de Material
Route::resource('catalogo/materiales', MaterialController::class)->names('catalogo.materiales')->except(['show', 'destroy']);
Route::patch('/catalogo/materiales/{materiale}/toggle-status', [MaterialController::class, 'toggleStatus'])->name('catalogo.materiales.toggleStatus');
Route::get('/admin/menu', fn() => view('admin.menu'))->name('admin.menu');
Route::get('/terceros/menu', fn() => view('terceros.menu'))->name('terceros.menu');

Route::get('/bobinas', [BobinaController::class, 'index'])->name('bobinas.index');

Route::post('/ordenes/{orden}/subir-reporte', [ReporteExtrusionController::class, 'subirReporte'])->name('ordenes.subirReporte');

Route::get('/admin/bitacora', [BitacoraController::class, 'index'])->name('admin.bitacora.index');

// --- Módulo de Terceros ---
Route::get('/terceros/menu', function () {
    return view('terceros.menu');
})->name('terceros.menu');

// Proveedores (Empresas Aliadas)
Route::resource('proveedores', ProveedorController::class)->except(['show', 'destroy']);
Route::patch('/proveedores/{proveedore}/toggle-status', [ProveedorController::class, 'toggleStatus'])->name('proveedores.toggleStatus');