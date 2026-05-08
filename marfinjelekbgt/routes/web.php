<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// CRUD routes for /data URL
Route::get('/data', [DataController::class, 'index'])->name('data.index');
Route::get('/data/create', [DataController::class, 'create'])->name('data.create');
Route::post('/data', [DataController::class, 'store'])->name('data.store');
Route::get('/data/{mahasiswa}', [DataController::class, 'show'])->name('data.show');
Route::get('/data/{mahasiswa}/edit', [DataController::class, 'edit'])->name('data.edit');
Route::put('/data/{mahasiswa}', [DataController::class, 'update'])->name('data.update');
Route::delete('/data/{mahasiswa}', [DataController::class, 'destroy'])->name('data.destroy');

// router::prefix('latihanRoute')->group(function () {
//     Route::get('/hello', function () {

//         return 'Hello World';
//     });

//     Route::get('/belajar', function () {

//         echo '<h1>Hello World</h1>';

//         echo '<p>Sedang belajar Laravel</p>';
//     });
//     Route::get('/mahasiswa/{nama}', function ($nama) {
//         return "Tampilkan data mahasiswa bernama $nama";
//     });
//     Route::get('/mahasiswa/fasilkom/anto', function () {
//         echo '<h2 style="text-align: center"><u>Welcome Anto</u></h2>';
//     });
//     Route::get('/stok_barang/{jenis}/{merek}', function ($jenis, $merek) {
//         return "Cek sisa stok untuk $jenis $merek";
//     });

//     Route::get('/hubungi-kami', function () {
//         return '<h1>Hubungi Kami</h1>';
//     });
//     Route::redirect('/contact-us', '/hubungi-kami');

//     Route::get('/user/{id}', function ($id) {
//         return "Tampilkan user dengan id = $id";
//     })->where('id', '[0-9]+');

//     Route::prefix('/admin')->group(function () {
//         Route::get('/mahasiswa', function () {
//             return "<h1> Daftar Mahasiswa</h1>";
//         });
//         Route::get('/dosen', function () {
//             return "<h1> Daftar Dosen</h1>";
//         });
//         Route::get('/staff', function () {
//             return "<h1> Daftar Staff</h1>";
//         });
//     });
//     Route::fallback(function () {
//         return "<h1>Maaf, halaman tidak ditemukan 404</h1>";
//     });

//     route::get('/profil', function () {
//         return "<h1>Profil Siswa</h1>";
//     });

//     Route::get('/siswa/{nama}', function ($nama) {
//         return "$nama";
//     });

//     Route::get('/kelas/{nama?}', function ($a = 'nama siswa(?)') {
//         return "Cek data siswa untuk $a";
//     });

//     Route::get('/nilai/{id}', function ($id) {
//         return "Tampilkan nilai = $id";
//     })->where('id', '[0-9]|[1-9][0-9]|100');

//     Route::get('/dashboard', function () {
//         return '<h1>dashboard</h1>';
//     });
//     Route::redirect('/home', '/dashboard');

//     Route::prefix('/admin')->group(function () {
//         Route::get(' login', function () {
//             return "<h1> login</h1>";
//         });
//         Route::get('/dashboard', function () {
//             return "<h1> Dashboard</h1>";
//         });
//     });

//     route::get('/produk/detail', function () {

//         return "detail produk";
//     });

//     Route::get('/produk/{id}', function ($id) {

//         return "id produk = $id";
//     });

//     Route::get('/data-siswa', function () {

//         return 'halaman data siswa';
//     });

//     Route::get('/data-guru', function () {

//         return 'halaman data guru';
//     });
// });
