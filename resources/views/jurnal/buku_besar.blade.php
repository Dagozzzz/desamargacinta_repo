@extends('layouts.app')

@section('title', 'Buku Besar')
@section('page_title', 'Akuntansi / Buku Besar')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Akuntansi</p>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Buku Besar (General Ledger)</h1>
            <p class="text-sm text-slate-500 mt-1">Mutasi dan saldo berjalan per akun dari seluruh transaksi Penjualan dan Pembelian.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('akuntansi.jurnal.index') }}" class="px-4 py-2 rounded-xl text-sm font-semibold bg-white text-slate-700 border border-slate-200 hover:bg-slate-50 transition">
                Jurnal Umum
            </a>
            <a href="{{ route('akuntansi.buku-besar.index') }}" class="px-4 py-2 rounded-xl text-sm font-semibold bg-slate-900 text-white shadow-sm">
                Buku Besar
            </a>
            <a href="{{ route('akuntansi.coa.index') }}" class="px-4 py-2 rounded-xl text-sm font-semibold bg-white text-slate-700 border border-slate-200 hover:bg-slate-50 transition">
                Bagan Akun (COA)
            </a>
        </div>
    </div>

    <!-- Pilih Akun COA -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('akuntansi.buku-besar.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <label for="kode_akun" class="text-xs font-semibold text-slate-600 uppercase tracking-wider whitespace-nowrap">Pilih Akun (COA):</label>
            <select name="kode_akun" id="kode_akun" onchange="this.form.submit()"
                    class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-800 text-sm font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                @foreach($daftarAkun as $akun)
                    <option value="{{ $akun->kode_akun }}" {{ ($selectedAkun && $selectedAkun->kode_akun === $akun->kode_akun) ? 'selected' : '' }}>
                        {{ $akun->kode_akun }} — {{ $akun->nama_akun }} (Normal: {{ strtoupper($akun->posisi_normal ?? 'debit') }})
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-xl transition">
                Tampilkan
            </button>
        </form>
    </div>

    @if($selectedAkun)
        <!-- Info Saldo Akun -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Akun Terpilih</p>
                <p class="text-lg font-extrabold text-slate-900 mt-1">{{ $selectedAkun->kode_akun }} - {{ $selectedAkun->nama_akun }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Posisi Normal</p>
                <p class="text-lg font-extrabold text-slate-700 mt-1 uppercase">{{ $selectedAkun->posisi_normal ?? 'DEBIT' }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Saldo Akhir</p>
                <p class="text-2xl font-extrabold {{ $saldoAkhir >= 0 ? 'text-emerald-700' : 'text-rose-600' }} mt-1 font-mono">
                    Rp {{ number_format((float) $saldoAkhir, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <!-- Tabel Mutasi Buku Besar -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase font-semibold text-slate-500 tracking-wider">
                        <tr>
                            <th class="py-4 px-4">Tanggal</th>
                            <th class="py-4 px-4">No. Bukti</th>
                            <th class="py-4 px-4">Keterangan</th>
                            <th class="py-4 px-4 text-right">Debit</th>
                            <th class="py-4 px-4 text-right">Kredit</th>
                            <th class="py-4 px-4 text-right">Saldo Berjalan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($entries as $row)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">
                                    {{ $row->tanggal ? \Carbon\Carbon::parse($row->tanggal)->format('d M Y') : '-' }}
                                </td>
                                <td class="py-3.5 px-4 font-mono font-bold whitespace-nowrap {{ str_starts_with($row->nomor_bukti, 'PBL-') ? 'text-blue-700' : 'text-emerald-700' }}">
                                    {{ $row->nomor_bukti }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-700">
                                    {{ $row->keterangan }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono {{ (float)$row->debit > 0 ? 'text-emerald-700 font-semibold' : 'text-slate-300' }}">
                                    {{ (float)$row->debit > 0 ? 'Rp ' . number_format((float)$row->debit, 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono {{ (float)$row->kredit > 0 ? 'text-blue-700 font-semibold' : 'text-slate-300' }}">
                                    {{ (float)$row->kredit > 0 ? 'Rp ' . number_format((float)$row->kredit, 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono font-bold text-slate-900">
                                    Rp {{ number_format((float)$row->saldo_berjalan, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-400">
                                    <i class="fa-solid fa-book-open text-4xl mb-3 block text-slate-300"></i>
                                    <p class="font-medium text-slate-500">Belum ada mutasi pada akun ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>
@endsection
