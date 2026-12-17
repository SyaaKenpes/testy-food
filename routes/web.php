<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CardMakananController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TentangController as AdminTentangController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController; 
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\KontakController as AdminKontakController;
use App\Http\Controllers\Admin\CardMakananController as AdminCardMakananController;


// ==========================================
// 1. RUTE PENGUNJUNG / PUBLIK
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita');
Route::get('/berita/{id}-{slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri');
Route::get('/kontak', [KontakController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.store');


// ==========================================
// 2. RUTE AUTHENTICATION ADMIN
// ==========================================
// Menampilkan form login (GET)
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
// Memproses data saat tombol login diklik (POST)
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
// Proses logout admin
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// ==========================================
// 3. RUTE ADMIN (Dilindungi Middleware)
// ==========================================
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    // 0: Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // 1: Tentang
    Route::get('/tentang', [AdminTentangController::class, 'index'])->name('tentang.index');
    Route::post('/tentang/{id}', [AdminTentangController::class, 'update'])->name('tentang.update');

    // 2: Berita
    Route::get('/berita', [AdminBeritaController::class, 'index'])->name('berita.index');
    Route::get('/berita/create', [AdminBeritaController::class, 'create'])->name('berita.create');
    Route::post('/berita', [AdminBeritaController::class, 'store'])->name('berita.store');
    Route::get('/berita/{berita}', [AdminBeritaController::class, 'show'])->name('berita.show');
    Route::get('/berita/{berita}/edit', [AdminBeritaController::class, 'edit'])->name('berita.edit');
    Route::put('/berita/{berita}', [AdminBeritaController::class, 'update'])->name('berita.update');
    Route::delete('/berita/{berita}', [AdminBeritaController::class, 'destroy'])->name('berita.destroy');

    // 3: Galeri
    Route::get('/galeri', [AdminGaleriController::class, 'index'])->name('galeri.index');
    Route::get('/galeri/create', [AdminGaleriController::class, 'create'])->name('galeri.create');
    Route::post('/galeri', [AdminGaleriController::class, 'store'])->name('galeri.store');
    Route::get('/galeri/{galeri}', [AdminGaleriController::class, 'show'])->name('galeri.show');
    Route::get('/galeri/{galeri}/edit', [AdminGaleriController::class, 'edit'])->name('galeri.edit');
    Route::put('/galeri/{galeri}', [AdminGaleriController::class, 'update'])->name('galeri.update');
    Route::delete('/galeri/{galeri}', [AdminGaleriController::class, 'destroy'])->name('galeri.destroy');

    // 4: Kontak
    Route::get('/kontak', [AdminKontakController::class, 'index'])->name('kontak.index');
    Route::post('/kontak/{id}/baca', [AdminKontakController::class, 'baca'])->name('kontak.baca');
    Route::delete('/kontak/{kontak}', [AdminKontakController::class, 'destroy'])->name('kontak.destroy');

    // 5: Kelola menu
    Route::get('/card-makanan', [AdminCardMakananController::class, 'index'])->name('card-makanan.index');
    Route::get('/card-makanan/create', [AdminCardMakananController::class, 'create'])->name('card-makanan.create');
    Route::post('/card-makanan', [AdminCardMakananController::class, 'store'])->name('card-makanan.store');
    Route::get('/card-makanan/{card_makanan}', [AdminCardMakananController::class, 'show'])->name('card-makanan.show');
    Route::get('/card-makanan/{card_makanan}/edit', [AdminCardMakananController::class, 'edit'])->name('card-makanan.edit');
    Route::put('/card-makanan/{card_makanan}', [AdminCardMakananController::class, 'update'])->name('card-makanan.update');
    Route::delete('/card-makanan/{card_makanan}', [AdminCardMakananController::class, 'destroy'])->name('card-makanan.destroy');
});