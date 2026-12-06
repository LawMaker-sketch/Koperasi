<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Authentication
Route::get('/', [AuthController::class, 'showLoginForm'])->name('home');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/live-status', [DashboardController::class, 'liveStatus'])->name('dashboard.live-status');

    // Data Barang
    Route::prefix('barang')->name('barang.')->group(function () {
        Route::get('/', [BarangController::class, 'index'])->name('index');
        Route::post('/', [BarangController::class, 'store'])->name('store');
        Route::put('/{barang}', [BarangController::class, 'update'])->name('update');
        Route::delete('/{barang}', [BarangController::class, 'destroy'])->name('destroy');
        Route::post('/{barang}/upload-foto', [BarangController::class, 'uploadFoto'])->name('upload-foto');
    });

    // Kasir POS
    Route::prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/', [KasirController::class, 'index'])->name('index');
        Route::post('/checkout', [KasirController::class, 'checkout'])->name('checkout');
    });

    // Transaksi & Struk
    Route::prefix('transaksi')->name('transaksi.')->group(function () {
        Route::get('/', [TransaksiController::class, 'index'])->name('index');
        Route::get('/{transaksi}/berhasil', [TransaksiController::class, 'sukses'])->name('sukses');
        Route::get('/{transaksi}/cetak', [TransaksiController::class, 'cetak'])->name('cetak');
    });

    // Catatan Keuangan
    Route::prefix('keuangan')->name('keuangan.')->group(function () {
        Route::get('/', [KeuanganController::class, 'index'])->name('index');
        Route::post('/', [KeuanganController::class, 'store'])->name('store');
        Route::delete('/{keuangan}', [KeuanganController::class, 'destroy'])->name('destroy');
    });

    // Laporan Koperasi
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::post('/kirim-yayasan', [LaporanController::class, 'kirimYayasan'])->name('kirim-yayasan');
        Route::get('/export-csv', [LaporanController::class, 'exportCsv'])->name('export-csv');
    });

    // Pengaturan Sistem
    Route::prefix('pengaturan')->name('pengaturan.')->group(function () {
        Route::get('/', [PengaturanController::class, 'index'])->name('index');
        Route::post('/profil', [PengaturanController::class, 'updateProfil'])->name('update-profil');
        Route::post('/password', [PengaturanController::class, 'updatePassword'])->name('update-password');
        Route::post('/laporan', [PengaturanController::class, 'updateLaporan'])->name('update-laporan');
        Route::post('/user', [PengaturanController::class, 'storeUser'])->name('store-user');
        Route::delete('/user/{user}', [PengaturanController::class, 'destroyUser'])->name('destroy-user');
    });

    // Data Anggota Koperasi (Siswa & Guru)
    Route::prefix('anggota')->name('anggota.')->group(function () {
        Route::get('/', [AnggotaController::class, 'index'])->name('index');
        Route::post('/', [AnggotaController::class, 'store'])->name('store');
        Route::put('/{anggota}', [AnggotaController::class, 'update'])->name('update');
        Route::post('/{anggota}/bayar-kasbon', [AnggotaController::class, 'bayarKasbon'])->name('bayar-kasbon');
        Route::delete('/{anggota}', [AnggotaController::class, 'destroy'])->name('destroy');
    });
});
