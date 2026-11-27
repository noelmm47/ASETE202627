<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hola', function () {
    return 'Hola desde mi Laravel en Docker';
});

Route::get('/materiales',
    [MaterialController::class, 'index'])->middleware('auth');

Route::get('/materiales/{id}',
    [MaterialController::class, 'show'])->middleware('auth');

Route::post('/prestamos',
    [PrestamoController::class, 'store'])->middleware('auth');

Route::get('/admin',
    [AdminController::class, 'index'])->middleware(['auth', 'rol:admin']);
