<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoginController;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('loginForm');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::get('/signup', [LoginController::class, 'showSignupForm'])->name('signupForm');
Route::post('/signup', [LoginController::class, 'signup'])->name('signup');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/', [BookController::class, 'index'])->name('home');
Route::get('/profile', [BookController::class, 'profile'])->name('profile');
