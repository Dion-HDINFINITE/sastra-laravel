<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\LiteraryWorkController;

// Redirect root based on auth status
Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/app');
    }
    return redirect('/login');
});

// Auth Routes (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Logout (Authenticated only)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes (Authenticated only)
Route::middleware('auth')->group(function () {
    // Portal Pencarian
    Route::get('/portal', [PortalController::class, 'index'])->name('portal');
    Route::get('/portal/search', [PortalController::class, 'search'])->name('portal.search');
    
    // Karya Sastra CRUD
    Route::get('/karya', [LiteraryWorkController::class, 'index'])->name('karya.index');
    Route::post('/karya', [LiteraryWorkController::class, 'store'])->name('karya.store');
    Route::delete('/karya/{id}', [LiteraryWorkController::class, 'destroy'])->name('karya.destroy');
});