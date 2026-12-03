@extends('layouts.app')

@section('title', 'Detail BOM - ' . $bom->kode_bom)
@section('page_title', 'Master Data / Bill of Material (BOM) / ' . $bom->kode_bom)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Top Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('master.bill-of-material.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar BOM
        </a>
        <div class="flex items-center space-x-2">
            <a href="{{ route('master.bill-of-material.edit', $bom->id) }}" class="inline-flex items-center px-3.5 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg transition">
                <i class="fa-solid fa-pencil mr-1.5"></i> Edit BOM
            </a>
            <form action="{{ route('master.bill-of-material.destroy', $bom->id) }}" 
                  method="POST" 
                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus Master BOM ini?');" 
                  class="inline-block">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-3.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold rounded-lg transition">
                    <i class="fa-regular fa-trash-can mr-1.5"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <!-- Header BOM Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
            <div class="flex items-start space-x-4">
                <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-700 flex items-center justify-center text-2xl font-bold border border-brand-200">
                    <i class="fa-solid fa-sitemap"></i>
                </div>
                <div>
                    <div class="flex items-center space-x-2">
                        <span class="text-xs font-mono font-bold px-2.5 py-0.5 rounded-md bg-slate-100 text-brand-700 border border-slate-200">
                            {{ $bom->kode_bom }}
                        </span>
                        @if($bom->status === 'aktif')
                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-md bg-emerald-100 text-emerald-800">
                                Aktif
                            </span>
                        @else
                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-600">
                                {{ ucfirst($bom->status) }}
                            </span>
                        @endif
                    </div>
                    <h1 class="text-2xl font-bold text-slate-900 mt-1">{{ $bom->nama_bom }}</h1>
                    @if($bom->keterangan)
                        <p class="text-xs text-slate-500 mt-1">{{ $bom->keterangan }}</p>
                    @endif
                </div>
            </div>

            <!-- Grand Total Badge -->
            <!-- <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-right sm:min-w-[200px]">
                <span class="text-[11px] font-semibold text-emerald-700 uppercase tracking-wider block">Total Biaya Komponen</span>
                <span class="text-2xl font-extrabold font-mono text-emerald-800 block mt-0.5">
                    Rp {{ number_format($bom->total_biaya, 0, ',', '.') }}
                </span>
                <span class="text-[10px] text-emerald-600 block mt-0.5">
                    Per {{ rtrim(rtrim(number_format($bom->kuantitas, 2, ',', '.'), '0'), ',') }} {{ $bom->satuan }} output
                </span>
            </div> -->
        </div>

        <!-- Meta Specification Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 text-xs">
            <div>
                <span class="text-slate-400 block mb-0.5">Produk Jadi Terkait:</span>
                <span class="font-semibold text-slate-800">
                    {{ $bom->produk ? $bom->produk->nama_produk : 'Umum / Tidak Terikat' }}
                </span>
            </div>
            <!-- <div>
                <span class="text-slate-400 block mb-0.5">Kuantitas Standar Output:</span>
                <span class="font-semibold text-slate-800">
                    {{ rtrim(rtrim(number_format($bom->kuantitas, 2, ',', '.'), '0'), ',') }} {{ $bom->satuan }}
                </span>
            </div> -->
            <!-- <div>
                <span class="text-slate-400 block mb-0.5">Estimasi Biaya per {{ $bom->satuan }}:</span>
                <span class="font-semibold font-mono text-slate-800">
                    Rp {{ $bom->kuantitas > 0 ? number_format($bom->total_biaya / $bom->kuantitas, 0, ',', '.') : 0 }}
                </span>
            </div> -->
            <div>
                <span class="text-slate-400 block mb-0.5">Tanggal Dibuat:</span>
                <span class="font-semibold text-slate-800">
                    {{ $bom->created_at ? $bom->created_at->format('d M Y H:i') : '-' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Components Detail Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center space-x-2.5 text-slate-900 font-bold text-sm">
                <i class="fa-solid fa-boxes-stacked text-brand-600"></i>
                <span>Daftar Komponen & Kebutuhan Bahan Baku ({{ $bom->details->count() }} Bahan)</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-500 uppercase font-semibold">
                    <tr>
                        <th class="py-3 px-3 w-10 text-center">#</th>
                        <th class="py-3 px-3">Nama Bahan Baku / Komponen</th>
                        <th class="py-3 px-3 text-center">Jumlah Kebutuhan</th>
                        <th class="py-3 px-3 text-center">Satuan</th>
                        <!-- <th class="py-3 px-3 text-right">Harga Satuan (Rp)</th>
                        <th class="py-3 px-3 text-right">Subtotal Biaya (Rp)</th> -->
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
                                    <span class="block text-[10px] text-slate-400 font-normal">Terkait Master Bahan: #{{ $detail->id_bahan_baku }}</span>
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
                            <!-- <td class="py-3.5 px-3 text-right font-mono text-slate-700">
                                Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-3 text-right font-mono font-bold text-emerald-700">
                                Rp {{ number_format($detail->subtotal_biaya, 0, ',', '.') }}
                            </td> -->
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-xs text-slate-400">
                                Belum ada komponen bahan baku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <!-- <tfoot class="border-t-2 border-slate-200 font-bold bg-slate-50/50">
                    <tr>
                        <td colspan="5" class="py-3 px-3 text-right uppercase tracking-wider text-slate-700">
                            Total Biaya Bahan Baku:
                        </td>
                        <td class="py-3 px-3 text-right font-mono text-emerald-800 text-sm">
                            Rp {{ number_format($bom->total_biaya, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot> -->
            </table>
        </div>
    </div>

    <!-- BTKL & BOP Terkait BOM Ini -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-3">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                <h3 class="text-sm font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-user-gear text-purple-600 mr-2"></i>
                    BTKL Terhubung ({{ $bom->btklItems->count() }})
                </h3>
                <a href="{{ route('master.btkl.create', ['bom_id' => $bom->id]) }}" class="text-xs font-semibold text-purple-700 hover:text-purple-800">
                    + Tambah BTKL
                </a>
            </div>
            @forelse($bom->btklItems as $btkl)
                <div class="flex items-center justify-between text-xs p-2.5 rounded-xl bg-purple-50/50 border border-purple-100">
                    <div>
                        <p class="font-semibold text-slate-800">{{ $btkl->pekerja }}</p>
                        <p class="text-[11px] text-slate-500">{{ (float) ($btkl->jam_kerja ?: 1) }} jam &times; Rp {{ number_format($btkl->tarif_per_jam, 0, ',', '.') }}</p>
                    </div>
                    <span class="font-mono font-bold text-purple-800">Rp {{ number_format((float) $btkl->total_btkl, 0, ',', '.') }}</span>
                </div>
            @empty
                <p class="text-xs text-slate-400 italic py-2">Belum ada data BTKL yang terhubung ke BOM ini.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-3">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                <h3 class="text-sm font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-bolt text-rose-600 mr-2"></i>
                    BOP Terhubung ({{ $bom->bopItems->count() }})
                </h3>
                <a href="{{ route('master.bop.create', ['bom_id' => $bom->id]) }}" class="text-xs font-semibold text-rose-700 hover:text-rose-800">
                    + Tambah BOP
                </a>
            </div>
            @forelse($bom->bopItems as $bop)
                <div class="flex items-center justify-between text-xs p-2.5 rounded-xl bg-rose-50/50 border border-rose-100">
                    <div>
                        <p class="font-semibold text-slate-800">{{ $bop->komponen_biaya }}</p>
                        <p class="text-[11px] text-slate-500">{{ ucfirst($bop->jenis_biaya ?? 'variabel') }}</p>
                    </div>
                    <span class="font-mono font-bold text-rose-800">Rp {{ number_format((float) $bop->total_biaya, 0, ',', '.') }}</span>
                </div>
            @empty
                <p class="text-xs text-slate-400 italic py-2">Belum ada data BOP yang terhubung ke BOM ini.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
