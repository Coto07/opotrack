<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\TemaController;
use App\Http\Controllers\Admin\PreguntaController;
use App\Http\Controllers\Admin\PruebaFisicaController;
use App\Http\Controllers\Admin\BaremoController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\TemarioController;
use App\Http\Controllers\CalendarioController;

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
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Tests del opositor
    Route::get('/tests', [TestController::class, 'index'])->name('tests.index');
    Route::get('/tests/nuevo', [TestController::class, 'create'])->name('tests.create');
    Route::post('/tests', [TestController::class, 'store'])->name('tests.store');
    Route::get('/tests/{test}', [TestController::class, 'show'])->name('tests.show');
    Route::post('/tests/{test}/corregir', [TestController::class, 'corregir'])->name('tests.corregir');

    // Marcas de pruebas físicas del opositor
    Route::get('/marcas', [MarcaController::class, 'index'])->name('marcas.index');
    Route::post('/marcas', [MarcaController::class, 'store'])->name('marcas.store');
    Route::delete('/marcas/{marca}', [MarcaController::class, 'destroy'])->name('marcas.destroy');

    // Progreso del temario
    Route::get('/temario', [TemarioController::class, 'index'])->name('temario.index');
    Route::put('/temario/{tema}', [TemarioController::class, 'update'])->name('temario.update');

    // Calendario de estudio
    Route::get('/calendario', [CalendarioController::class, 'index'])->name('calendario.index');
    Route::post('/calendario', [CalendarioController::class, 'store'])->name('calendario.store');
    Route::patch('/calendario/{sesion}', [CalendarioController::class, 'completar'])->name('calendario.completar');
    Route::delete('/calendario/{sesion}', [CalendarioController::class, 'destroy'])->name('calendario.destroy');

    // ---------- Solo para ADMINISTRADORES ----------
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', function () {
            return view('admin.inicio');
        })->name('inicio');

        // CRUD de temas
        Route::resource('temas', TemaController::class)->except(['show']);
        Route::resource('preguntas', PreguntaController::class)->except(['show']);
        
        // CRUD de pruebas físicas
        Route::resource('pruebas-fisicas', PruebaFisicaController::class)
        ->parameters(['pruebas-fisicas' => 'prueba']);

        // Tramos del baremo de cada prueba
        Route::resource('pruebas-fisicas.baremos', BaremoController::class)
            ->parameters(['pruebas-fisicas' => 'prueba'])
            ->except(['index', 'show'])
            ->shallow();
    });

// Cualquier dirección que no exista pasa por aquí, así el 404 también sabe quién ha iniciado sesión
    Route::fallback(fn () => abort(404));
    
});