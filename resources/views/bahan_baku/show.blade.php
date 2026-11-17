@extends('layouts.app')

@section('title', 'Detail Bahan Baku - ' . $item->nama_bahan_baku)
@section('page_title', 'Master Data / 2. Bahan Baku (BBB) / Detail')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('master.bahan-baku.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar Bahan Baku
        </a>
        <div class="flex items-center space-x-2">
            <a href="{{ route('master.bahan-baku.edit', $item->id_bahan_baku) }}" class="inline-flex items-center px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg transition">
                <i class="fa-solid fa-pencil mr-1"></i> Edit
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
        <div class="flex items-center space-x-4 pb-4 border-b border-slate-100">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-seedling"></i>
            </div>
            <div>
                <span class="text-xs font-mono font-bold text-slate-400">ID #{{ $item->id_bahan_baku }}</span>
                <h1 class="text-xl font-bold text-slate-900">{{ $item->nama_bahan_baku }}</h1>
            </div>
        </div>

        <dl class="grid grid-cols-2 gap-4 text-xs">
            <div>
                <span class="text-slate-400 block mb-0.5">Satuan Ukur:</span>
                <span class="font-bold text-slate-800">{{ $item->satuan }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-0.5">Harga Beli Satuan:</span>
                <span class="font-bold font-mono text-emerald-700 text-sm">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</span>
            </div>
        </dl>
    </div>

</div>
@endsection
