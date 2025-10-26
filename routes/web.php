<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WebController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/website', [WebController::class, 'index'])->name('website');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/', [ProdukController::class, 'index'])->name('index');

// Halaman admin, cek login manual di controller
Route::get('/admin', [ProdukController::class, 'adminIndex'])->name('admin.index');

// Atau: gunakan resource hanya untuk admin (kalau ingin lebih singkat)
Route::resource('/admin/produk', ProdukController::class)->except(['show']);

