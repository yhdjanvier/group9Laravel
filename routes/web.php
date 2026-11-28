<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasswordController;
use Illuminate\Support\Facades\Route;

// ---- pages for visitors (not logged in) ----
Route::middleware('guest')->group(function () {
    Route::get('/', fn () => view('login'))->name('login');
    Route::get('/register', fn () => view('register'))->name('register');
    Route::get('/forgot', fn () => view('forgot'))->name('forgot');
});

// ---- form actions (answer is plain text: "OK" or an error message) ----
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/forgot', [AuthController::class, 'forgot'])->name('forgot.submit');

// ---- link received by email ----
Route::get('/activate/{token}', [AuthController::class, 'activate'])->name('activate');

// ---- only for logged in users ----
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/password/change', [PasswordController::class, 'edit'])->name('password.change');
    Route::post('/password/update', [PasswordController::class, 'update'])->name('password.update');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});
