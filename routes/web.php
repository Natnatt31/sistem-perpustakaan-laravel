<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect('/perpustakaan/dashboard');
})->middleware('auth');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::prefix('perpustakaan')->middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Route untuk update denda per hari
    Route::post('/peminjaman/denda-per-hari', [PeminjamanController::class, 'updateDendaPerHari'])->name('peminjaman.updateDendaPerHari');

    // Routes Siswa
    Route::get('/siswa', [SiswaController::class, 'index']);
    Route::get('/siswa/add', [SiswaController::class, 'create']);
    Route::post('/siswa', [SiswaController::class, 'store']);
    Route::get('/siswa/edit/{id}', [SiswaController::class, 'edit']);
    Route::put('/siswa/{id}', [SiswaController::class, 'update']);
    Route::delete('/siswa/{id}', [SiswaController::class, 'destroy']);

    // Routes Buku
    Route::get('/buku', [BukuController::class, 'index']);
    Route::get('/buku/add', [BukuController::class, 'create']);
    Route::post('/buku', [BukuController::class, 'store']);
    Route::get('/buku/edit/{id}', [BukuController::class, 'edit']);
    Route::put('/buku/{id}', [BukuController::class, 'update']);
    Route::delete('/buku/{id}', [BukuController::class, 'destroy']);

    // Routes Kategori
    Route::get('/kategori', [KategoriController::class, 'index']);
    Route::get('/kategori/add', [KategoriController::class, 'create']);
    Route::post('/kategori', [KategoriController::class, 'store']);
    Route::get('/kategori/edit/{id}', [KategoriController::class, 'edit']);
    Route::put('/kategori/{id}', [KategoriController::class, 'update']);
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy']);
    
    // Fitur Rak Buku
    Route::patch('/kategori/{id}/rak', [KategoriController::class, 'updateRak'])->name('kategori.updateRak');
    Route::post('/kategori/swap-rak', [KategoriController::class, 'swapRak'])->name('kategori.swapRak');
    Route::get('/kategori/{id}/rak-info', [KategoriController::class, 'getRakInfo'])->name('kategori.rakInfo');

    // Routes Peminjaman
    Route::get('/peminjaman', [PeminjamanController::class, 'index']);
    Route::get('/peminjaman/add', [PeminjamanController::class, 'create']);
    Route::post('/peminjaman', [PeminjamanController::class, 'store']);
    Route::get('/peminjaman/edit/{id}', [PeminjamanController::class, 'edit']);
    Route::put('/peminjaman/{id}', [PeminjamanController::class, 'update']);
    Route::delete('/peminjaman/{id}', [PeminjamanController::class, 'destroy']);
    Route::get('/fix-sisa-denda', [PeminjamanController::class, 'fixSisaDenda']);

    // Routes Pembayaran Denda
    Route::post('/pembayaran-denda/{id}', [App\Http\Controllers\PembayaranDendaController::class, 'store'])->name('pembayaran.store');
    Route::get('/pembayaran-denda/{id}/riwayat', [App\Http\Controllers\PembayaranDendaController::class, 'index'])->name('pembayaran.riwayat');

    // Routes Laporan Denda
    Route::get('/laporan', [App\Http\Controllers\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export-pdf', [App\Http\Controllers\LaporanController::class, 'exportPdf'])->name('laporan.exportPdf');
    Route::get('/laporan/export-excel', [App\Http\Controllers\LaporanController::class, 'exportExcel'])->name('laporan.exportExcel');

    // Routes Users
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/add', [UserController::class, 'create']);
    Route::post('/users', [UserController::class, 'store']);
    Route::get('/users/edit/{id}', [UserController::class, 'edit']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

});
