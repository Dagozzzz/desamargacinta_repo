@extends('layouts.app')

@section('title', 'Master Data Bill of Material (BOM)')
@section('page_title', 'Master Data / Bill of Material (BOM)')

@section('content')
<div class="space-y-6">

    <!-- Top Bar Title & Create Button -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Master Data Bill of Material (BOM)</h1>
            <p class="text-sm text-slate-500 mt-1">Daftar formula kebutuhan bahan baku manufaktur per unit produk.</p>
        </div>
        <a href="{{ route('master.bill-of-material.create') }}" class="inline-flex items-center px-4 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
            <i class="fa-solid fa-plus mr-2 text-xs"></i> Tambah Master BOM
        </a>
    </div>

    <!-- Filter & Search Card -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('master.bill-of-material.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </div>
                <input type="text" 
                       name="search" 
                       value="{{ $search }}" 
                       placeholder="Cari berdasarkan kode BOM, nama formula, produk jadi, atau bahan baku..." 
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
            </div>
            <div class="flex items-center space-x-2">
                <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-xl transition">
                    Filter
                </button>
                @if(!empty($search))
                    <a href="{{ route('master.bill-of-material.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-medium rounded-xl transition">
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
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase font-semibold text-slate-500 tracking-wider">
                    <tr>
                        <th class="py-4 px-4 text-center w-28">Kode BOM</th>
                        <th class="py-4 px-4">Nama Formula BOM</th>
                        <!-- <th class="py-4 px-4">Produk Jadi</th> -->
                        <th class="py-4 px-4 text-center">Kuantitas Output</th>
                        <th class="py-4 px-4 text-center">Komponen</th>
                        <!-- <th class="py-4 px-4 text-right">Total Biaya Bahan</th> -->
                        <th class="py-4 px-4 text-center">Status</th>
                        <th class="py-4 px-4 text-center w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($boms as $item)
                        <tr class="hover:bg-slate-50/60 transition">
                            <!-- Kode BOM -->
                            <td class="py-3.5 px-4 text-center font-mono font-bold text-brand-700">
                                {{ $item->kode_bom }}
                            </td>

                            <!-- Nama Formula -->
                            <td class="py-3.5 px-4 font-semibold text-slate-900">
                                <a href="{{ route('master.bill-of-material.show', $item->id) }}" class="hover:text-brand-600 transition">
                                    {{ $item->nama_bom }}
                                </a>
                                @if($item->keterangan)
                                    <p class="text-xs text-slate-400 font-normal truncate max-w-xs">{{ $item->keterangan }}</p>
                                @endif
                            </td>

                            <!-- Produk Jadi -->
                            <!-- <td class="py-3.5 px-4">
                                @if($item->produk)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-blue-50 text-blue-800 border border-blue-200">
                                        <i class="fa-solid fa-box text-[10px] mr-1.5"></i> {{ $item->produk->nama_produk }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400 italic">Umum / Tidak Terikat</span>
                                @endif
                            </td> -->

                            <!-- Kuantitas Output -->
                            <td class="py-3.5 px-4 text-center font-medium">
                                {{ rtrim(rtrim(number_format($item->kuantitas, 2, ',', '.'), '0'), ',') }} {{ $item->satuan }}
                            </td>

                            <!-- Komponen Bahan Baku -->
                            <td class="py-3.5 px-4 text-center font-medium">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                    {{ $item->details->count() }} Bahan
                                </span>
                            </td>

                            <!-- Total Biaya Bahan -->
                            <!-- <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-700 bg-emerald-50/20">
                                Rp {{ number_format($item->total_biaya, 0, ',', '.') }}
                            </td> -->

                            <!-- Status -->
                            <td class="py-3.5 px-4 text-center">
                                @if($item->status === 'aktif')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center space-x-1.5">
                                    <!-- Lihat -->
                                    <a href="{{ route('master.bill-of-material.show', $item->id) }}" 
                                       title="Lihat Detail BOM"
                                       class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 inline-flex items-center justify-center transition">
                                        <i class="fa-regular fa-eye text-xs"></i>
                                    </a>

                                    <!-- Edit -->
                                    <a href="{{ route('master.bill-of-material.edit', $item->id) }}" 
                                       title="Edit BOM"
                                       class="w-8 h-8 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 inline-flex items-center justify-center transition">
                                        <i class="fa-solid fa-pencil text-xs"></i>
                                    </a>

                                    <!-- Hapus -->
                                    <form action="{{ route('master.bill-of-material.destroy', $item->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus Master BOM \'{{ $item->nama_bom }}\'?');"
                                          class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                title="Hapus BOM"
                                                class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center transition">
                                            <i class="fa-regular fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center">
                                <div class="w-14 h-14 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-xl">
                                    <i class="fa-solid fa-sitemap"></i>
                                </div>
                                <h3 class="text-sm font-semibold text-slate-700">Belum ada Master Data BOM</h3>
                                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                                    Mulai buat formula Bill of Material pertama untuk produk manufaktur Anda.
                                </p>
                                <div class="mt-4">
                                    <a href="{{ route('master.bill-of-material.create') }}" class="inline-flex items-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                                        <i class="fa-solid fa-plus mr-1.5"></i> Tambah BOM Sekarang
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($boms->hasPages())
            <div class="p-4 border-t border-slate-200 bg-slate-50/50">
                {{ $boms->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
