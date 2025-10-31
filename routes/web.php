<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\TasksController;



// Rutas Publicas para registro de usuarios e inicio de sesion
Route::middleware('guest')->group(function (){
    //Registro
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);

    // Login
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
});

// Rutas protegidas para usuarios autenticados
Route::middleware('auth')->group(function () {
    // Dashboard de la aplicación
    Route::get('/', [TasksController::class, 'index'])->name('dashboard');
    // Crear tarea
    Route::post('/tasks', [TasksController::class, 'store'])->name('tasks.store');
    // Actualizar tarea
    Route::post('/tasks/{id}', [TasksController::class, 'update'])->name('tasks.update');
    // Eliminar tarea
    Route::post('/tasks/{task}/destroy', [TasksController::class, 'destroy'])->name('tasks.destroy');
    // Cierre de sesión
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
});