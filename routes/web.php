<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('loginForm');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::get('/signup', [AuthController::class, 'showSignupForm'])->name('signupForm');
    Route::post('/signup', [AuthController::class, 'signup'])->name('signup');
    
    Route::post('/verify-email/',[AuthController::class, 'emailVerifyRegister'])->name('email.verifyRegister');
    Route::post('/verify-email/resend', [AuthController::class, 'resendOtp'])->middleware('throttle:3,1')->name('email.resend');
    Route::get('/verify-email/input-email',[AuthController::class ,'showEmailForm'])->name('email.email');
    Route::post('/verify-email/input-email',[AuthController::class ,'otpChangePassword'])->name('email.emailSend');
    
    Route::get('/verify-email/{email}',[AuthController::class, 'emailVerify'])->name('email.verify');

    Route::get('/auth/google/redirect',[AuthController::class, 'redirect'])->name('redirect');
    Route::get('/auth/google/callback',[AuthController::class, 'callback']);
    
    });
    
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/home', [BookController::class, 'index'])->name('home');
        Route::get('/profile', [BookController::class, 'profile'])->name('profile');
    Route::put('/profile', [BookController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/image', [BookController::class, 'updateProfileImage'])->name('profile.updateImage');
    Route::get('/profile/change-password', [BookController::class, 'showChangePasswordForm'])->name('profile.changePasswordForm');
    Route::put('/profile/change-password', [BookController::class, 'changePassword'])->name('profile.changePassword');
    Route::get('/profile/change-password/resend', [BookController::class, 'resend'])->name('otpPswrForm');
    
    
    Route::get('/post/create',[PostController::class, 'postForm'])->name('posts.form.post');
    Route::post('/posts/create', [PostController::class, 'storeText'])->name('posts.store.text');
    Route::post('/posts/image', [PostController::class, 'storeImage'])->name('posts.store.image');


    Route::get('/verify-email/input-email/change-password',[AuthController::class ,'changePassword'])->name('email.changePswForm');
    Route::put('/verify-email/input-email/change-password',[AuthController::class ,'changePasswordUpdate'])->name('email.changePassword');

});
