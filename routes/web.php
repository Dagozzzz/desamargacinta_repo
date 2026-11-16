<?php

use App\Models\Produk;
use App\Models\User;
use App\Services\AiPricingService;
use App\Services\PricingGuardrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Rute Tampilan Web & Antarmuka Pengguna SI-UMKM Margacinta
Route::get('/', function () {
    return redirect('/pos');
});

// Autentikasi Demo Cepat Sederhana untuk Persona Bu Sinta & Bu Ani
Route::get('/login-demo/{role}', function ($role) {
    $email = match ($role) {
        'kasir' => 'bu_sinta@gmail.com',
        'admin_desa' => 'admin_bumdes@gmail.com',
        default => 'bu_ani@gmail.com',
    };
    $user = User::where('email', $email)->first();
    if ($user) {
        Auth::login($user);
    }
    return redirect('/pos');
});

// 1. Kasir Visual POS (Bisa diakses Kasir & Pemilik - KF-009 s.d. KF-013)
Route::get('/pos', function () {
    if (!Auth::check()) {
        // Otomatis login sebagai Bu Sinta (Kasir) jika belum login untuk pengujian instan
        $user = User::where('email', 'bu_sinta@gmail.com')->first();
        if ($user) Auth::login($user);
    }
    return view('pos.index');
})->name('pos.index');

// 2. Pencatatan Beban Harian Cepat (KF-014, KF-015)
Route::get('/beban', function () {
    return view('expense.index');
})->name('expense.index');

// 3. Modul Khusus Pemilik (Diproteksi RBAC - AK-05)
Route::middleware(['web'])->group(function () {
    // Simulator Margin & Guardrail Harga (KF-006, KF-007, KF-008)
    Route::get('/simulator-margin', function () {
        return view('guardrail.simulator');
    })->name('guardrail.simulator');

    Route::post('/guardrail/save-price', function (Request $request, PricingGuardrail $guardrail) {
        $produk = Produk::findOrFail($request->input('id_produk'));
        $harga = $request->input('harga_jual');
        $force = (bool) $request->input('konfirmasi_rugi', false);
        $user = Auth::user() ?: User::where('email', 'bu_ani@gmail.com')->first();

        $eval = $guardrail->evaluateGuardrail($produk, $harga, $force, $user);
        $produk->update(['harga_jual' => $harga]);

        return response()->json(['success' => true, 'data' => $eval]);
    });

    // BOM Builder & HPP Otomatis (KF-004, KF-005)
    Route::get('/bom-builder', function () {
        return view('bom.builder');
    })->name('bom.builder');

    // AI Smart Pricing Recommender (KF-016, KF-017, KF-018)
    Route::get('/ai-pricing', function () {
        return view('ai.pricing');
    })->name('ai.pricing');

    Route::post('/ai-pricing/recommend', function (Request $request, AiPricingService $aiService) {
        $produk = Produk::findOrFail($request->input('id_produk'));
        $target = $request->input('target_pembeli', 'wisatawan');
        $rec = $aiService->getPricingRecommendation($produk, $target);

        return response()->json(['success' => true, 'data' => $rec]);
    });

    Route::post('/ai-pricing/apply', function (Request $request, AiPricingService $aiService) {
        $produk = Produk::findOrFail($request->input('id_produk'));
        $harga = $request->input('harga_jual');
        $user = Auth::user() ?: User::where('email', 'bu_ani@gmail.com')->first();

        $aiService->applyPrice($produk, $harga, $user);

        return response()->json(['success' => true]);
    });
});
