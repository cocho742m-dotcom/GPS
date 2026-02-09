<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TipoMovimientoController;
use App\Http\Controllers\BuqueController;
use App\Http\Controllers\VehiculoController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/movimientos', [DashboardController::class, 'store'])->name('movimientos.store');
    Route::put('/movimientos/{movimiento}', [DashboardController::class, 'update'])->name('movimientos.update');
    Route::delete('/movimientos/{movimiento}', [DashboardController::class, 'destroy'])->name('movimientos.destroy');
    Route::delete('/movimientos-clear', [DashboardController::class, 'clearAll'])->name('movimientos.clear');

    // Tipos de Movimiento
    Route::get('/tipo-movimientos', [TipoMovimientoController::class, 'index'])->name('tipos.index');
    Route::post('/tipo-movimientos', [TipoMovimientoController::class, 'store'])->name('tipos.store');
    Route::put('/tipo-movimientos/{tipoMovimiento}', [TipoMovimientoController::class, 'update'])->name('tipos.update');
    Route::delete('/tipo-movimientos/{tipoMovimiento}', [TipoMovimientoController::class, 'destroy'])->name('tipos.destroy');

    // Buques
    Route::get('/buques', [BuqueController::class, 'index'])->name('buques.index');
    Route::get('/buques/history', [BuqueController::class, 'history'])->name('buques.history');
    Route::post('/buques/{buque}/finish', [BuqueController::class, 'finish'])->name('buques.finish');
    Route::post('/buques/{buque}/activate', [BuqueController::class, 'activate'])->name('buques.activate');
    Route::get('/buques/{buque}', [BuqueController::class, 'show'])->name('buques.show');
    Route::get('/buques/{buque}/pdf', [BuqueController::class, 'exportPdf'])->name('buques.pdf');

    // Vehículos
    Route::get('/vehiculos', [VehiculoController::class, 'index'])->name('vehiculos.index');
    Route::get('/vehiculos/{vehiculo}', [VehiculoController::class, 'show'])->name('vehiculos.show');
    Route::put('/vehiculos/{vehiculo}', [VehiculoController::class, 'update'])->name('vehiculos.update');

    // Reportes
    Route::get('/reportes/operaciones-pdf', [\App\Http\Controllers\ReporteController::class, 'downloadPdf'])->name('reportes.pdf');

    // Usuarios
    Route::resource('users', \App\Http\Controllers\UsersController::class)->only(['index', 'store', 'destroy']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
