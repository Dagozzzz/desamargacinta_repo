@extends('layouts.app')

@section('title', 'Transaksi Pembelian Bahan Baku')
@section('page_title', 'Transaksi / Pembelian Bahan Baku')

@section('content')
<div class="space-y-6">

    <!-- Header Judul Halaman -->
    <div>
        <p class="text-xs font-semibold text-slate-400">Transaksi</p>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Pembelian Bahan Baku</h1>
    </div>

    <!-- Kotak Ringkasan Atas Sesuai Foto Referensi -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 max-w-2xl">
        <!-- Kotak 1: Total Pembelian Bulan Ini -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Total pembelian bulan ini</p>
            <p class="text-2xl font-black text-slate-900 mt-1.5">
                Rp {{ number_format($totalPembelianBulanIni, 0, ',', '.') }}
            </p>
        </div>

        <!-- Kotak 2: Jumlah Transaksi -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Jumlah transaksi</p>
            <p class="text-2xl font-black text-slate-900 mt-1.5">
                {{ number_format($jumlahTransaksi) }} pembelian
            </p>
        </div>
    </div>

    <!-- Alert Notifikasi Sukses / Error -->
    @if(session('success'))
    <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-800 text-sm flex items-center justify-between">
        <div class="flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    </div>
    @endif

    @if($errors->any())
    <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-800 text-sm">
        <div class="font-bold mb-1 flex items-center gap-2">
            <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
            Periksa isian Anda:
        </div>
        <ul class="list-disc list-inside text-xs space-y-1">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Layout Dua Kolom: Kiri (Catat Pembelian Baru), Kanan (Riwayat Pembelian) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- ==================== KOLOM KIRI: FORM CATAT PEMBELIAN BARU ==================== -->
        <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm">
            <h2 class="text-base font-bold text-slate-900 mb-5">Catat pembelian baru</h2>

            <form action="{{ route('transaksi.pembelian.store') }}" method="POST" id="formPembelian" class="space-y-4">
                @csrf

                <!-- ID Pembelian Otomatis -->
                <div class="flex items-center justify-between p-3 bg-slate-50 border border-slate-200/70 rounded-xl text-xs">
                    <span class="text-slate-500 font-medium">ID Pembelian Otomatis</span>
                    <span class="font-mono font-bold text-brand-700 bg-brand-50 px-2.5 py-1 rounded-md border border-brand-200">
                        {{ $nomorPembelianOtomatis }}
                    </span>
                </div>

                <!-- Tanggal Pembelian -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                    <input type="date" name="tanggal_pembelian" value="{{ old('tanggal_pembelian', date('Y-m-d')) }}" 
                           class="w-full text-sm px-3.5 py-2.5 bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-brand-500 focus:outline-none transition" required>
                </div>

                <!-- Bahan Baku (Input Ketik Manual dengan Bantuan Autocomplete Datalist) -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Bahan baku (ketik manual)</label>
                    <input type="text" name="nama_bahan_baku" id="inputNamaBahan" 
                           list="daftarBahanList"
                           value="{{ old('nama_bahan_baku') }}"
                           placeholder="Ketik nama bahan baku, misal: Gula pasir, Ikan tongkol..." 
                           class="w-full text-sm font-medium px-3.5 py-2.5 bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-brand-500 focus:outline-none transition" required autocomplete="off">
                    
                    <datalist id="daftarBahanList">
                        @foreach($daftarBahanBaku as $bb)
                            <option value="{{ $bb->nama_bahan_baku }}" data-satuan="{{ $bb->satuan }}">
                        @endforeach
                    </datalist>
                    <span class="text-[11px] text-slate-400 mt-1 block">Bebas ketik nama bahan baru atau pilih dari saran yang muncul.</span>
                </div>

                <!-- Input Jumlah, Pilihan Satuan, dan Total Harga -->
                <div class="grid grid-cols-12 gap-3">
                    <!-- Jumlah Pembelian (Bilangan Bulat) -->
                    <div class="col-span-5">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah</label>
                        <input type="number" step="1" min="1" name="jumlah" id="inputJumlah" 
                               value="{{ old('jumlah', 1) }}" 
                               placeholder="1"
                               class="w-full text-sm font-semibold px-3 py-2.5 bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-brand-500 focus:outline-none transition" required>
                    </div>

                    <!-- Pilihan Satuan (kg, liter, gram, pcs) -->
                    <div class="col-span-3">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Satuan</label>
                        <select name="satuan" id="selectSatuan" 
                                class="w-full text-sm font-semibold px-2 py-2.5 bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-brand-500 focus:outline-none transition" required>
                            <option value="kg" {{ old('satuan') == 'kg' ? 'selected' : '' }}>kg</option>
                            <option value="liter" {{ old('satuan') == 'liter' ? 'selected' : '' }}>liter</option>
                            <option value="gram" {{ old('satuan') == 'gram' ? 'selected' : '' }}>gram</option>
                            <option value="pcs" {{ old('satuan') == 'pcs' ? 'selected' : '' }}>pcs</option>
                        </select>
                    </div>

                    <!-- Total Harga Pembelian (Rp) - Bilangan Bulat Integer Bebas -->
                    <div class="col-span-4">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Total harga (Rp)</label>
                        <input type="number" step="1" min="1" name="total_harga" id="inputTotalHarga" 
                               value="{{ old('total_harga') }}" 
                               placeholder="50000"
                               class="w-full text-sm font-semibold px-3 py-2.5 bg-slate-50/50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-brand-500 focus:outline-none transition" required>
                    </div>
                </div>

                <!-- Kotak Hasil Hitung Otomatis Harga Satuan & Keterangan Jurnal -->
                <div class="p-3.5 bg-slate-50/90 border border-slate-200 rounded-xl space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 font-medium">Harga Satuan (hitung otomatis):</span>
                        <span id="textHargaSatuan" class="font-black text-brand-700 text-sm">Rp 0 / kg</span>
                    </div>
                    <div class="pt-2 border-t border-slate-200/70 flex items-center justify-between text-[11px] text-slate-400">
                        <span><i class="fa-solid fa-book-journal-whills mr-1 text-slate-400"></i> Jurnal Otomatis:</span>
                        <span class="text-emerald-600 font-medium">Debit Persediaan | Kredit Kas</span>
                    </div>
                </div>

                <!-- Tombol Simpan Pembelian Hijau Lebar -->
                <div class="pt-2">
                    <button type="submit" 
                            class="w-full py-3 px-4 bg-brand-600 hover:bg-brand-700 active:bg-brand-800 text-white font-bold text-sm rounded-xl shadow-md shadow-brand-600/20 transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan pembelian</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- ==================== KOLOM KANAN: RIWAYAT PEMBELIAN ==================== -->
        <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Riwayat pembelian</h2>
                <span class="text-xs text-slate-400 font-medium">{{ $riwayatPembelian->total() }} catatan</span>
            </div>

            <!-- Tabel Riwayat Pembelian Sesuai Permintaan: id_pembelian, tanggal, bahan baku, jumlah, harga -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-semibold uppercase tracking-wider">
                            <th class="py-3 px-3">ID_PEMBELIAN</th>
                            <th class="py-3 px-3">TANGGAL</th>
                            <th class="py-3 px-3">BAHAN BAKU</th>
                            <th class="py-3 px-3 text-center">JUMLAH</th>
                            <th class="py-3 px-3 text-right">TOTAL HARGA</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($riwayatPembelian as $row)
                        @php
                            $namaBahan = $row->bahanBaku ? $row->bahanBaku->nama_bahan_baku : 'Bahan Baku';
                            $satuanBahan = $row->satuan ?? ($row->bahanBaku ? $row->bahanBaku->satuan : 'kg');
                            $jumlahBeli = $row->jumlah ?? 1;
                            $nomorId = 'PBL-' . str_pad($row->id_pembelian, 4, '0', STR_PAD_LEFT);
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <!-- ID_PEMBELIAN Hijau -->
                            <td class="py-3.5 px-3 font-semibold text-brand-600 whitespace-nowrap">
                                {{ $nomorId }}
                            </td>

                            <!-- TANGGAL -->
                            <td class="py-3.5 px-3 text-slate-600 whitespace-nowrap">
                                {{ $row->tanggal_pembelian ? \Carbon\Carbon::parse($row->tanggal_pembelian)->format('d/m/Y') : '-' }}
                            </td>

                            <!-- BAHAN BAKU -->
                            <td class="py-3.5 px-3 text-slate-800 font-medium">
                                {{ $namaBahan }}
                            </td>

                            <!-- JUMLAH -->
                            <td class="py-3.5 px-3 text-center text-slate-700 whitespace-nowrap font-medium">
                                <span class="bg-slate-100 px-2 py-0.5 rounded-md text-slate-700">
                                    {{ rtrim(rtrim(number_format((float)$jumlahBeli, 2, '.', ''), '0'), '.') }} {{ $satuanBahan }}
                                </span>
                            </td>

                            <!-- TOTAL HARGA -->
                            <td class="py-3.5 px-3 text-right font-bold text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($row->harga, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-basket-shopping text-3xl mb-2 text-slate-300 block"></i>
                                Belum ada riwayat pembelian bahan baku yang dicatat.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginasi jika data banyak -->
            @if($riwayatPembelian->hasPages())
            <div class="pt-3 border-t border-slate-100">
                {{ $riwayatPembelian->links() }}
            </div>
            @endif
        </div>

    </div>

</div>

<!-- Script Hitung Otomatis Harga Satuan -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputBahan = document.getElementById('inputNamaBahan');
    const selectSatuan = document.getElementById('selectSatuan');
    const inputJumlah = document.getElementById('inputJumlah');
    const inputTotalHarga = document.getElementById('inputTotalHarga');
    const textHargaSatuan = document.getElementById('textHargaSatuan');
    const dataList = document.getElementById('daftarBahanList');

    function hitungHargaSatuan() {
        const jumlah = parseFloat(inputJumlah.value) || 0;
        const totalHarga = parseFloat(inputTotalHarga.value) || 0;
        const satuan = selectSatuan.value || 'kg';

        if (jumlah > 0 && totalHarga > 0) {
            const hargaSatuan = Math.round(totalHarga / jumlah);
            textHargaSatuan.innerText = 'Rp ' + hargaSatuan.toLocaleString('id-ID') + ' per ' + satuan;
        } else {
            textHargaSatuan.innerText = 'Rp 0 per ' + satuan;
        }
    }

    // Auto-pilih satuan jika mengetik bahan baku yang sudah pernah disimpan
    inputBahan.addEventListener('input', function () {
        const val = this.value.toLowerCase().trim();
        for (let i = 0; i < dataList.options.length; i++) {
            const opt = dataList.options[i];
            if (opt.value.toLowerCase() === val && opt.dataset.satuan) {
                selectSatuan.value = opt.dataset.satuan;
                break;
            }
        }
        hitungHargaSatuan();
    });

    selectSatuan.addEventListener('change', hitungHargaSatuan);
    inputJumlah.addEventListener('input', hitungHargaSatuan);
    inputTotalHarga.addEventListener('input', hitungHargaSatuan);

    hitungHargaSatuan();
});
</script>
@endsection
