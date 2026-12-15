<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\PrestamoController;
use Illuminate\Support\Facades\Route;

// ── Login y logout ──────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── La app, con sesión ──────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/materiales',    [MaterialController::class, 'index'])->name('materiales.index');
    Route::get('/materiales/{id}', [MaterialController::class, 'show'])->name('materiales.show');
    Route::post('/prestamos',     [PrestamoController::class, 'store'])->name('prestamos.store');
    Route::get('/admin',          [AdminController::class, 'index'])->name('admin.index')
        ->middleware('rol:admin');
});

// La raíz va al catálogo (sustituye a la vista de bienvenida de Laravel)
Route::redirect('/', '/materiales');