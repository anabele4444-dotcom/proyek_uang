<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\CashflowController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SummaryController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Harus login
Route::middleware('auth')->group(function () {
    Route::view('/', 'dashboard');
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/buku', [BukuController::class, 'index']);
    Route::post('/buku', [BukuController::class, 'store']);
    Route::put('/buku/{id}', [BukuController::class, 'update']);
    Route::delete('/buku/{id}', [BukuController::class, 'destroy']);

    Route::get('/kategori', [KategoriController::class, 'index']);
    Route::post('/kategori', [KategoriController::class, 'store']);
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy']);

    Route::get('/cashflow', [CashflowController::class, 'index']);
    Route::post('/cashflow', [CashflowController::class, 'store']);
    Route::put('/cashflow/{id}', [CashflowController::class, 'update']);
    Route::delete('/cashflow/{id}', [CashflowController::class, 'destroy']);

    Route::get('/summary', [SummaryController::class, 'index']);
});

// Khusus admin (dicek di server, bukan hanya disembunyikan di menu)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'page']);
    Route::get('/users', [AdminController::class, 'index']);
    Route::put('/users/{user}/role', [AdminController::class, 'changeRole']);
    Route::delete('/users/{user}', [AdminController::class, 'destroy']);
});
