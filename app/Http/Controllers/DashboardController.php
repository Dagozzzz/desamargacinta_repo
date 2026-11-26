<?php

namespace App\Http\Controllers;

use App\Models\BillOfMaterial;
use App\Models\Produk;
use App\Models\BahanBaku;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBom = BillOfMaterial::count();
        $totalProduk = Produk::count();
        $totalBahanBaku = BahanBaku::count();
        $recentBoms = BillOfMaterial::with(['details', 'produk'])->latest()->take(5)->get();
        $lowStockProducts = Produk::where('stok', '<=', 10)
            ->orderBy('stok', 'asc')
            ->get();

        return view('dashboard', compact('totalBom', 'totalProduk', 'totalBahanBaku', 'recentBoms', 'lowStockProducts'));
    }
}
