<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\DiagnosticoController;
use App\Http\Controllers\TratamientoController;
use App\Http\Controllers\MedicamentoController;

// Ruta raíz redirige al login
Route::get('/', function () {
    return redirect()->route('login');
});

// Autenticación tradicional
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Autenticación con Redes Sociales (Socialite)
Route::get('/auth/{provider}', [AuthController::class, 'redirectToProvider'])->name('social.login');
Route::get('/auth/{provider}/callback', [AuthController::class, 'handleProviderCallback']);

// Dashboard protegido
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('layouts.index');
    })->name('dashboard');

    // Módulo de Pacientes
    Route::get('/pacientes', [PacienteController::class, 'index'])->name('pacientes.index');
    Route::post('/pacientes/store', [PacienteController::class, 'store'])->name('pacientes.store');

    // Módulo de Médicos
    Route::get('/medicos', [MedicoController::class, 'index'])->name('medicos.index');
    Route::post('/medicos/store', [MedicoController::class, 'store'])->name('medicos.store');

    // Módulo de Citas
    Route::get('/citas', [CitaController::class, 'index'])->name('citas.index');
    Route::post('/citas/store', [CitaController::class, 'store'])->name('citas.store');

    // Módulo de Diagnósticos
    Route::get('/diagnosticos', [DiagnosticoController::class, 'index'])->name('diagnosticos.index');
    Route::post('/diagnosticos/store', [DiagnosticoController::class, 'store'])->name('diagnosticos.store');

    // Módulo de Tratamientos
    Route::get('/tratamientos', [TratamientoController::class, 'index'])->name('tratamientos.index');
    Route::post('/tratamientos/store', [TratamientoController::class, 'store'])->name('tratamientos.store');

    // Módulo de Medicamentos
    Route::get('/medicamentos', [MedicamentoController::class, 'index'])->name('medicamentos.index');
    Route::post('/medicamentos/store', [MedicamentoController::class, 'store'])->name('medicamentos.store');
});

    