<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DetailPeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PerpanjanganController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/register', [RegisterController::class, 'showRegisterForm'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.store');
    
// Login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard (hanya bisa diakses jika sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/export-pdf', [DashboardController::class, 'exportPdf'])
        ->name('dashboard.export.pdf');

    // Resource routes
    Route::resource('users', UserController::class);
    Route::resource('anggota', AnggotaController::class);
    Route::get('/anggota/export/excel', 
        [AnggotaController::class, 'exportExcel']
    )->name('anggota.export.excel');

    Route::resource('buku', BukuController::class);
    Route::get('/buku/export/excel', [BukuController::class, 'exportExcel'])
        ->name('buku.export.excel');

    Route::resource('penerbit', PenerbitController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('jenis', JenisController::class);

    Route::resource('peminjaman', PeminjamanController::class)->only(['index','create','store','show','destroy']);
    Route::get('/peminjaman/export/excel', [PeminjamanController::class, 'exportExcel'])
        ->name('peminjaman.export.excel');

    Route::resource('detail-peminjaman', DetailPeminjamanController::class)->only(['store', 'destroy']);
    Route::resource('pengembalian', PengembalianController::class)->only(['store']);
    Route::resource('perpanjangan', PerpanjanganController::class)->only(['store']);
});



// Route::controller(UserController::class)->group(function () {
//     Route::get('users', 'index')->name('users.index');
//     Route::get('users/create', 'create')->name('users.create');
//     Route::post('users', 'store')->name('users.store');
//     Route::get('users/{user}/edit', 'edit')->name('users.edit');
//     Route::put('users/{user}', 'update')->name('users.update');
//     Route::delete('users/{user}', 'destroy')->name('users.destroy');
// });