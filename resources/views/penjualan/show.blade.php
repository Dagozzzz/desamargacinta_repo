@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $penjualan->nomor_transaksi)
@section('page_title', 'Detail Transaksi Penjualan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('transaksi.penjualan.index') }}" class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-slate-900">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Riwayat Penjualan
        </a>
        <span class="px-3 py-1 rounded-full text-xs font-bold {{ in_array($penjualan->status, ['selesai', 'lunas']) ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
            {{ strtoupper($penjualan->status) }}
        </span>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Nomor Struk</p>
                <h1 class="text-xl font-mono font-extrabold text-slate-900 mt-0.5">{{ $penjualan->nomor_transaksi }}</h1>
            </div>
            <div class="text-left sm:text-right">
                <p class="text-xs text-slate-500">Tanggal Transaksi</p>
                <p class="text-sm font-semibold text-slate-800">{{ $penjualan->tanggal ? $penjualan->tanggal->format('d M Y') : '-' }}</p>
            </div>
        </div>

        <div class="p-6 space-y-6">
            <div>
                <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Rincian Item Terjual</h3>
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-xs text-slate-500 uppercase border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">Produk</th>
                                <th class="py-3 px-4 text-center">Qty</th>
                                <th class="py-3 px-4 text-right">Harga Satuan</th>
                                <th class="py-3 px-4 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($penjualan->detailPenjualan as $detail)
                                <tr>
                                    <td class="py-3 px-4 font-semibold text-slate-800">
                                        {{ $detail->produk->nama_produk ?? 'Produk #' . $detail->id_produk }}
                                    </td>
                                    <td class="py-3 px-4 text-center font-mono">{{ (int) ($detail->jumlah_produk ?? $detail->jumlah ?? 0) }}</td>
                                    <td class="py-3 px-4 text-right font-mono">Rp {{ number_format((float) $detail->harga_satuan, 0, ',', '.') }}</td>
                                    <td class="py-3 px-4 text-right font-mono font-bold text-slate-900">Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-500">Metode Pembayaran</span>
                    <span class="font-bold text-slate-800">{{ $penjualan->metode_bayar }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Total Tagihan</span>
                    <span class="font-mono font-extrabold text-slate-900 text-base">Rp {{ number_format((float) $penjualan->total_transaksi, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Uang Diterima</span>
                    <span class="font-mono font-semibold text-slate-700">Rp {{ number_format((float) $penjualan->uang_diterima, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between border-t border-slate-200 pt-2">
                    <span class="text-slate-500">Kembalian</span>
                    <span class="font-mono font-bold text-emerald-700">Rp {{ number_format((float) $penjualan->kembalian, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
