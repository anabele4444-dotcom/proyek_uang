<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashflowController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Harus login
Route::middleware('auth')->group(function () {
    Route::view('/', 'dashboard');
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/data', [CashflowController::class, 'index']);
    Route::post('/cashflow', [CashflowController::class, 'store']);
    Route::put('/cashflow/{id}', [CashflowController::class, 'update']);
    Route::delete('/cashflow/{id}', [CashflowController::class, 'destroy']);
});

// Khusus admin
Route::middleware(['auth', AdminOnly::class])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'page']);
    Route::get('/users', [AdminController::class, 'index']);
    Route::put('/users/{user}/role', [AdminController::class, 'changeRole']);
    Route::delete('/users/{user}', [AdminController::class, 'destroy']);
});