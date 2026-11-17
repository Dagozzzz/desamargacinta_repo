@extends('layouts.app')

@section('title', 'Edit Produk Jadi - #' . $item->id_produk)
@section('page_title', 'Master Data / 3. Produk Jadi / Edit')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('master.produk.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar Produk
        </a>
    </div>

    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Produk Jadi #{{ $item->id_produk }}</h1>
        <p class="text-sm text-slate-500 mt-1">Perbarui data nama produk atau formula BOM yang digunakan.</p>
    </div>

    <form action="{{ route('master.produk.update', $item->id_produk) }}" method="POST" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <div>
                <label for="nama_produk" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nama Produk Jadi <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       name="nama_produk" 
                       id="nama_produk" 
                       value="{{ old('nama_produk', $item->nama_produk) }}" 
                       required 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>

            <div>
                <label for="id_bom" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Formula BOM Terkait
                </label>
                <select name="id_bom" id="id_bom" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <option value="">-- Pilih Formula BOM (Opsional) --</option>
                    @foreach($daftarBom as $b)
                        <option value="{{ $b->id_bom }}" {{ old('id_bom', $item->id_bom) == $b->id_bom ? 'selected' : '' }}>
                            #{{ $b->id_bom }} - {{ $b->nama_item }} ({{ $b->kuantitas }} {{ $b->satuan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="jumlah_produk" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Jumlah Stok Fisik <span class="text-rose-500">*</span>
                </label>
                <input type="number" 
                       min="0" 
                       name="jumlah_produk" 
                       id="jumlah_produk" 
                       value="{{ old('jumlah_produk', $item->jumlah_produk) }}" 
                       required 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 font-mono text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>
        </div>

        <div class="flex items-center justify-end space-x-3 pt-3 border-t border-slate-100">
            <a href="{{ route('master.produk.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium transition shadow-sm">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition shadow-sm hover:shadow flex items-center">
                <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Perubahan
            </button>
        </div>

    </form>

</div>
@endsection
