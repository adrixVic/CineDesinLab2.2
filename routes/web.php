<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;

// Página principal → Cartelera
Route::get('/', [MovieController::class, 'index'])->name('cartelera');

// Ruta para el login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');