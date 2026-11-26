@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Manufaktur')

@section('content')
<div class="space-y-6">

    <!-- Hero Greeting Card -->
    <div class="bg-gradient-to-r from-slate-900 to-slate-800 text-white rounded-2xl p-6 sm:p-8 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-brand-500/20 text-brand-400 border border-brand-500/30 mb-3">
                <i class="fa-solid fa-chart-line mr-1.5"></i> Ringkasan Sistem ERP
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Selamat Datang di Sistem Manufaktur GTI</h1>
            <p class="text-sm text-slate-300 mt-2 max-w-xl">
                Kelola master formula bahan baku (Bill of Material), data produk jadi, dan perhitungan kebutuhan manufaktur secara terintegrasi.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('master.bill-of-material.index') }}" class="px-5 py-3 bg-brand-600 hover:bg-brand-500 text-white text-sm font-semibold rounded-xl shadow-sm transition flex items-center">
                <i class="fa-solid fa-sitemap mr-2"></i> Buka Master BOM
            </a>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <!-- Stat 1: Total BOM -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Formula BOM Terdaftar</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($totalBom) }}</p>
                <a href="{{ route('master.bill-of-material.index') }}" class="text-xs text-brand-600 hover:underline mt-1 inline-flex items-center">
                    Lihat Master BOM <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i>
                </a>
            </div>
            <div class="w-12 h-12 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-sitemap"></i>
            </div>
        </div>

        <!-- Stat 2: Total Produk -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Produk Jadi</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($totalProduk) }}</p>
                <p class="text-xs text-slate-400 mt-1">Item dalam inventaris</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-box-open"></i>
            </div>
        </div>

        <!-- Stat 3: Total Bahan Baku -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Bahan Baku</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($totalBahanBaku) }}</p>
                <p class="text-xs text-slate-400 mt-1">Komponen material siap pakai</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-seedling"></i>
            </div>
        </div>
    </div>

    <!-- Recent Bill of Material Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Formula Bill of Material Terbaru</h3>
                <p class="text-xs text-slate-500 mt-0.5">Daftar formula BOM yang baru saja ditambahkan ke sistem.</p>
            </div>
            <a href="{{ route('master.bill-of-material.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">
                Lihat Semua BOM &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500 tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Kode BOM</th>
                        <th class="py-3 px-4">Nama Formula BOM</th>
                        <th class="py-3 px-4">Produk Jadi</th>
                        <th class="py-3 px-4 text-center">Jml Komponen</th>
                        <th class="py-3 px-4 text-right">Total Biaya Komponen</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentBoms as $item)
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-4 font-mono font-medium text-slate-800">
                                <a href="{{ route('master.bill-of-material.show', $item->id) }}" class="text-brand-600 hover:underline">
                                    {{ $item->kode_bom }}
                                </a>
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-900">
                                {{ $item->nama_bom }}
                            </td>
                            <td class="py-3 px-4">
                                {{ $item->produk ? $item->produk->nama_produk : '-' }}
                            </td>
                            <td class="py-3 px-4 text-center font-medium">
                                {{ $item->details->count() }} Bahan
                            </td>
                            <td class="py-3 px-4 text-right font-mono font-bold text-emerald-700">
                                Rp {{ number_format($item->total_biaya, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-xs text-slate-400">
                                Belum ada data BOM. Silakan tambahkan melalui menu Master Data &gt; Bill of Material.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Peringatan Stok Menipis (Produk Jadi) -->
    <div class="bg-white rounded-2xl border {{ $lowStockProducts->isNotEmpty() ? 'border-amber-200' : 'border-slate-200' }} shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between {{ $lowStockProducts->isNotEmpty() ? 'bg-amber-50/60' : '' }}">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg {{ $lowStockProducts->isNotEmpty() ? 'bg-amber-100 text-amber-600' : 'bg-emerald-100 text-emerald-600' }} flex items-center justify-center">
                    <i class="fa-solid {{ $lowStockProducts->isNotEmpty() ? 'fa-triangle-exclamation' : 'fa-circle-check' }}"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 text-base">Peringatan Stok Menipis (Produk Jadi)</h3>
                    <p class="text-xs text-slate-500">Produk dengan sisa stok &le; 10 unit yang perlu segera diproduksi ulang</p>
                </div>
            </div>
            <a href="{{ route('master.produk.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">
                Kelola Produk &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500 tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Nama Produk</th>
                        <th class="py-3 px-4 text-center">Sisa Stok</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($lowStockProducts as $produk)
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-4 font-semibold text-slate-900">
                                <i class="fa-solid fa-box text-amber-500 mr-2"></i>
                                {{ $produk->nama_produk }}
                            </td>
                            <td class="py-3 px-4 text-center font-mono font-bold {{ $produk->stok <= 0 ? 'text-rose-600' : 'text-amber-700' }}">
                                {{ number_format((float) $produk->stok) }} {{ $produk->satuan ?? 'Unit' }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($produk->stok <= 0)
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-700">Habis</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Menipis</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-6 text-center text-xs text-slate-500">
                                <i class="fa-solid fa-circle-check text-emerald-500 mr-1"></i> Semua stok produk jadi masih aman (&gt; 10 unit).
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
