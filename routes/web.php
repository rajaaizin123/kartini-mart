<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\BarangController as AdminBarang;
use App\Http\Controllers\Admin\StokController as AdminStok;
use App\Http\Controllers\Admin\SupplierController as AdminSupplier;
use App\Http\Controllers\Admin\PengadaanBarangController as AdminPengadaan;
use App\Http\Controllers\Admin\LaporanController as AdminLaporan;
use App\Http\Controllers\Owner\LaporanController;
use App\Http\Middleware\RoleMiddleware;

//Route::get('/', function () {
//    return view('welcome');
//});

Route::get('/login', [AuthController::class, 'index'])->name('login.index');
Route::get('/', [AuthController::class, 'index'])->name('login.index');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// admin
Route::prefix('admin')->name('admin.')->middleware([RoleMiddleware::class.':admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    
    // Barang (Product) routes
    Route::get('/barang', [AdminBarang::class, 'index'])->name('barang.index');
    Route::post('/barang', [AdminBarang::class, 'store'])->name('barang.store');
    Route::put('/barang/{id}', [AdminBarang::class, 'update'])->name('barang.update');
    Route::delete('/barang/{id}', [AdminBarang::class, 'destroy'])->name('barang.destroy');
    Route::get('/barang/search', [AdminBarang::class, 'search'])->name('barang.search');
    Route::get('/barang/check-kode/{kode}', [AdminBarang::class, 'checkKode'])->name('barang.checkKode');
    
    // Stok (Stock) routes
    Route::get('/stok', [AdminStok::class, 'index'])->name('stok.index');
    Route::patch('/stok/{id}', [AdminStok::class, 'update'])->name('stok.update');

    // Supplier
    Route::get('/supplier', [AdminSupplier::class, 'index'])->name('supplier.index');
    Route::get('/supplier/create', [AdminSupplier::class, 'create'])->name('supplier.create');
    Route::post('/supplier', [AdminSupplier::class, 'store'])->name('supplier.store');
    Route::put('/supplier/{id}', [AdminSupplier::class, 'update'])->name('supplier.update');
    Route::delete('/supplier/{id}', [AdminSupplier::class, 'destroy'])->name('supplier.destroy');
    Route::get('/supplier/check-field/{field}/{value}', [AdminSupplier::class, 'checkField'])->name('supplier.checkField');


    // Pengadaan
    Route::get('/pengadaan', [AdminPengadaan::class, 'index'])->name('pengadaan.index');
    Route::get('/pengadaan/create', [AdminPengadaan::class, 'create'])->name('pengadaan.create');
    Route::post('/pengadaan', [AdminPengadaan::class, 'store'])->name('pengadaan.store');
    Route::get('/pengadaan/{id}', [AdminPengadaan::class, 'show'])->name('pengadaan.show');

    // laporan
    Route::get('/laporan', [AdminLaporan::class, 'index'])->name('laporan.index');
    Route::get('/laporan/penjualan', [AdminLaporan::class, 'penjualan'])->name('laporan.penjualan');
    Route::get('/laporan/stok', [AdminLaporan::class, 'stok'])->name('laporan.stok');
    Route::get('/laporan/export-pdf', [AdminLaporan::class, 'exportPDF'])->name('laporan.export');
});

// Kasir routes - protected by RoleMiddleware
Route::prefix('kasir')->name('kasir.')->middleware([RoleMiddleware::class.':kasir'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Kasir\DashboardController::class, 'index'])->name('dashboard');
    
    // Penjualan routes
    Route::get('/penjualan', [\App\Http\Controllers\Kasir\PenjualanController::class, 'index'])->name('penjualan.index');
    Route::get('/penjualan/create', [\App\Http\Controllers\Kasir\PenjualanController::class, 'create'])->name('penjualan.create');
    Route::post('/penjualan', [\App\Http\Controllers\Kasir\PenjualanController::class, 'store'])->name('penjualan.store');
    Route::get('/penjualan/{id}', [\App\Http\Controllers\Kasir\PenjualanController::class, 'show'])->name('penjualan.show');
    Route::get('/penjualan/barcode/{barcode}', [\App\Http\Controllers\Kasir\PenjualanController::class, 'getBarangByBarcode'])->name('penjualan.barcode');
});

// owner
// Owner routes - protected by RoleMiddleware
Route::prefix('owner')->name('owner.')->middleware([RoleMiddleware::class.':owner'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Owner\DashboardController::class, 'index'])->name('dashboard');
    
    // Laporan routes
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/penjualan', [LaporanController::class, 'penjualan'])->name('laporan.penjualan');
    Route::get('/laporan/stok', [LaporanController::class, 'stok'])->name('laporan.stok');
    Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPDF'])->name('laporan.export');
});

// Supplier routes - protected by RoleMiddleware
Route::prefix('supplier')->name('supplier.')->middleware([RoleMiddleware::class.':supplier'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Supplier\DashboardController::class, 'index'])->name('dashboard');
    
    // Pengajuan routes
    Route::get('/pengajuan', [\App\Http\Controllers\Supplier\PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{id}', [\App\Http\Controllers\Supplier\PengajuanController::class, 'show'])->name('pengajuan.show');
    Route::post('/pengajuan/{id}/approve', [\App\Http\Controllers\Supplier\PengajuanController::class, 'approve'])->name('pengajuan.approve');
    Route::post('/pengajuan/{id}/reject', [\App\Http\Controllers\Supplier\PengajuanController::class, 'reject'])->name('pengajuan.reject');
    
    // Riwayat routes
    Route::get('/riwayat', [\App\Http\Controllers\Supplier\RiwayatController::class, 'index'])->name('riwayat.index');
    
    // Profil route
    Route::get('/profil', [\App\Http\Controllers\Supplier\ProfilController::class, 'index'])->name('profil');
});
