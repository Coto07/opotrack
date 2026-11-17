<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// La página principal lleva al panel (si no hay sesión, al login)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ---------- Solo para usuarios SIN sesión iniciada ----------
Route::middleware('guest')->group(function () {
    Route::get('/registro', [AuthController::class, 'mostrarRegistro'])->name('registro');
    Route::post('/registro', [AuthController::class, 'registrar']);

    Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// ---------- Solo para usuarios CON sesión iniciada ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Panel del opositor
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ---------- Solo para ADMINISTRADORES ----------
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', function () {
            return view('admin.inicio');
        })->name('inicio');
    });
});