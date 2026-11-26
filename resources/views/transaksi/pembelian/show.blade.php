@extends('layouts.app')

@section('title', 'Detail Pembelian Bahan Baku')
@section('page_title', 'Detail Transaksi Pembelian')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header Action -->
    <div class="flex items-center justify-between bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <span class="text-xs font-bold text-brand-600 uppercase tracking-wider block">Nota Pembelian</span>
            <h1 class="text-xl font-black text-slate-800">{{ $pembelian->nomor_pembelian }}</h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('transaksi.pembelian.index') }}" 
               class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Riwayat
            </a>
            <button onclick="window.print()" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-xl transition">
                <i class="fa-solid fa-print mr-1.5"></i> Cetak Bukti
            </button>
        </div>
    </div>

    <!-- Metadata Card -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div>
            <p class="text-xs text-slate-400 font-medium">Tanggal Transaksi</p>
            <p class="text-sm font-bold text-slate-800 mt-1">
                {{ $pembelian->tanggal ? \Carbon\Carbon::parse($pembelian->tanggal)->format('d F Y') : '-' }}
            </p>
        </div>
        <div>
            <p class="text-xs text-slate-400 font-medium">Pemasok / Toko</p>
            <p class="text-sm font-bold text-slate-800 mt-1">
                {{ $pembelian->supplier ? $pembelian->supplier->nama_supplier : 'Beli Langsung / Toko Umum' }}
            </p>
        </div>
        <div>
            <p class="text-xs text-slate-400 font-medium">Keterangan</p>
            <p class="text-sm text-slate-700 mt-1">
                {{ $pembelian->keterangan ?? '-' }}
            </p>
        </div>
    </div>

    <!-- Detail Item Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Rincian Item Bahan Baku</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 font-semibold text-xs border-b border-slate-200 uppercase tracking-wider">
                        <th class="py-3 px-5">No</th>
                        <th class="py-3 px-5">Nama Bahan Baku</th>
                        <th class="py-3 px-5 text-right">Jumlah</th>
                        <th class="py-3 px-5 text-right">Harga Beli Satuan</th>
                        <th class="py-3 px-5 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($pembelian->detailPembelian as $idx => $detail)
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-3 px-5 text-slate-400 font-mono text-xs">{{ $idx + 1 }}</td>
                        <td class="py-3 px-5 font-semibold text-slate-800">
                            {{ $detail->bahanBaku ? $detail->bahanBaku->nama_bahan_baku : 'Bahan Terhapus' }}
                        </td>
                        <td class="py-3 px-5 text-right text-slate-700 font-medium">
                            {{ number_format($detail->jumlah, 2, ',', '.') }} {{ $detail->bahanBaku ? $detail->bahanBaku->satuan : '' }}
                        </td>
                        <td class="py-3 px-5 text-right text-slate-700">
                            Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-5 text-right font-bold text-slate-900">
                            Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 font-bold border-t-2 border-slate-200">
                        <td colspan="4" class="py-4 px-5 text-right text-slate-700 uppercase tracking-wide">
                            Total Pengeluaran Pembelian:
                        </td>
                        <td class="py-4 px-5 text-right text-brand-700 text-lg">
                            Rp {{ number_format($pembelian->total_biaya, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

</div>
@endsection
