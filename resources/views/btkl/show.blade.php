@extends('layouts.app')

@section('title', 'Detail BTKL - ' . $item->pekerja)
@section('page_title', 'Master Data / 4. Biaya Tenaga Kerja Langsung (BTKL) / Detail')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

@php $btklId = $item->id_btkl ?? $item->id_btk; @endphp

    <div class="flex items-center justify-between">
        <a href="{{ route('master.btkl.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar BTKL
        </a>
        <a href="{{ route('master.btkl.edit', $btklId) }}" class="inline-flex items-center px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg transition">
            <i class="fa-solid fa-pencil mr-1"></i> Edit
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
        <div class="flex items-center space-x-4 pb-4 border-b border-slate-100">
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-user-gear"></i>
            </div>
            <div>
                <span class="text-xs font-mono font-bold text-slate-400">ID BTK #{{ $btklId }}</span>
                <h1 class="text-xl font-bold text-slate-900">{{ $item->pekerja }}</h1>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Jam Kerja / Batch</span>
                <span class="text-xl font-extrabold font-mono text-slate-800 block mt-1">
                    {{ rtrim(rtrim(number_format((float) ($item->jam_kerja ?: 1), 2, ',', '.'), '0'), ',') }} Jam
                </span>
            </div>
            <div class="p-4 rounded-xl bg-purple-50 border border-purple-200 text-purple-900">
                <span class="text-[11px] font-semibold text-purple-700 uppercase tracking-wider block">Tarif Upah Per Jam</span>
                <span class="text-xl font-extrabold font-mono text-purple-800 block mt-1">
                    Rp {{ number_format($item->tarif_per_jam, 0, ',', '.') }}
                </span>
            </div>
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900">
                <span class="text-[11px] font-semibold text-emerald-700 uppercase tracking-wider block">Total BTKL / Batch</span>
                <span class="text-xl font-extrabold font-mono text-emerald-800 block mt-1">
                    Rp {{ number_format((float) $item->total_btkl, 0, ',', '.') }}
                </span>
            </div>
        </div>

        @if($item->billOfMaterial)
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-700">
                        <i class="fa-solid fa-sitemap text-purple-600 mr-1.5"></i>
                        Terhubung ke BOM: {{ $item->billOfMaterial->kode_bom }} — {{ $item->billOfMaterial->nama_bom }}
                    </span>
                    <a href="{{ route('master.bill-of-material.show', $item->billOfMaterial->id) }}" class="text-xs font-semibold text-brand-700 hover:underline">
                        Lihat Detail BOM
                    </a>
                </div>
                <p class="text-xs text-slate-500">
                    Output standar: {{ rtrim(rtrim(number_format($item->billOfMaterial->kuantitas, 2, ',', '.'), '0'), ',') }} {{ $item->billOfMaterial->satuan }} | Komponen: {{ $item->billOfMaterial->details->pluck('nama_bahan_baku')->join(', ') ?: '-' }}
                </p>
            </div>
        @endif
    </div>

</div>
@endsection
