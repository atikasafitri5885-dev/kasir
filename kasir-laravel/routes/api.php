<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;

// --- AUTH ---
Route::post('/login', [AuthController::class, 'login']);

// PERBAIKAN: Mengubah '/register-kasir' menjadi '/register' agar sesuai dengan pemanggilan di Nuxt (image_6de2ba.png)
// Dan arahkan ke AdminController jika Anda menaruh fungsi pendaftarannya di sana.
Route::post('/register', [AdminController::class, 'register']);

// --- LUPA PASSWORD ---
Route::post('/check-email', [AdminController::class, 'checkEmail']); // Menambahkan rute validasi email tahap 1
Route::post('/forgot-password', [AdminController::class, 'forgotPassword']);
Route::post('/send-otp', [AdminController::class, 'sendOtp']);
Route::post('/verify-otp', [AdminController::class, 'verifyAndReset']);

// --- DASHBOARD & ADMIN ---
Route::get('/admin/stats', [AdminController::class, 'stats']);
Route::get('/admin/pending', [AdminController::class, 'pending']);
Route::get('/admin', [AdminController::class, 'index']);
Route::post('/admin/{id}/approve', [AdminController::class, 'approve']);
Route::post('/admin/{id}/block', [AdminController::class, 'block']);

// TAMBAHAN: Rute untuk membuka blokir (Unblock)
Route::post('/admin/{id}/unblock', [AuthController::class, 'unblockUser']);

Route::delete('/admin/{id}', [AdminController::class, 'destroy']);

// PERBAIKAN: Rute untuk menghilangkan popup error di Dashboard
Route::get('/admin/profile-edit/pending', [AdminController::class, 'pendingProfileEdits']);

// --- PROFILE ---
Route::get('/admin/profile/{id}', [AdminController::class, 'getProfile']);
Route::post('/admin/profile/{id}/request-edit', [AdminController::class, 'requestProfileEdit']);

// --- KATEGORI ---
Route::get('/kategori', [KategoriController::class, 'index']);      
Route::post('/kategori', [KategoriController::class, 'store']);     
Route::put('/kategori/{id}', [KategoriController::class, 'update']); 
Route::delete('/kategori/{id}', [KategoriController::class, 'destroy']); 

// --- PRODUK ---
Route::get('/produk', [ProdukController::class, 'index']);
// --- TAMBAHAN RUTE BARCODE DI SINI ---
Route::get('/produk/barcode/{barcode}', [ProdukController::class, 'showByBarcode']);
// -------------------------------------
Route::post('/produk', [ProdukController::class, 'store']);
// Gunakan POST jika update produk kamu mengirim data multipart/form-data (gambar)
Route::post('/produk/{id}', [ProdukController::class, 'update']); 
Route::delete('/produk/{id}', [ProdukController::class, 'destroy']); 

// --- TRANSAKSI & LAPORAN ---
Route::post('/transaksi', [TransaksiController::class, 'store']); 
Route::get('/transaksi', [TransaksiController::class, 'index']); 

// PERBAIKAN: Rute laporan untuk mengisi data grafik di Dashboard
Route::get('/laporan', [AdminController::class, 'laporan']);