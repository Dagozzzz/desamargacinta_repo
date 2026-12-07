@extends('layouts.app')

@section('title', 'Master Data Produk Jadi')
@section('page_title', 'Master Data / 3. Produk Jadi')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Master Data Produk Jadi</h1>
            <p class="text-sm text-slate-500 mt-1">Daftar produk akhir yang dihasilkan dari proses produksi manufaktur.</p>
        </div>
        <a href="{{ route('master.produk.create') }}" class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
            <i class="fa-solid fa-plus mr-2 text-xs"></i> Tambah Produk Baru
        </a>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('master.produk.index') }}" class="flex gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </div>
                <input type="text" 
                       name="search" 
                       value="{{ $search }}" 
                       placeholder="Cari produk jadi..." 
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>
            <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-xl transition">
                Filter
            </button>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase font-semibold text-slate-500 tracking-wider">
                    <tr>
                        <th class="py-4 px-4 text-center w-24">ID Produk</th>
                        <th class="py-4 px-4">Nama Produk Jadi</th>
                        <th class="py-4 px-4 text-right">Harga Jual / Unit</th>
                        <th class="py-4 px-4 text-center">Jumlah Stok Fisik</th>
                        <th class="py-4 px-4 text-center w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($produks as $item)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3.5 px-4 text-center font-mono font-bold text-slate-700">
                                #{{ $produks->firstItem() + $loop->index }}
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900">
                                <i class="fa-solid fa-box text-blue-500 mr-2"></i>
                                {{ $item->nama_produk }}
                                @if($item->satuan)
                                    <span class="text-[11px] font-normal text-slate-400 ml-1">({{ $item->satuan }})</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-700">
                                Rp {{ number_format((float) ($item->harga_jual ?? 0), 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono font-bold text-slate-800">
<<<<<<< HEAD
                                {{ number_format((float) ($item->stok > 0 ? $item->stok : ($item->jumlah_produk ?? 0))) }} Unit
=======
                                {{ number_format((float) ($item->stok ?? $item->jumlah_produk ?? 0)) }} {{ $item->satuan ?? 'Unit' }}
>>>>>>> 50da1609d2998b10154ca9756a5907b1a43f6d69
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center space-x-1.5">
                                    <a href="{{ route('master.produk.show', $item->id_produk) }}" title="Detail Produk" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 inline-flex items-center justify-center transition">
                                        <i class="fa-regular fa-eye text-xs"></i>
                                    </a>
                                    <a href="{{ route('master.produk.edit', $item->id_produk) }}" title="Edit Produk" class="w-8 h-8 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 inline-flex items-center justify-center transition">
                                        <i class="fa-solid fa-pencil text-xs"></i>
                                    </a>
                                    <form action="{{ route('master.produk.destroy', $item->id_produk) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus Produk" class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center transition">
                                            <i class="fa-regular fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-xs text-slate-400">
                                Belum ada data produk jadi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($produks->hasPages())
            <div class="p-4 border-t border-slate-200 bg-slate-50/50">
                {{ $produks->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
