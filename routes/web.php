<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BillOfMaterialController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\BiayaTenagaKerjaController;
use App\Http\Controllers\BiayaOverheadPabrikController;
use App\Http\Controllers\BomController;
use App\Http\Controllers\DetailBomController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Utama: Redirect ke Dashboard
Route::get('/', fn() => redirect()->route('dashboard'));

// DASHBOARD UTAMA
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// KELOMPOK MASTER DATA MANUFAKTUR (Sidebar Kiri)
Route::prefix('master')->name('master.')->group(function () {
    // 1. Bill of Material (BOM)
    Route::resource('bill-of-material', BillOfMaterialController::class);

    // 2. Bahan Baku (BBB)
    Route::resource('bahan-baku', BahanBakuController::class);

    // 3. Produk Jadi
    Route::resource('produk', ProdukController::class);

    // 4. Biaya Tenaga Kerja Langsung (BTKL)
    Route::resource('btkl', BiayaTenagaKerjaController::class);

    // 5. Biaya Overhead Pabrik (BOP)
    Route::resource('bop', BiayaOverheadPabrikController::class);
});

// Legacy BOM fallback compatibility
Route::resource('bom', BomController::class);
Route::resource('detail-bom', DetailBomController::class);

// FITUR BARU: Kasir Virtual (Image-based POS)
Route::get('/kasir-virtual', function () {
    return view('pos.index');
})->name('kasir.virtual');

