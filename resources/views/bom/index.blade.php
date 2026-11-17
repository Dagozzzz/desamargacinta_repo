@extends('layouts.app')

@section('title', 'Master Data Bill of Material (BOM)')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Master Data Bill of Material (BOM)</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola daftar formula kebutuhan bahan baku (Bill of Materials) untuk proses produksi manufaktur.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('bom.create') }}" class="inline-flex items-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-sm hover:shadow transition-all">
                <i class="fa-solid fa-circle-plus mr-2"></i> Tambah Master BOM
            </a>
        </div>
    </div>

    <!-- Stats Overview Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <!-- Card 1 -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Formula BOM</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($totalBom) }}</p>
                <p class="text-xs text-slate-400 mt-1">Item BOM terdaftar</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-sitemap"></i>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Master Detail BOM</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($totalDetailBom) }}</p>
                <p class="text-xs text-slate-400 mt-1">Komponen rincian bahan baku</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Produk Terhubung</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($totalProdukTerhubung) }}</p>
                <p class="text-xs text-slate-400 mt-1">Produk jadi menggunakan BOM</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-box-open"></i>
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('bom.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </div>
                <input type="text" 
                       name="search" 
                       value="{{ $search }}" 
                       placeholder="Cari berdasarkan nama BOM, bahan baku, satuan, atau produk..." 
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
            </div>
            <div class="flex items-center space-x-2">
                <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-xl transition shadow-sm">
                    Filter
                </button>
                @if(!empty($search))
                    <a href="{{ route('bom.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-medium rounded-xl transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- BOM Data Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50/75 border-b border-slate-200 text-xs uppercase font-semibold text-slate-500 tracking-wider">
                    <tr>
                        <th class="py-4 px-4 text-center w-16">ID BOM</th>
                        <th class="py-4 px-4">Nama Item (BOM)</th>
                        <th class="py-4 px-4 text-center">Kuantitas Output</th>
                        <th class="py-4 px-4">Komponen Bahan Baku</th>
                        <th class="py-4 px-4 text-center">Kebutuhan Bahan</th>
                        <th class="py-4 px-4 text-right">Harga Satuan Bahan</th>
                        <th class="py-4 px-4 text-right">Total Biaya Bahan</th>
                        <th class="py-4 px-4 text-center">Produk Terkait</th>
                        <th class="py-4 px-4 text-center w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-normal">
                    @forelse($boms as $item)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <!-- ID BOM -->
                            <td class="py-3.5 px-4 text-center font-mono font-medium text-slate-700">
                                #{{ $item->id_bom }}
                            </td>

                            <!-- Nama Item -->
                            <td class="py-3.5 px-4">
                                <a href="{{ route('bom.show', $item->id_bom) }}" class="font-semibold text-slate-900 hover:text-brand-600 transition">
                                    {{ $item->nama_item }}
                                </a>
                                <span class="block text-xs text-slate-400 mt-0.5">Ref Detail BOM: #{{ $item->id_detail_bom }}</span>
                            </td>

                            <!-- Kuantitas & Satuan -->
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                    {{ rtrim(rtrim(number_format($item->kuantitas, 2, ',', '.'), '0'), ',') }} {{ $item->satuan }}
                                </span>
                            </td>

                            <!-- Nama Bahan Baku (dari Detail BOM) -->
                            <td class="py-3.5 px-4">
                                @if($item->detailBom)
                                    <div class="font-medium text-slate-800">
                                        <i class="fa-solid fa-seedling text-emerald-500 mr-1 text-xs"></i>
                                        {{ $item->detailBom->nama_bahan_baku }}
                                    </div>
                                @else
                                    <span class="text-xs text-rose-500 italic">Detail BOM belum terhubung</span>
                                @endif
                            </td>

                            <!-- Kebutuhan Bahan -->
                            <td class="py-3.5 px-4 text-center font-medium text-slate-700">
                                @if($item->detailBom)
                                    {{ rtrim(rtrim(number_format($item->detailBom->jumlah_kebutuhan, 2, ',', '.'), '0'), ',') }} {{ $item->detailBom->satuan }}
                                @else
                                    -
                                @endif
                            </td>

                            <!-- Harga Satuan Bahan -->
                            <td class="py-3.5 px-4 text-right font-mono text-slate-700">
                                @if($item->detailBom)
                                    Rp {{ number_format($item->detailBom->harga_satuan, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>

                            <!-- Total Biaya Bahan (Derived Attribute in ERD) -->
                            <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-700 bg-emerald-50/30">
                                @if($item->detailBom)
                                    Rp {{ number_format($item->detailBom->total_biaya_bahan, 0, ',', '.') }}
                                @else
                                    Rp 0
                                @endif
                            </td>

                            <!-- Produk Terkait -->
                            <td class="py-3.5 px-4 text-center">
                                @if($item->produk->count() > 0)
                                    <div class="flex flex-col gap-1 items-center">
                                        @foreach($item->produk as $prod)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-amber-50 text-amber-800 border border-amber-200">
                                                <i class="fa-solid fa-box text-[9px] mr-1"></i> {{ $prod->nama_produk }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400 italic">Belum ada</span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center space-x-1.5">
                                    <!-- Detail -->
                                    <a href="{{ route('bom.show', $item->id_bom) }}" 
                                       title="Lihat Detail BOM"
                                       class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-900 inline-flex items-center justify-center transition">
                                        <i class="fa-regular fa-eye text-xs"></i>
                                    </a>

                                    <!-- Edit -->
                                    <a href="{{ route('bom.edit', $item->id_bom) }}" 
                                       title="Edit BOM"
                                       class="w-8 h-8 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 hover:text-blue-800 inline-flex items-center justify-center transition">
                                        <i class="fa-solid fa-pencil text-xs"></i>
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('bom.destroy', $item->id_bom) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus Master BOM \'{{ $item->nama_item }}\'? Tindakan ini tidak dapat dibatalkan.');"
                                          class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                title="Hapus BOM"
                                                class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 hover:text-rose-800 inline-flex items-center justify-center transition">
                                            <i class="fa-regular fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center">
                                <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-2xl">
                                    <i class="fa-solid fa-folder-open"></i>
                                </div>
                                <h3 class="text-base font-semibold text-slate-800">Belum ada Master Data BOM</h3>
                                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                                    @if(!empty($search))
                                        Tidak ditemukan BOM yang sesuai dengan kata kunci pencarian "{{ $search }}".
                                    @else
                                        Mulai membuat formula Bill of Material untuk produk Anda sekarang.
                                    @endif
                                </p>
                                <div class="mt-4">
                                    <a href="{{ route('bom.create') }}" class="inline-flex items-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                                        <i class="fa-solid fa-plus mr-1.5"></i> Tambah BOM Sekarang
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($boms->hasPages())
            <div class="p-4 border-t border-slate-200 bg-slate-50/50">
                {{ $boms->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
