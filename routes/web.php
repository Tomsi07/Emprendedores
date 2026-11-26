<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmprendedorController;
use App\Http\Controllers\EmprendimientoController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\NecesidadController;
use App\Http\Controllers\AsignacionController;
use App\Http\Controllers\PapeleraController;
use Illuminate\Support\Facades\Route;

// Redirecciones iniciales
Route::get('/', function () {
    return redirect()->route('emprendimientos.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('emprendimientos.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rutas protegidas
Route::middleware('auth')->group(function () {

    // Perfil del usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Módulo de Emprendedores (Rutas manuales)
    Route::get('/emprendedores', [EmprendedorController::class, 'index'])->name('emprendedores.index');
    Route::post('/emprendedores', [EmprendedorController::class, 'store'])->name('emprendedores.store');
    Route::delete('/emprendedores/{id}', [EmprendedorController::class, 'destroy'])->name('emprendedores.destroy');

    // Los 3 CRUDs principales
    Route::resource('emprendimientos', EmprendimientoController::class);
    Route::resource('eventos', EventoController::class);
    // Las necesidades no se eliminan por separado: se borran con el emprendimiento.
    Route::resource('necesidades', NecesidadController::class)->only(['index', 'update']);


    // Asignaciones (emprendimientos <-> eventos)
    Route::get('/asignaciones', [AsignacionController::class, 'index'])->name('asignaciones.index');
    Route::get('/asignaciones/{evento}', [AsignacionController::class, 'show'])->name('asignaciones.show');
    Route::patch('/asignaciones/{evento}/masivo', [AsignacionController::class, 'updateMasivo'])->name('asignaciones.updateMasivo');
    Route::get('/asignaciones/{evento}/exportar', [AsignacionController::class, 'exportar'])->name('asignaciones.exportar');
    Route::patch('/asignaciones/{evento}/emprendimientos/{emprendimiento}', [AsignacionController::class, 'update'])->name('asignaciones.update');

    // Papelera (borrado lógico: restaurar u ocultar, nunca borrar de la BD)
    Route::get('/papelera', [PapeleraController::class, 'index'])->name('papelera.index');
    Route::patch('/papelera/{tipo}/{id}/restaurar', [PapeleraController::class, 'restaurar'])->name('papelera.restaurar');
    Route::patch('/papelera/{tipo}/{id}/ocultar', [PapeleraController::class, 'ocultar'])->name('papelera.ocultar');

    // Superadmin
    Route::prefix('superadmin')->name('superadmin.')->group(function () {
        Route::get('/', [App\Http\Controllers\SuperAdminController::class, 'index'])->name('panel');
        Route::resource('usuarios', App\Http\Controllers\SuperAdmin\UsuarioController::class)->except(['show']);
    });

});
require __DIR__.'/auth.php';

    // Superadmin
    Route::prefix('superadmin')->name('superadmin.')->group(function () {
        Route::get('/', [App\Http\Controllers\SuperAdminController::class, 'index'])->name('panel');
        Route::resource('usuarios', App\Http\Controllers\SuperAdmin\UsuarioController::class)->except(['show']);
    });

require __DIR__.'/auth.php';

