<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AttendensController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AttendensController as AdminAttendensController;
use App\Http\Controllers\Auth\SocialAuthController;



// 🔁 Redirect root ke login
Route::redirect('/', '/login');

// 🧑‍💻 Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register.store');

// 📊 Dashboard (hanya user login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // Fitur absensi
    Route::post('/attendens/clockIn', [AttendensController::class, 'clockIn'])->name('attendens.clockIn');
    Route::post('/attendens/clockOut', [AttendensController::class, 'clockOut'])->name('attendens.clockOut');
    Route::put('/attendens/{id}', [AttendensController::class, 'update'])->name('attendens.update');

});

// 🧠 Admin Routes
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\AttendensController::class, 'index'])->name('dashboard');
        Route::get('/attendens', [AdminAttendensController::class, 'index'])->name('attendens.index');
        Route::get('/attendens/export', [AdminAttendensController::class, 'export'])->name('export');
        Route::get('/attendens/{id}/edit', [AdminAttendensController::class, 'edit'])->name('admin.attendens.edit');
        Route::post('/attendens/{id}/update', [AdminAttendensController::class, 'update'])->name('admin.attendens.update');
    });

// 🌐 Social Auth Routes
Route::get('/auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

Route::get('/auth/microsoft', [SocialAuthController::class, 'redirectToMicrosoft'])->name('auth.microsoft');
Route::get('/auth/microsoft/callback', [SocialAuthController::class, 'handleMicrosoftCallback'])->name('auth.microsoft.callback');
