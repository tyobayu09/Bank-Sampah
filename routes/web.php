<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController; 
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenarikanController;
use App\Http\Controllers\Auth\SiswaLoginController;
use App\Http\Controllers\JenisSampahController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\SiswaDashboardController;
use App\Http\Controllers\PenjualanSampahController; 
use App\Http\Controllers\RestokController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () { return view('welcome'); });
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 1. Siswa
    Route::resource('siswa', SiswaController::class)->parameters(['siswa' => 'siswa']);

    // 2. Koperasi (Produk & Pembelian)
    Route::resource('produk', ProdukController::class)->except(['show']);
    Route::get('/penarikan-saldo', [PenarikanController::class, 'create'])->name('penarikan.create');
    Route::post('/penarikan-saldo', [PenarikanController::class, 'store'])->name('penarikan.store');

    // 3. Laporan & Restok
    Route::get('/laporan-keuangan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak'); 
    Route::get('/laporan-keuangan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::resource('restok', RestokController::class);

    // === GROUP BANK SAMPAH ===
    
    // A. Jenis & Harga
    Route::resource('jenis-sampah', JenisSampahController::class)->except(['show']);
    
    // B. Transaksi Siswa
    Route::get('/transaksi-sampah', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi-sampah', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi-sampah/{transaksi}/edit', [TransaksiController::class, 'edit'])->name('transaksi.edit');
    Route::put('/transaksi-sampah/{transaksi}', [TransaksiController::class, 'update'])->name('transaksi.update');
    Route::delete('/transaksi-sampah/{transaksi}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');

    // C. Penjualan ke Pengepul (FITUR BULK SELL)
    // Letakkan rute 'bulk' SEBELUM resource agar tidak tertimpa
    Route::get('/penjualan/bulk', [PenjualanSampahController::class, 'createBulk'])->name('penjualan.create-bulk');
    Route::post('/penjualan/bulk', [PenjualanSampahController::class, 'storeBulk'])->name('penjualan.store-bulk');
    Route::resource('penjualan', PenjualanSampahController::class);
    Route::resource('restok', RestokController::class);
    
    
});

require __DIR__.'/auth.php';

// Rute Siswa
Route::post('/keluar', [SiswaLoginController::class, 'logout'])->middleware('auth:siswa')->name('siswa.logout');
Route::middleware(['auth:siswa'])->group(function () {
    Route::get('/home', [SiswaDashboardController::class, 'index'])->name('siswa.home');
    Route::get('/transaksi', [SiswaDashboardController::class, 'showTransaksi'])->name('siswa.transaksi');
    Route::get('/edukasi', function () { return view('siswa.edukasi'); })->name('siswa.edukasi');
    Route::get('/edukasi/{slug}', [SiswaDashboardController::class, 'showEdukasi'])->name('siswa.edukasi.show');
    
    

});