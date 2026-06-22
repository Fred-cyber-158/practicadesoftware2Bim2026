<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutenticacionController;
use App\Http\Controllers\FrutaAvanzadoController;
use App\Http\Controllers\UsuarioController; 

// Redirección raíz
Route::get('/', function () {
    return redirect('/login');
});

// Rutas Públicas (Login)
Route::get('/login', [AutenticacionController::class, 'verLogin'])->name('login');
Route::post('/login', [AutenticacionController::class, 'autenticar'])->name('login.post');
Route::post('/logout', [AutenticacionController::class, 'logout'])->name('logout');

// GRUPO PROTEGIDO: Autenticados (Admin e Invitado)
Route::middleware(['auth'])->group(function () {
    
    Route::get('/dashboard', [FrutaAvanzadoController::class, 'index'])->name('dashboard');
    Route::get('/reporte/pdf', [FrutaAvanzadoController::class, 'exportarPDF'])->name('frutas.pdf');
    Route::get('/frutas/excel', [FrutaAvanzadoController::class, 'exportarExcel'])->name('frutas.excel');   

    // 🟢 NUEVAS RUTAS ACCESIBLES PARA EL INVITADO: Formulario de subida de archivos
    Route::get('/frutas/subir-archivos/{id}', [FrutaAvanzadoController::class, 'editArchivosInvitado'])->name('frutas.archivos.edit');
    Route::put('/frutas/guardar-archivos/{id}', [FrutaAvanzadoController::class, 'updateArchivosInvitado'])->name('frutas.archivos.update');

    // GRUPO EXCLUSIVO ADMINISTRADOR: Modificaciones estructurales y usuarios
    Route::middleware(['rol:Administrador'])->group(function () {
        
        // --- CRUD DE FRUTAS (ADMIN) ---
        Route::post('/frutas/guardar', [FrutaAvanzadoController::class, 'store'])->name('frutas.store');
        Route::delete('/frutas/soft/{id}', [FrutaAvanzadoController::class, 'softDelete'])->name('frutas.soft');
        Route::delete('/frutas/hard/{id}', [FrutaAvanzadoController::class, 'hardDelete'])->name('frutas.hard');
        Route::post('/frutas/restaurar/{id}', [FrutaAvanzadoController::class, 'restore'])->name('frutas.restore');
        Route::get('/frutas/editar/{id}', [FrutaAvanzadoController::class, 'edit'])->name('frutas.edit');
        Route::put('/frutas/actualizar/{id}', [FrutaAvanzadoController::class, 'update'])->name('frutas.update');

        // --- CRUD DE USUARIOS (ADMIN) ---
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::post('/usuarios/guardar', [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::delete('/usuarios/eliminar/{id}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
        Route::get('/usuarios/reporte/pdf', [UsuarioController::class, 'exportarPDF'])->name('usuarios.pdf');
        Route::get('/usuarios/reporte/excel', [UsuarioController::class, 'exportarExcel'])->name('usuarios.excel');
        Route::get('/usuarios/editar/{id}', [UsuarioController::class, 'edit'])->name('usuarios.edit');
        Route::put('/usuarios/actualizar/{id}', [UsuarioController::class, 'update'])->name('usuarios.update');
    });
});