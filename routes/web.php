<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/events/{event}', [HomeController::class, 'show'])->name('events.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:Participante')->group(function () {
        Route::post('/events/{event}/register', [RegistrationController::class, 'store'])->name('events.register');
        Route::delete('/events/{event}/cancel', [RegistrationController::class, 'destroy'])->name('events.cancel');
        Route::get('/my-tickets', [RegistrationController::class, 'index'])->name('tickets.index');
    });

    Route::middleware('role:Organizador')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/eventos', [EventController::class, 'index'])->name('events.index');
        Route::get('/eventos/criar', [EventController::class, 'create'])->name('events.create');
        Route::post('/eventos', [EventController::class, 'store'])->name('events.store');
        Route::get('/eventos/{event}/editar', [EventController::class, 'edit'])->name('events.edit');
        Route::put('/eventos/{event}', [EventController::class, 'update'])->name('events.update');
        Route::delete('/eventos/{event}', [EventController::class, 'destroy'])->name('events.destroy');
    });
});