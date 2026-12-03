@extends('layouts.app')

@section('title', 'Riwayat Transaksi Penjualan')
@section('page_title', 'Transaksi Penjualan (Kasir Virtual)')

@section('content')
<div class="space-y-6">

    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Riwayat Transaksi Penjualan</h1>
            <p class="text-sm text-slate-500 mt-1">Rekap seluruh transaksi penjualan yang tercatat otomatis dari Kasir Virtual.</p>
        </div>
        <a href="{{ route('pos.index') }}" class="inline-flex items-center px-4 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
            <i class="fa-solid fa-cash-register mr-2"></i> Buka Kasir Virtual
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Transaksi</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($totalTransaksi) }}</p>
            <p class="text-xs text-slate-400 mt-1">Transaksi selesai</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Omzet</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-400 mt-1">Akumulasi penjualan</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pembayaran Tunai</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">Rp {{ number_format($omzetTunai, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-400 mt-1">Kas masuk tunai</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pembayaran QRIS</p>
            <p class="text-2xl font-extrabold text-blue-700 mt-1">Rp {{ number_format($omzetQris, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-400 mt-1">Non-tunai / QRIS</p>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('transaksi.penjualan.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-sm"></i>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nomor transaksi (misal: TRX-20261126-0001)..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
            </div>
            <select name="metode" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-700 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                <option value="">Semua Metode Bayar</option>
                <option value="TUNAI" {{ ($metode ?? '') === 'TUNAI' ? 'selected' : '' }}>💵 Tunai</option>
                <option value="QRIS" {{ ($metode ?? '') === 'QRIS' ? 'selected' : '' }}>📱 QRIS</option>
            </select>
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
                        <th class="py-4 px-4">No. Transaksi</th>
                        <th class="py-4 px-4">Tanggal</th>
                        <th class="py-4 px-4">Item Produk</th>
                        <th class="py-4 px-4 text-center">Metode</th>
                        <th class="py-4 px-4 text-right">Total</th>
                        <th class="py-4 px-4 text-center">Status</th>
                        <th class="py-4 px-4 text-center w-24">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($penjualans as $item)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-800">
                                {{ $item->nomor_transaksi }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                {{ $item->tanggal ? $item->tanggal->format('d M Y') : '-' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($item->detailPenjualan as $detail)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700">
                                            {{ $detail->produk->nama_produk ?? 'Produk #' . $detail->id_produk }} (x{{ (int) ($detail->jumlah_produk ?? $detail->jumlah ?? 0) }})
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($item->metode_bayar === 'QRIS')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        📱 QRIS
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        💵 Tunai
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono font-bold text-slate-900">
                                Rp {{ number_format((float) $item->total_transaksi, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if(in_array($item->status, ['selesai', 'lunas']))
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">{{ ucfirst($item->status) }}</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">{{ ucfirst($item->status) }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('transaksi.penjualan.show', $item->id_penjualan) }}"
                                   class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 inline-flex items-center justify-center transition" title="Lihat Detail">
                                    <i class="fa-regular fa-eye text-xs"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-receipt text-4xl mb-3 block text-slate-300"></i>
                                <p class="font-medium text-slate-500">Belum ada transaksi penjualan.</p>
                                <p class="text-xs mt-1">Silakan lakukan transaksi melalui menu <strong>Penjualan (Kasir)</strong>.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($penjualans->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 bg-slate-50">
                {{ $penjualans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
