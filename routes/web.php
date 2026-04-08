<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AdminController;

// Halaman awal langsung ke form login
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- Halaman Sementara untuk Tes Login Berhasil ---
Route::get('/admin/dashboard', function () {
    return "<h1>Selamat Datang Admin!</h1> <form action='/logout' method='POST'>".csrf_field()."<button>Logout</button></form>";
})->middleware('auth');

Route::get('/siswa/dashboard', function () {
    return "<h1>Selamat Datang Siswa!</h1> <form action='/logout' method='POST'>".csrf_field()."<button>Logout</button></form>";
})->middleware('auth');

// --- RUTE SISWA ---
Route::middleware('auth')->group(function () {
    Route::get('/siswa/dashboard', [SiswaController::class, 'index']);
    Route::post('/siswa/aspirasi', [SiswaController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    // Rute Siswa (Sudah ada, jangan dihapus)
    Route::get('/siswa/dashboard', [SiswaController::class, 'index']);
    Route::post('/siswa/aspirasi', [SiswaController::class, 'store']);

    // Rute Admin (Ganti yang lama dengan ini)
    Route::get('/admin/dashboard', [AdminController::class, 'index']);
    Route::post('/admin/tanggapi/{id}', [AdminController::class, 'tanggapi']);
});

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);