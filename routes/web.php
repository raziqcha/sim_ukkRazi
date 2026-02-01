<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AdminAspirasiController::class, 'dashboard'])->name('dashboard');
    
    // Aspirasi CRUD
    Route::get('/aspirasi', [App\Http\Controllers\AdminAspirasiController::class, 'index'])->name('aspirasi.index');
    Route::get('/aspirasi/{id}', [App\Http\Controllers\AdminAspirasiController::class, 'show'])->name('aspirasi.detail');
    Route::put('/aspirasi/{id}', [App\Http\Controllers\AdminAspirasiController::class, 'update'])->name('aspirasi.update');
    Route::delete('/aspirasi/{id}', [App\Http\Controllers\AdminAspirasiController::class, 'destroy'])->name('aspirasi.destroy');

    // Kategori CRUD
    Route::get('/kategori', [\App\Http\Controllers\AdminKategoriController::class, 'index'])->name('kategori.index');
    Route::get('/kategori/create', [\App\Http\Controllers\AdminKategoriController::class, 'create'])->name('kategori.create');
    Route::post('/kategori', [\App\Http\Controllers\AdminKategoriController::class, 'store'])->name('kategori.store');
    Route::get('/kategori/{id}/edit', [\App\Http\Controllers\AdminKategoriController::class, 'edit'])->name('kategori.edit');
    Route::put('/kategori/{id}', [\App\Http\Controllers\AdminKategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [\App\Http\Controllers\AdminKategoriController::class, 'destroy'])->name('kategori.destroy');

    // Siswa Placeholder (agar tidak error di dashboard)
    Route::get('/siswa', function() { return "Halaman Data Siswa (Segera Hadir)"; })->name('siswa.index');
});

// Siswa Routes
Route::middleware(['web'])->group(function () {
    Route::get('/siswa/dashboard', [App\Http\Controllers\SiswaAspirasiController::class, 'dashboard'])->name('siswa.dashboard');

    Route::get('/siswa/aspirasi', [App\Http\Controllers\SiswaAspirasiController::class, 'index'])->name('siswa.aspirasi.index');
    Route::get('/siswa/aspirasi/create', [App\Http\Controllers\SiswaAspirasiController::class, 'create'])->name('siswa.aspirasi.create');
    Route::post('/siswa/aspirasi', [App\Http\Controllers\SiswaAspirasiController::class, 'store'])->name('siswa.aspirasi.store');
    Route::get('/siswa/aspirasi/{id}', [App\Http\Controllers\SiswaAspirasiController::class, 'show'])->name('siswa.aspirasi.show');
    Route::get('/siswa/aspirasi/{id}/edit', [App\Http\Controllers\SiswaAspirasiController::class, 'edit'])->name('siswa.aspirasi.edit');
    Route::put('/siswa/aspirasi/{id}', [App\Http\Controllers\SiswaAspirasiController::class, 'update'])->name('siswa.aspirasi.update');
    Route::delete('/siswa/aspirasi/{id}', [App\Http\Controllers\SiswaAspirasiController::class, 'destroy'])->name('siswa.aspirasi.destroy');
});
