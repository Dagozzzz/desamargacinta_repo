@extends('layouts.app')

@section('title', 'Edit Bahan Baku - #' . $item->id_bahan_baku)
@section('page_title', 'Master Data / 2. Bahan Baku (BBB) / Edit')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('master.bahan-baku.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar Bahan Baku
        </a>
    </div>

    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Bahan Baku #{{ $item->id_bahan_baku }}</h1>
        <p class="text-sm text-slate-500 mt-1">Perbarui informasi spesifikasi atau harga beli satuan bahan.</p>
    </div>

    <form action="{{ route('master.bahan-baku.update', $item->id_bahan_baku) }}" method="POST" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <div>
                <label for="nama_bahan_baku" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nama Bahan Baku <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       name="nama_bahan_baku" 
                       id="nama_bahan_baku" 
                       value="{{ old('nama_bahan_baku', $item->nama_bahan_baku) }}" 
                       required 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500 transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="satuan" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Satuan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="satuan" 
                           id="satuan" 
                           value="{{ old('satuan', $item->satuan) }}" 
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500 transition">
                </div>

                <div>
                    <label for="harga_beli" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Harga Beli Satuan (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-xs font-semibold text-slate-400">
                            Rp
                        </div>
                        <input type="number" 
                               step="0.01" 
                               min="0" 
                               name="harga_beli" 
                               id="harga_beli" 
                               value="{{ old('harga_beli', $item->harga_beli) }}" 
                               required 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 font-mono text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500 transition">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end space-x-3 pt-3 border-t border-slate-100">
            <a href="{{ route('master.bahan-baku.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium transition shadow-sm">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold transition shadow-sm hover:shadow flex items-center">
                <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Perubahan
            </button>
        </div>

    </form>

</div>
@endsection
