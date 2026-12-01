<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('loginForm');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::get('/signup', [AuthController::class, 'showSignupForm'])->name('signupForm');
    Route::post('/signup', [AuthController::class, 'signup'])->name('signup');

});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [BookController::class, 'index'])->name('home');
    Route::get('/profile', [BookController::class, 'profile'])->name('profile');
    Route::put('/profile', [BookController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/image', [BookController::class, 'updateProfileImage'])->name('profile.updateImage');
    Route::get('/profile/change-password', [BookController::class, 'showChangePasswordForm'])->name('profile.changePasswordForm');
    Route::put('/profile/change-password', [BookController::class, 'changePassword'])->name('profile.changePassword');
});
