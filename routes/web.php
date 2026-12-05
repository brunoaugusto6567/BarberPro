<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BarbershopController;

// Página inicial
Route::get('/', function () {
    return view('welcome');
});

// Cadastro
Route::get('/cadastro', function () {
    return view('auth.register');
})->name('register');

Route::post('/cadastro', [AuthController::class, 'register']);

// Login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Painel do barbeiro
Route::get('/barbeiro/dashboard', function () {
    return view('barber.dashboard');
})->middleware(['auth', 'role:barber'])->name('barber.dashboard');

// Painel do cliente
Route::get('/cliente/dashboard', function () {
    return view('client.dashboard');
})->middleware(['auth', 'role:client'])->name('client.dashboard');

Route::post('/login', [AuthController::class, 'login']);

// Cadastro da barbearia
Route::get('/barbeiro/barbearia/cadastrar', [BarbershopController::class, 'create'])
    ->middleware(['auth', 'role:barber'])
    ->name('barber.barbershop.create');

Route::post('/barbeiro/barbearia/cadastrar', [BarbershopController::class, 'store'])
    ->middleware(['auth', 'role:barber'])
    ->name('barber.barbershop.store');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
