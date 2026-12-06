<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BarbershopController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BarbershopMemberController;
use App\Http\Controllers\BarberShiftController;
use App\Http\Controllers\ClientDashboardController;
use App\Http\Controllers\ClientQueueController;
use App\Http\Controllers\ClientMyQueueController;
use App\Http\Controllers\BarberQueueController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\BarbershopReviewController;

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

Route::post('/login', [AuthController::class, 'login']);

// Painel do barbeiro
Route::get('/barbeiro/dashboard', function () {
    $user = Auth::user();

    $barbershop = $user->barbershopsOwned()->first();

    $barberShift = $user->barberShifts()
        ->whereIn('status', ['active', 'paused'])
        ->latest('started_at')
        ->first();

    return view('barber.dashboard', compact('barbershop', 'barberShift'));
})->middleware(['auth', 'role:barber'])->name('barber.dashboard');

// Painel do cliente
Route::get('/cliente/dashboard', [ClientDashboardController::class, 'index'])
    ->middleware(['auth', 'role:client'])
    ->name('client.dashboard');

// Cadastro da barbearia
Route::get('/barbeiro/barbearia/cadastrar', [BarbershopController::class, 'create'])
    ->middleware(['auth', 'role:barber'])
    ->name('barber.barbershop.create');

Route::post('/barbeiro/barbearia/cadastrar', [BarbershopController::class, 'store'])
    ->middleware(['auth', 'role:barber'])
    ->name('barber.barbershop.store');

// Atualização da foto da barbearia
Route::post('/barbeiro/barbearia/foto', [BarbershopController::class, 'updatePhoto'])
    ->middleware(['auth', 'role:barber'])
    ->name('barber.barbershop.photo');

// Gerenciamento de serviços
Route::middleware(['auth', 'role:barber'])->group(function () {
    Route::get('/barbeiro/servicos', [ServiceController::class, 'index'])
        ->name('barber.services.index');

    Route::post('/barbeiro/servicos', [ServiceController::class, 'store'])
        ->name('barber.services.store');

    Route::put('/barbeiro/servicos/{service}', [ServiceController::class, 'update'])
        ->name('barber.services.update');

    Route::patch('/barbeiro/servicos/{service}/status', [ServiceController::class, 'toggleStatus'])
        ->name('barber.services.toggle');
});

// Gerenciamento da equipe
Route::middleware(['auth', 'role:barber'])->group(function () {
    Route::get('/barbeiro/equipe', [BarbershopMemberController::class, 'index'])
        ->name('barber.team.index');

    Route::post('/barbeiro/equipe/convite', [BarbershopMemberController::class, 'invite'])
        ->name('barber.team.invite');
});

// Controle de expediente
Route::middleware(['auth', 'role:barber'])->group(function () {
    Route::post('/barbeiro/expediente/iniciar', [BarberShiftController::class, 'start'])
        ->name('barber.shift.start');

    Route::post('/barbeiro/expediente/pausar', [BarberShiftController::class, 'pause'])
        ->name('barber.shift.pause');

    Route::post('/barbeiro/expediente/retomar', [BarberShiftController::class, 'resume'])
        ->name('barber.shift.resume');

    Route::post('/barbeiro/expediente/encerrar', [BarberShiftController::class, 'finish'])
        ->name('barber.shift.finish');
});

// Gerenciamento da fila do barbeiro
Route::middleware(['auth', 'role:barber'])->group(function () {
    Route::get('/barbeiro/fila', [BarberQueueController::class, 'index'])
        ->name('barber.queue.index');

    Route::post('/barbeiro/fila/iniciar-atendimento', [BarberQueueController::class, 'startService'])
        ->name('barber.queue.start');

    Route::post('/barbeiro/fila/finalizar-atendimento', [BarberQueueController::class, 'finishService'])
        ->name('barber.queue.finish');

    Route::post('/barbeiro/fila/passar-cliente', [BarberQueueController::class, 'skipClient'])
        ->name('barber.queue.skip');
});

// Rotas do cliente
Route::middleware(['auth', 'role:client'])->group(function () {
    Route::get('/cliente/barbeiro/{shiftId}/servicos', [ClientQueueController::class, 'services'])
        ->name('client.queue.services');

    Route::post('/cliente/barbeiro/{shiftId}/entrar', [ClientQueueController::class, 'join'])
        ->name('client.queue.join');

    Route::get('/cliente/minha-fila', [ClientMyQueueController::class, 'index'])
        ->name('client.queue.my');

    Route::post('/cliente/avaliar/{queueEntryId}', [ReviewController::class, 'store'])
        ->name('client.review.store');

    // Visualizar avaliações da barbearia
    Route::get('/cliente/barbearia/{barbershopId}/avaliacoes', [BarbershopReviewController::class, 'index'])
        ->name('client.barbershop.reviews');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
