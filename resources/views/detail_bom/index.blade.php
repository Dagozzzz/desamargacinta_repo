@extends('layouts.app')

@section('title', 'Master Data Detail BOM')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Master Data Detail BOM</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola spesifikasi rincian kebutuhan dan estimasi biaya bahan baku manufaktur.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('detail-bom.create') }}" class="inline-flex items-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-sm hover:shadow transition-all">
                <i class="fa-solid fa-circle-plus mr-2"></i> Tambah Detail BOM
            </a>
        </div>
    </div>

    <!-- Stats Overview Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Item Detail BOM</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($totalDetailBom) }}</p>
                <p class="text-xs text-slate-400 mt-1">Komponen bahan baku terdaftar</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-list-check"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Akumulasi Nilai Kebutuhan Bahan</p>
                <p class="text-2xl font-extrabold text-emerald-700 mt-1">Rp {{ number_format($totalBiayaKeseluruhan, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-400 mt-1">Total Biaya Bahan seluruh komponen</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-coins"></i>
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('detail-bom.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </div>
                <input type="text" 
                       name="search" 
                       value="{{ $search }}" 
                       placeholder="Cari berdasarkan nama bahan baku atau satuan..." 
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
            </div>
            <div class="flex items-center space-x-2">
                <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-xl transition shadow-sm">
                    Filter
                </button>
                @if(!empty($search))
                    <a href="{{ route('detail-bom.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-medium rounded-xl transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50/75 border-b border-slate-200 text-xs uppercase font-semibold text-slate-500 tracking-wider">
                    <tr>
                        <th class="py-4 px-4 text-center w-20">ID Detail</th>
                        <th class="py-4 px-4">Nama Bahan Baku</th>
                        <th class="py-4 px-4 text-center">Jumlah Kebutuhan</th>
                        <th class="py-4 px-4 text-center">Satuan</th>
                        <th class="py-4 px-4 text-right">Harga Satuan</th>
                        <th class="py-4 px-4 text-right">Total Biaya Bahan (ERD)</th>
                        <th class="py-4 px-4 text-center">Digunakan di BOM</th>
                        <th class="py-4 px-4 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-normal">
                    @forelse($detailBoms as $item)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3.5 px-4 text-center font-mono font-medium text-slate-700">
                                #{{ $item->id_detail_bom }}
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900">
                                {{ $item->nama_bahan_baku }}
                            </td>
                            <td class="py-3.5 px-4 text-center font-medium">
                                {{ rtrim(rtrim(number_format($item->jumlah_kebutuhan, 2, ',', '.'), '0'), ',') }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-700 text-xs font-medium">
                                    {{ $item->satuan }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono text-slate-700">
                                Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-700 bg-emerald-50/30">
                                Rp {{ number_format($item->total_biaya_bahan, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($item->bom->count() > 0)
                                    <div class="flex flex-col gap-1 items-center">
                                        @foreach($item->bom as $b)
                                            <a href="{{ route('bom.show', $b->id_bom) }}" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-blue-50 text-blue-800 hover:underline">
                                                <i class="fa-solid fa-sitemap text-[9px] mr-1"></i> {{ $b->nama_item }}
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400 italic">Belum dipakai</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center space-x-1.5">
                                    <a href="{{ route('detail-bom.edit', $item->id_detail_bom) }}" 
                                       title="Edit Detail BOM"
                                       class="w-8 h-8 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 hover:text-blue-800 inline-flex items-center justify-center transition">
                                        <i class="fa-solid fa-pencil text-xs"></i>
                                    </a>
                                    <form action="{{ route('detail-bom.destroy', $item->id_detail_bom) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus Detail BOM \'{{ $item->nama_bahan_baku }}\'?');"
                                          class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                title="Hapus"
                                                class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 hover:text-rose-800 inline-flex items-center justify-center transition">
                                            <i class="fa-regular fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-500 text-xs">
                                Tidak ada data Detail BOM.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($detailBoms->hasPages())
            <div class="p-4 border-t border-slate-200 bg-slate-50/50">
                {{ $detailBoms->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
