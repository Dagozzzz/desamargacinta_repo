@extends('layouts.app')

@section('title', 'Detail BOM - ' . $bom->nama_item)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Breadcrumb & Nav -->
    <div class="flex items-center justify-between">
        <nav class="flex text-xs text-slate-500 space-x-2" aria-label="Breadcrumb">
            <a href="{{ route('bom.index') }}" class="hover:text-brand-600 transition">Master BOM</a>
            <span>/</span>
            <span class="text-slate-800 font-medium">#{{ $bom->id_bom }} - {{ $bom->nama_item }}</span>
        </nav>
        <a href="{{ route('bom.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar
        </a>
    </div>

    <!-- Header Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-start space-x-4">
                <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-700 flex items-center justify-center text-2xl font-bold border border-brand-200 shadow-sm">
                    <i class="fa-solid fa-sitemap"></i>
                </div>
                <div>
                    <div class="flex items-center space-x-2">
                        <span class="text-xs font-mono font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600">ID BOM #{{ $bom->id_bom }}</span>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Master Formula Aktif</span>
                    </div>
                    <h1 class="text-2xl font-bold text-slate-900 mt-1">{{ $bom->nama_item }}</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Spesifikasi Kebutuhan Bahan Baku Produksi</p>
                </div>
            </div>

            <!-- Action buttons -->
            <div class="flex items-center space-x-2">
                <a href="{{ route('bom.edit', $bom->id_bom) }}" class="inline-flex items-center px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold rounded-xl transition">
                    <i class="fa-solid fa-pencil mr-1.5"></i> Edit BOM
                </a>
                <form action="{{ route('bom.destroy', $bom->id_bom) }}" 
                      method="POST" 
                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus Master BOM \'{{ $bom->nama_item }}\'? Tindakan ini tidak dapat dibatalkan.');"
                      class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold rounded-xl transition">
                        <i class="fa-regular fa-trash-can mr-1.5"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- 2 Column Grid Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Column 1: Header BOM Specification -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-100 text-slate-900 font-bold text-sm">
                <i class="fa-solid fa-clipboard-list text-brand-600"></i>
                <span>Spesifikasi Header BOM</span>
            </div>

            <dl class="divide-y divide-slate-100 text-xs">
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500">ID BOM</dt>
                    <dd class="font-mono font-semibold text-slate-900">#{{ $bom->id_bom }}</dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500">Nama Item Output</dt>
                    <dd class="font-semibold text-slate-900">{{ $bom->nama_item }}</dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500">Kuantitas Standar</dt>
                    <dd class="font-semibold text-slate-900">{{ rtrim(rtrim(number_format($bom->kuantitas, 2, ',', '.'), '0'), ',') }}</dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500">Satuan Output</dt>
                    <dd class="font-semibold text-slate-900">{{ $bom->satuan }}</dd>
                </div>
                <div class="py-2.5 flex justify-between">
                    <dt class="text-slate-500">ID Detail BOM Terhubung</dt>
                    <dd class="font-mono font-semibold text-slate-900">#{{ $bom->id_detail_bom }}</dd>
                </div>
            </dl>
        </div>

        <!-- Column 2: Costing & Material Valuation (Derived in ERD) -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-100 text-slate-900 font-bold text-sm">
                <i class="fa-solid fa-calculator text-emerald-600"></i>
                <span>Kalkulasi Biaya Bahan Baku (ERD)</span>
            </div>

            @if($bom->detailBom)
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900">
                    <p class="text-xs uppercase font-semibold text-emerald-700 tracking-wider">Total Biaya Bahan Baku</p>
                    <p class="text-3xl font-extrabold font-mono mt-1 text-emerald-800">
                        Rp {{ number_format($bom->detailBom->total_biaya_bahan, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-emerald-600 mt-1">
                        Rumus ERD: {{ rtrim(rtrim(number_format($bom->detailBom->jumlah_kebutuhan, 2, ',', '.'), '0'), ',') }} {{ $bom->detailBom->satuan }} &times; Rp {{ number_format($bom->detailBom->harga_satuan, 0, ',', '.') }}
                    </p>
                </div>

                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 text-xs text-slate-600 flex justify-between items-center">
                    <span>Estimasi Biaya per {{ $bom->satuan }}:</span>
                    <span class="font-mono font-bold text-slate-900">
                        Rp {{ $bom->kuantitas > 0 ? number_format($bom->detailBom->total_biaya_bahan / $bom->kuantitas, 0, ',', '.') : 0 }} / {{ $bom->satuan }}
                    </span>
                </div>
            @else
                <div class="p-4 rounded-xl bg-rose-50 text-rose-700 text-xs">
                    Detail BOM tidak ditemukan.
                </div>
            @endif
        </div>

    </div>

    <!-- Detail BOM Breakdown Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center space-x-2.5 text-slate-900 font-bold text-sm">
                <i class="fa-solid fa-boxes-stacked text-blue-600"></i>
                <span>Komponen Rincian Bahan Baku (Detail BOM)</span>
            </div>
            @if($bom->detailBom)
                <span class="text-xs font-mono text-slate-400">ID Detail: #{{ $bom->detailBom->id_detail_bom }}</span>
            @endif
        </div>

        @if($bom->detailBom)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-500 uppercase font-semibold">
                        <tr>
                            <th class="py-3 px-4">Nama Bahan Baku</th>
                            <th class="py-3 px-4 text-center">Jumlah Kebutuhan</th>
                            <th class="py-3 px-4 text-center">Satuan Bahan</th>
                            <th class="py-3 px-4 text-right">Harga Satuan</th>
                            <th class="py-3 px-4 text-right">Subtotal Biaya</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr>
                            <td class="py-3.5 px-4 font-semibold text-slate-800">
                                {{ $bom->detailBom->nama_bahan_baku }}
                            </td>
                            <td class="py-3.5 px-4 text-center font-medium">
                                {{ rtrim(rtrim(number_format($bom->detailBom->jumlah_kebutuhan, 2, ',', '.'), '0'), ',') }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2 py-0.5 rounded bg-slate-100 font-medium text-slate-700">
                                    {{ $bom->detailBom->satuan }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono text-slate-700">
                                Rp {{ number_format($bom->detailBom->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-700">
                                Rp {{ number_format($bom->detailBom->total_biaya_bahan, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-xs text-slate-400 italic">Tidak ada rincian bahan baku yang terhubung.</p>
        @endif
    </div>

    <!-- Produk Terkait Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center space-x-2.5 text-slate-900 font-bold text-sm">
                <i class="fa-solid fa-box-open text-amber-600"></i>
                <span>Produk Jadi yang Menggunakan BOM Ini</span>
            </div>
            <span class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-600">
                {{ $bom->produk->count() }} Produk Terdaftar
            </span>
        </div>

        @if($bom->produk->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-500 uppercase font-semibold">
                        <tr>
                            <th class="py-3 px-4 w-20 text-center">ID Produk</th>
                            <th class="py-3 px-4">Nama Produk Jadi</th>
                            <th class="py-3 px-4 text-center">Jumlah Stok Produk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($bom->produk as $prod)
                            <tr>
                                <td class="py-3 px-4 text-center font-mono font-medium text-slate-600">
                                    #{{ $prod->id_produk }}
                                </td>
                                <td class="py-3 px-4 font-semibold text-slate-800">
                                    {{ $prod->nama_produk }}
                                </td>
                                <td class="py-3 px-4 text-center font-mono">
                                    {{ number_format($prod->jumlah_produk) }} Unit
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-6 text-slate-400 text-xs">
                <i class="fa-solid fa-inbox text-2xl mb-1 text-slate-300"></i>
                <p>Belum ada produk yang direlasikan ke BOM ini.</p>
            </div>
        @endif
    </div>

</div>
@endsection
