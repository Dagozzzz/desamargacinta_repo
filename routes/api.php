<?php

use App\Http\Controllers\Api\PosApiController;
use Illuminate\Support\Facades\Route;

// Rute API Kasir Visual & POS Offline (AK-01, AK-04, KF-009 s.d. KF-015)
Route::middleware(['auth:sanctum'])->prefix('pos')->group(function () {
    Route::get('/catalog', [PosApiController::class, 'catalog']);
    Route::post('/checkout', [PosApiController::class, 'checkout']);
    Route::post('/sync', [PosApiController::class, 'batchSync']);
    Route::post('/expense', [PosApiController::class, 'storeExpense']);
    Route::post('/voice-parse', [PosApiController::class, 'parseVoice']);
});
