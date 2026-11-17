
@extends('layouts.app')

@section('title', 'Master Data Bahan Baku (BBB)')
@section('page_title', 'Master Data / 2. Bahan Baku (BBB)')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">
                Master Data Bahan Baku
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Daftar komponen dan kebutuhan bahan baku dari seluruh BOM.
            </p>
        </div>

        <!-- <a href="{{ route('master.bahan-baku.create') }}"
           class="inline-flex items-center px-3.5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold rounded-lg transition">
            <i class="fa-solid fa-plus mr-1.5"></i>
            Tambah Bahan Baku
        </a> -->
    </div>

    {{-- Pencarian --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
        <form action="{{ route('master.bahan-baku.index') }}"
              method="GET"
              class="flex flex-col sm:flex-row gap-2">

            <input type="text"
                   name="search"
                   value="{{ $search ?? '' }}"
                   placeholder="Cari kode BOM, nama BOM, atau bahan baku..."
                   class="flex-1 px-3.5 py-2.5 text-xs border border-slate-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:outline-none">

            <button type="submit"
                    class="px-4 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold rounded-lg transition">
                <i class="fa-solid fa-search mr-1.5"></i>
                Cari
            </button>

            @if(!empty($search))
                <a href="{{ route('master.bahan-baku.index') }}"
                   class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold rounded-lg text-center">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Daftar BOM dan Komponen --}}
    
@forelse($daftarBOM as $bom)

    <div class="space-y-4">

        {{-- Top Navigation dan Aksi --}}
        <!-- <div class="flex items-center justify-between">
            <span class="text-xs text-slate-500">
                <i class="fa-solid fa-sitemap mr-1.5"></i>
                Informasi BOM
            </span>

            <div class="flex items-center space-x-2">
                <a href="{{ route('master.bill-of-material.show', $bom->id) }}"
                   class="inline-flex items-center px-3.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                    <i class="fa-solid fa-eye mr-1.5"></i>
                    Detail
                </a>

                <a href="{{ route('master.bill-of-material.edit', $bom->id) }}"
                   class="inline-flex items-center px-3.5 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg transition">
                    <i class="fa-solid fa-pencil mr-1.5"></i>
                    Edit BOM
                </a>
            </div>
        </div> -->

        {{-- Satu Card Gabungan: Header BOM + Tabel Komponen --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">

            {{-- Header BOM --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">

                <div class="flex items-start space-x-4">
                    <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-700 flex items-center justify-center text-2xl font-bold border border-brand-200 shrink-0">
                        <i class="fa-solid fa-sitemap"></i>
                    </div>

                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-mono font-bold px-2.5 py-0.5 rounded-md bg-slate-100 text-brand-700 border border-slate-200">
                                {{ $bom->kode_bom }}
                            </span>

                            @if($bom->status === 'aktif')
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-md bg-emerald-100 text-emerald-800">
                                    Aktif
                                </span>
                            @else
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-600">
                                    {{ ucfirst($bom->status ?? '-') }}
                                </span>
                            @endif
                        </div>

                        <h2 class="text-2xl font-bold text-slate-900 mt-1">
                            {{ $bom->nama_bom }}
                        </h2>

                        @if($bom->keterangan)
                            <p class="text-xs text-slate-500 mt-1">
                                {{ $bom->keterangan }}
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Total Biaya Komponen --}}
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-right sm:min-w-[200px]">
                    <span class="text-[11px] font-semibold text-emerald-700 uppercase tracking-wider block">
                        Total Biaya Bahan Baku
                    </span>

                    <span class="text-2xl font-extrabold font-mono text-emerald-800 block mt-0.5">
                        Rp {{ number_format($bom->total_biaya ?? 0, 0, ',', '.') }}
                    </span>

                    <span class="text-[10px] text-emerald-600 block mt-0.5">
                        Per {{ rtrim(rtrim(number_format($bom->kuantitas ?? 0, 2, ',', '.'), '0'), ',') }}
                        {{ $bom->satuan }} output
                    </span>
                </div>
            </div>

            {{-- Informasi Spesifikasi BOM --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">

                <div>
                    <span class="text-slate-400 block mb-0.5">
                        Produk Jadi Terkait:
                    </span>
                    <span class="font-semibold text-slate-800">
                        {{ $bom->produk->nama_produk ?? 'Umum / Tidak Terikat' }}
                    </span>
                </div>

                <div>
                    <span class="text-slate-400 block mb-0.5">
                        Kuantitas Standar Output:
                    </span>
                    <span class="font-semibold text-slate-800">
                        {{ rtrim(rtrim(number_format($bom->kuantitas ?? 0, 2, ',', '.'), '0'), ',') }}
                        {{ $bom->satuan }}
                    </span>
                </div>

                <div>
                    <span class="text-slate-400 block mb-0.5">
                        Estimasi Biaya per {{ $bom->satuan }}:
                    </span>
                    <span class="font-semibold font-mono text-slate-800">
                        Rp {{ ($bom->kuantitas ?? 0) > 0
                            ? number_format($bom->total_biaya / $bom->kuantitas, 0, ',', '.')
                            : 0 }}
                    </span>
                </div>

                <div>
                    <span class="text-slate-400 block mb-0.5">
                        Tanggal Dibuat:
                    </span>
                    <span class="font-semibold text-slate-800">
                        {{ $bom->created_at ? $bom->created_at->format('d M Y H:i') : '-' }}
                    </span>
                </div>

                <div>
                    <span class="text-slate-400 block mb-0.5">
                        Jumlah Komponen:
                    </span>
                    <span class="font-semibold text-slate-800">
                        {{ $bom->details->count() }} Bahan
                    </span>
                </div>

            </div>

            {{-- Garis Pemisah Header dan Tabel --}}
            <div class="border-t border-slate-100 pt-5 space-y-4">

                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center space-x-2.5 text-slate-900 font-bold text-sm">
                        <i class="fa-solid fa-boxes-stacked text-brand-600"></i>
                        <span>
                            Daftar Komponen & Kebutuhan Bahan Baku
                            ({{ $bom->details->count() }} Bahan)
                        </span>
                    </div>
                </div>

                {{-- Tabel Komponen --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">

                        <thead class="bg-slate-50 text-slate-500 uppercase font-semibold">
                            <tr>
                                <th class="py-3 px-3 w-10 text-center">#</th>
                                <th class="py-3 px-3">Nama Bahan Baku / Komponen</th>
                                <th class="py-3 px-3 text-center">Jumlah Kebutuhan</th>
                                <th class="py-3 px-3 text-center">Satuan</th>
                                <th class="py-3 px-3 text-right">Harga Satuan (Rp)</th>
                                <th class="py-3 px-3 text-right">Subtotal Biaya (Rp)</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse($bom->details as $idx => $detail)
                                <tr>
                                    <td class="py-3.5 px-3 text-center font-medium text-slate-400">
                                        {{ $idx + 1 }}
                                    </td>

                                    <td class="py-3.5 px-3 font-semibold text-slate-800">
                                        {{ $detail->nama_bahan_baku }}

                                        @if($detail->id_bahan_baku)
                                            <span class="block text-[10px] text-slate-400 font-normal">
                                                Terkait Master Bahan: #{{ $detail->id_bahan_baku }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-3.5 px-3 text-center font-medium">
                                        {{ rtrim(rtrim(number_format($detail->jumlah_kebutuhan, 2, ',', '.'), '0'), ',') }}
                                    </td>

                                    <td class="py-3.5 px-3 text-center">
                                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium">
                                            {{ $detail->satuan }}
                                        </span>
                                    </td>

                                    <td class="py-3.5 px-3 text-right font-mono text-slate-700">
                                        Rp {{ number_format($detail->harga_satuan ?? 0, 0, ',', '.') }}
                                    </td>

                                    <td class="py-3.5 px-3 text-right font-mono font-bold text-emerald-700">
                                        Rp {{ number_format($detail->subtotal_biaya ?? 0, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-6 text-center text-xs text-slate-400">
                                        Belum ada komponen bahan baku.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

        </div>
    </div>

@empty

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-10 text-center">
        <i class="fa-solid fa-box-open text-4xl text-slate-300 mb-3"></i>

        <h3 class="text-sm font-bold text-slate-700">
            Belum Ada Data BOM
        </h3>

        <p class="text-xs text-slate-400 mt-1">
            Data komponen bahan baku belum tersedia.
        </p>
    </div>

@endforelse


    {{-- Pagination --}}
    <div class="mt-5">
        {{ $daftarBOM->links() }}
    </div>

</div>
@endsection
