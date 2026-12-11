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

// Halaman Utama: Redirect ke Login atau Dashboard
Route::get('/', fn() => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

// Autentikasi Login & Logout
Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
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

// KELOMPOK TRANSAKSI MANUFAKTUR (Sesuai Referensi UI Foto)
Route::prefix('transaksi')->name('transaksi.')->group(function () {
    // Biaya Produksi & HPP Otomatis dengan AI Allocator
    Route::get('/biaya-produksi', [\App\Http\Controllers\BiayaProduksiController::class, 'index'])->name('biaya-produksi.index');
    Route::post('/biaya-produksi/allocate-ai', [\App\Http\Controllers\BiayaProduksiController::class, 'allocateWithAi'])->name('biaya-produksi.allocate-ai');
    Route::post('/biaya-produksi/simpan-harga', [\App\Http\Controllers\BiayaProduksiController::class, 'simpanHargaSaran'])->name('biaya-produksi.simpan-harga');

    // Riwayat Transaksi Penjualan (dari Kasir Virtual)
    Route::get('/penjualan', [\App\Http\Controllers\PenjualanController::class, 'index'])->name('penjualan.index');
    Route::get('/penjualan/{id}', [\App\Http\Controllers\PenjualanController::class, 'show'])->name('penjualan.show');

    // Pembelian Bahan Baku (Pasar / Tanpa Supplier)
    Route::get('/pembelian', [\App\Http\Controllers\PembelianController::class, 'index'])->name('pembelian.index');
    Route::post('/pembelian', [\App\Http\Controllers\PembelianController::class, 'store'])->name('pembelian.store');
});

// KELOMPOK AKUNTANSI
Route::prefix('akuntansi')->name('akuntansi.')->group(function () {
    Route::get('/jurnal', [\App\Http\Controllers\JurnalController::class, 'index'])->name('jurnal.index');
    Route::get('/buku-besar', [\App\Http\Controllers\JurnalController::class, 'bukuBesar'])->name('buku-besar.index');
    Route::get('/coa', [\App\Http\Controllers\CoaController::class, 'index'])->name('coa.index');
    Route::post('/coa', [\App\Http\Controllers\CoaController::class, 'store'])->name('coa.store');
});

// Alias langsung untuk kemudahan akses
Route::get('/biaya-produksi', fn() => redirect()->route('transaksi.biaya-produksi.index'));
Route::get('/kalkulator-hpp', fn() => redirect()->route('transaksi.biaya-produksi.index'));

// Kasir Virtual / Penjualan (Image-based POS)
Route::get('/pos', function () {
    $products = \App\Models\Produk::where('status_aktif', true)
        ->orWhereNull('status_aktif')
        ->orderBy('nama_produk', 'asc')
        ->get()
        ->map(function ($p) {
            $stokTersedia = (float) ($p->stok ?? $p->jumlah_produk ?? 0);
            return [
                'id_produk'     => $p->id_produk,
                'nama_produk'   => $p->nama_produk,
                'kategori'      => $p->kategori ?? 'pangan',
                'harga_jual'    => (float) ($p->harga_jual ?? 0),
                'stok'          => $stokTersedia,
                'jumlah_produk' => (int) ($p->jumlah_produk ?? $stokTersedia),
                'satuan'        => $p->satuan ?? 'unit',
                'gambar_url'    => $p->gambar_url ?: '/images/placeholder-product.svg',
            ];
        });

    return view('pos.index', compact('products'));
})->name('pos.index');
Route::post('/pos/checkout', [\App\Http\Controllers\PenjualanController::class, 'checkout'])->name('pos.checkout');
Route::get('/kasir-virtual', fn() => redirect()->route('pos.index'))->name('kasir.virtual');
});

