<?php

use App\Http\Controllers\Admin\GestionMatriculaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\MallaCurricularController;
use App\Http\Controllers\MatriculaController;
use App\Http\Controllers\Admin\PeriodoController;
use App\Http\Controllers\Admin\GrupoController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

//-------------
Route::middleware('auth', 'verified')->group(function (){
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //Zona Estudiantes
    Route::middleware('role:estudiante')->group(function(){
        Route::get('/malla', [MallaCurricularController::class, 'index'])->name('malla.index');
        Route::get('/matricula', [MatriculaController::class, 'index'])->name('matricula.index');
        Route::post('/matricula', [MatriculaController::class, 'store'])->name('matricula.store');
        Route::get('/matricula/ficha', [MatriculaController::class, 'show'])->name('matricula.ficha');
    });

    //Zona Admin
    Route::middleware(['role:admin,asistente'])->prefix('admin')->name('admin.')->group(function() {
        //Periodo
        Route::get('/periodos', [PeriodoController::class, 'index'])->name('periodos.index');
        Route::post('/periodos', [PeriodoController::class, 'store'])->name('periodos.store');
        Route::put('/periodos/{periodo}', [PeriodoController::class, 'update'])->name('periodos.update');
        Route::delete('/periodos/{periodo}', [PeriodoController::class, 'destroy'])->name('periodos.destroy');
        //Grupos
        Route::get('/grupos', [GrupoController::class, 'index'])->name('grupos.index');
        Route::post('/grupos', [GrupoController::class, 'store'])->name('grupos.store');
        Route::put('/grupos/{grupo}', [GrupoController::class, 'update'])->name('grupos.update');
        Route::delete('/grupos/{grupo}', [GrupoController::class, 'destroy'])->name('grupos.destroy');

        //Gestion Matriculas
        Route::get('/matriculas', [GestionMatriculaController::class, 'index'])->name('matriculas.index');
        Route::get('/matriculas/matricular/{estudiante}', [GestionMatriculaController::class, 'create'])->name('matriculas.create');
        Route::post('/matriculas/matricular/{estudiante}', [GestionMatriculaController::class, 'store'])->name('matriculas.store');
        Route::delete('/matriculas/{matricula}', [GestionMatriculaController::class, 'destroy'])->name('matriculas.destroy');

    });
});

require __DIR__.'/auth.php';
