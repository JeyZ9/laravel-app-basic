<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/home', function () {
    return view('home');
});

Route::get('/', function () {
    return view('sub/index');
});

Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/add', [PostController::class, 'create']);
Route::post('/store', [PostController::class, 'store'])->name('store');
Route::get('/message', [PostController::class, 'message'])->name('message');

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/check-auth', [LoginController::class, 'checkAuth'])->name('check-auth');

// Registration Routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/check-email', [RegisterController::class, 'checkEmailAvailability'])->name('check-email');
Route::post('/validate-field', [RegisterController::class, 'validateField'])->name('validate-field');
Route::post('/password-strength', [RegisterController::class, 'getPasswordStrength'])->name('password-strength');

// Email Verification Routes (optional)
Route::get('/email/verify', [RegisterController::class, 'showVerificationNotice'])->name('verification.notice');
Route::post('/email/verification-notification', [RegisterController::class, 'resendVerification'])->name('verification.send');

// Protected Routes (require authentication)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
