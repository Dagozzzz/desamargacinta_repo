@extends('layouts.app')

@section('title', 'Jurnal & Buku Besar')
@section('page_title', 'Akuntansi / Jurnal & Buku Besar')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Akuntansi</p>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Jurnal Umum & Buku Besar</h1>
            <p class="text-sm text-slate-500 mt-1">Catatan jurnal otomatis dari transaksi Penjualan (INV) dan Pembelian Bahan Baku (PBL).</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('akuntansi.jurnal.index') }}" class="px-4 py-2 rounded-xl text-sm font-semibold bg-slate-900 text-white shadow-sm">
                Jurnal Umum
            </a>
            <a href="{{ route('akuntansi.buku-besar.index') }}" class="px-4 py-2 rounded-xl text-sm font-semibold bg-white text-slate-700 border border-slate-200 hover:bg-slate-50 transition">
                Buku Besar
            </a>
            <a href="{{ route('akuntansi.coa.index') }}" class="px-4 py-2 rounded-xl text-sm font-semibold bg-white text-slate-700 border border-slate-200 hover:bg-slate-50 transition">
                Bagan Akun (COA)
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Debit</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1 font-mono">Rp {{ number_format((float) $totalDebit, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Kredit</p>
            <p class="text-2xl font-extrabold text-blue-700 mt-1 font-mono">Rp {{ number_format((float) $totalKredit, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Status Keseimbangan</p>
            @if(round((float) $totalDebit, 2) === round((float) $totalKredit, 2))
                <p class="text-lg font-extrabold text-emerald-600 mt-1.5 flex items-center">
                    <i class="fa-solid fa-scale-balanced mr-2"></i> Seimbang (Balance)
                </p>
            @else
                <p class="text-lg font-extrabold text-rose-600 mt-1.5 flex items-center">
                    <i class="fa-solid fa-triangle-exclamation mr-2"></i> Selisih
                </p>
            @endif
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('akuntansi.jurnal.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-sm"></i>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nomor bukti (INV/PBL), kode akun, atau keterangan..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
            </div>
            <select name="sumber" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-700 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                <option value="">Semua Sumber Transaksi</option>
                <option value="penjualan" {{ ($sumber ?? '') === 'penjualan' ? 'selected' : '' }}>Penjualan (INV)</option>
                <option value="pembelian" {{ ($sumber ?? '') === 'pembelian' ? 'selected' : '' }}>Pembelian Bahan Baku (PBL)</option>
            </select>
            <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-xl transition">
                Filter
            </button>
        </form>
    </div>

    <!-- Data Table (Format Jurnal Umum Standar Akuntansi) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-700 border-collapse">
                <thead class="bg-sky-50 border-b border-slate-200 text-xs uppercase font-bold text-slate-700 tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4 border-r border-slate-200 w-32">Tanggal</th>
                        <th class="py-3.5 px-4 border-r border-slate-200">Keterangan</th>
                        <th class="py-3.5 px-4 border-r border-slate-200 text-center w-24">Ref</th>
                        <th class="py-3.5 px-4 border-r border-slate-200 text-right w-40">Debit</th>
                        <th class="py-3.5 px-4 text-right w-40">Kredit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @php
                        // Kelompokkan per nomor_bukti, lalu urutkan tiap grup agar Debit (> 0) di atas dan Kredit di bawah
                        $groupedJurnals = $jurnals->getCollection()->groupBy('nomor_bukti')->map(function ($rows) {
                            return $rows->sortByDesc(fn($row) => (float) $row->debit > 0 ? 1 : 0)->values();
                        });
                        $isFirstGroup = true;
                    @endphp

                    @forelse($groupedJurnals as $nomorBukti => $rows)
                        @foreach($rows as $jurnal)
                            @php
                                $isFirstRowInGroup = $loop->first;
                                $isKredit = (float) $jurnal->kredit > 0 && (float) $jurnal->debit == 0;
                            @endphp
                            <tr class="hover:bg-slate-50/60 transition {{ $isFirstRowInGroup && !$isFirstGroup ? 'border-t-2 border-slate-300' : '' }}">
                                <td class="py-3 px-4 border-r border-slate-200 text-slate-600 whitespace-nowrap font-mono text-xs">
                                    @if($isFirstRowInGroup)
                                        {{ $jurnal->tanggal ? \Carbon\Carbon::parse($jurnal->tanggal)->format('d/m/Y') : '-' }}
                                    @endif
                                </td>
                                <td class="py-3 px-4 border-r border-slate-200">
                                    <div class="{{ $isKredit ? 'pl-10 text-slate-700' : 'font-semibold text-slate-900' }}">
                                        {{ $jurnal->coa->nama_akun ?? $jurnal->keterangan }}
                                    </div>
                                    @if($isFirstRowInGroup)
                                        <div class="text-[10px] font-mono text-slate-400 mt-0.5">{{ $jurnal->nomor_bukti }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4 border-r border-slate-200 text-center font-mono font-bold text-slate-800">
                                    {{ $jurnal->kode_akun }}
                                </td>
                                <td class="py-3 px-4 border-r border-slate-200 text-right font-mono {{ (float)$jurnal->debit > 0 ? 'text-slate-900 font-semibold' : 'text-slate-300' }}">
                                    {{ (float)$jurnal->debit > 0 ? 'Rp' . number_format((float)$jurnal->debit, 0, ',', '.') : '' }}
                                </td>
                                <td class="py-3 px-4 text-right font-mono {{ (float)$jurnal->kredit > 0 ? 'text-slate-900 font-semibold' : 'text-slate-300' }}">
                                    {{ (float)$jurnal->kredit > 0 ? 'Rp' . number_format((float)$jurnal->kredit, 0, ',', '.') : '' }}
                                </td>
                            </tr>
                        @endforeach
                        @php $isFirstGroup = false; @endphp
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-book-journal-whills text-4xl mb-3 block text-slate-300"></i>
                                <p class="font-medium text-slate-500">Belum ada catatan jurnal.</p>
                                <p class="text-xs mt-1">Jurnal akan otomatis terbuat saat ada transaksi di <strong>Penjualan (Kasir)</strong> atau <strong>Pembelian Bahan Baku</strong>.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($jurnals->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 bg-slate-50">
                {{ $jurnals->links() }}
            </div>
        @endif
    </div>
</div>
@endsection