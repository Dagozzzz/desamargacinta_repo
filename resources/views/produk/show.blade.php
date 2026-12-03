@extends('layouts.app')

@section('title', 'Detail Produk - ' . $item->nama_produk)
@section('page_title', 'Master Data / 3. Produk Jadi / Detail')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('master.produk.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar Produk
        </a>
        <a href="{{ route('master.produk.edit', $item->id_produk) }}" class="inline-flex items-center px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg transition">
            <i class="fa-solid fa-pencil mr-1"></i> Edit
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
        <div class="flex items-center space-x-4 pb-4 border-b border-slate-100">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-box"></i>
            </div>
            <div>
                <span class="text-xs font-mono font-bold text-slate-400">ID Produk #{{ $item->id_produk }}</span>
                <h1 class="text-xl font-bold text-slate-900">{{ $item->nama_produk }}</h1>
            </div>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
            <div>
                <span class="text-slate-400 block mb-0.5">Formula BOM Terkait:</span>
                <span class="font-bold text-slate-800">
                    {{ $item->bom ? ($item->bom->nama_bom ?? $item->bom->nama_item ?? '-') : 'Belum dihubungkan' }}
                </span>
            </div>
            <div>
                <span class="text-slate-400 block mb-0.5">Harga Jual Per Unit:</span>
                <span class="font-bold font-mono text-emerald-700 text-sm">Rp {{ number_format((float) ($item->harga_jual ?? 0), 0, ',', '.') }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-0.5">Stok Fisik Tersedia:</span>
                <span class="font-bold font-mono text-blue-700 text-sm">{{ number_format((float) ($item->stok ?? $item->jumlah_produk ?? 0)) }} {{ $item->satuan ?? 'Unit' }}</span>
            </div>
        </dl>
    </div>

</div>
@endsection
