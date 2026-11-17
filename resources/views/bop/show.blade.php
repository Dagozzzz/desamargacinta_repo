@extends('layouts.app')

@section('title', 'Detail Biaya Overhead - ' . $item->komponen_biaya)
@section('page_title', 'Master Data / 5. Biaya Overhead Pabrik (BOP) / Detail')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('master.bop.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar BOP
        </a>
        <a href="{{ route('master.bop.edit', $item->id_bop) }}" class="inline-flex items-center px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg transition">
            <i class="fa-solid fa-pencil mr-1"></i> Edit
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
        <div class="flex items-center space-x-4 pb-4 border-b border-slate-100">
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <div>
                <span class="text-xs font-mono font-bold text-slate-400">ID BOP #{{ $item->id_bop }}</span>
                <h1 class="text-xl font-bold text-slate-900">{{ $item->komponen_biaya }}</h1>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900">
            <span class="text-[11px] font-semibold text-rose-700 uppercase tracking-wider block">Total Biaya Overhead Pabrik</span>
            <span class="text-2xl font-extrabold font-mono text-rose-800 block mt-1">
                Rp {{ number_format($item->total_biaya, 0, ',', '.') }}
            </span>
        </div>
    </div>

</div>
@endsection
