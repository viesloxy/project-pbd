<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
// Master
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\MarginPenjualanController;
// Transaksi
use App\Http\Controllers\PengadaanController; 
use App\Http\Controllers\PenerimaanController; 
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\KartuStokController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


Route::get('/cek-koneksi', [AuthController::class, 'cekKoneksi'])->name('site.cek-koneksi');

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


// Protected Routes (Require Authentication)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Master Data Routes
    Route::prefix('master')->group(function () {
        Route::resource('role', RoleController::class);
        Route::resource('user', UserController::class);
        Route::resource('vendor', VendorController::class);
        Route::resource('satuan', SatuanController::class);
        
        // Barang
        Route::post('barang/{barang}/toggle-status', [BarangController::class, 'toggleStatus'])
             ->name('barang.toggleStatus');
        Route::resource('barang', BarangController::class);
        
        // Margin Penjualan
        Route::resource('margin', MarginPenjualanController::class);
    });
    
    // Transaksi Routes
    Route::prefix('transaksi')->group(function () {
        
        // --- Pengadaan ---
        Route::get('pengadaan/barang-list', [PengadaanController::class, 'getBarangList'])
             ->name('pengadaan.getBarangList');
             
        // --- INI RUTE BARU UNTUK TOMBOL SUBMIT ---
        Route::post('pengadaan/{pengadaan}/submit', [PengadaanController::class, 'submit'])
             ->name('pengadaan.submit');
        // -----------------------------------------
             
        Route::resource('pengadaan', PengadaanController::class)->only([
            'index', 'create', 'store', 'show', 'destroy'
        ]);
        
        // --- Penerimaan ---
        Route::get('penerimaan/get-pengadaan-details/{pengadaan}', [PenerimaanController::class, 'getPengadaanDetails'])
             ->name('penerimaan.getPengadaanDetails');
        
        Route::resource('penerimaan', PenerimaanController::class)->except([
             'edit', 'update' 
        ]);

        // --- Penjualan ---
        Route::get('penjualan/get-barang', [PenjualanController::class, 'getBarangList'])
            ->name('penjualan.getBarangList');

        Route::resource('penjualan', PenjualanController::class)->only([
            'index', 'create', 'store', 'show', 'destroy'
        ]);
        
        // --- Kartu Stok ---
        Route::get('kartu-stok', [KartuStokController::class, 'index'])
             ->name('kartu-stok.index');
    });
});