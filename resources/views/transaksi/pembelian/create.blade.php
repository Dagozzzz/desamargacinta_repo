@extends('layouts.app')

@section('title', 'Catat Pembelian Bahan Baku')
@section('page_title', 'Form Pengadaan Bahan Baku')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header Card -->
    <div class="flex items-center justify-between bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Catat Pembelian Bahan Baku</h1>
            <p class="text-xs text-slate-500 mt-1">Masukkan rincian nota pembelian bahan baku dari toko atau pemasok.</p>
        </div>
        <a href="{{ route('transaksi.pembelian.index') }}" 
           class="inline-flex items-center px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali
        </a>
    </div>

    <!-- Error Alert -->
    @if($errors->any())
    <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm">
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

    <!-- Form Pembelian -->
    <form action="{{ route('transaksi.pembelian.store') }}" method="POST" id="formPembelian" class="space-y-6">
        @csrf

        <!-- Informasi Umum Nota -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-2">
                1. Informasi Transaksi
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nomor Nota / Transaksi</label>
                    <input type="text" name="nomor_pembelian" value="{{ old('nomor_pembelian', $nomorPembelianOtomatis) }}" 
                           class="w-full text-sm font-mono px-3.5 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-brand-500 focus:outline-none" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Pembelian</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" 
                           class="w-full text-sm px-3.5 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-brand-500 focus:outline-none" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Pemasok / Toko (Opsional)</label>
                    <select name="id_supplier" class="w-full text-sm px-3.5 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-brand-500 focus:outline-none">
                        <option value="">-- Beli Langsung / Toko Umum --</option>
                        @foreach($suppliers as $sup)
                            <option value="{{ $sup->id_supplier }}" {{ old('id_supplier') == $sup->id_supplier ? 'selected' : '' }}>
                                {{ $sup->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan / Keterangan (Opsional)</label>
                <input type="text" name="keterangan" value="{{ old('keterangan') }}" placeholder="Contoh: Beli di Pasar Minggu, nota toko No. 41" 
                       class="w-full text-sm px-3.5 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-brand-500 focus:outline-none">
            </div>
        </div>

        <!-- Rincian Bahan Baku yang Dibeli -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">
                    2. Rincian Bahan Baku yang Dibeli
                </h2>
                <button type="button" id="btnTambahItem" 
                        class="inline-flex items-center px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-brand-700 text-xs font-semibold rounded-lg border border-brand-200 transition">
                    <i class="fa-solid fa-plus mr-1"></i> Tambah Bahan
                </button>
            </div>

            <!-- Container Baris Item -->
            <div id="itemsContainer" class="space-y-3">
                <!-- Baris Template Default (Item 0) -->
                <div class="item-row grid grid-cols-12 gap-3 items-end p-3.5 bg-slate-50/70 border border-slate-200/80 rounded-xl">
                    <div class="col-span-12 sm:col-span-4">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Nama Bahan Baku</label>
                        <select name="items[0][id_bahan_baku]" class="select-bahan w-full text-sm px-3 py-2 border border-slate-300 rounded-lg bg-white focus:ring-2 focus:ring-brand-500" required>
                            <option value="">-- Pilih Bahan Baku --</option>
                            @foreach($bahanBaku as $bb)
                                <option value="{{ $bb->id_bahan_baku }}" data-satuan="{{ $bb->satuan }}" data-harga="{{ $bb->harga_beli }}">
                                    {{ $bb->nama_bahan_baku }} ({{ $bb->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-span-6 sm:col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Jumlah</label>
                        <input type="number" step="0.01" min="0.01" name="items[0][jumlah]" value="1" 
                               class="input-jumlah w-full text-sm px-3 py-2 border border-slate-300 rounded-lg bg-white focus:ring-2 focus:ring-brand-500" required>
                    </div>

                    <div class="col-span-6 sm:col-span-3">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Harga Beli Satuan (Rp)</label>
                        <input type="number" step="100" min="0" name="items[0][harga_beli]" value="0" 
                               class="input-harga w-full text-sm px-3 py-2 border border-slate-300 rounded-lg bg-white focus:ring-2 focus:ring-brand-500" required>
                    </div>

                    <div class="col-span-10 sm:col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Subtotal (Rp)</label>
                        <input type="text" readonly 
                               class="input-subtotal w-full text-sm px-3 py-2 border border-slate-200 rounded-lg bg-slate-100 font-bold text-slate-800" value="0">
                    </div>

                    <div class="col-span-2 sm:col-span-1 text-right">
                        <button type="button" class="btn-hapus-row w-9 h-9 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 transition flex items-center justify-center">
                            <i class="fa-solid fa-trash-can text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Total Biaya Kalkulasi -->
            <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                <span class="text-xs text-slate-500">
                    * Harga beli yang disimpan akan otomatis memperbarui harga standar bahan baku untuk kalkulasi HPP.
                </span>
                <div class="text-right">
                    <span class="text-xs font-medium text-slate-500 uppercase block">Total Pengeluaran</span>
                    <span id="grandTotalText" class="text-2xl font-black text-slate-900">Rp 0</span>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi Simpan -->
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('transaksi.pembelian.index') }}" 
               class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition">
                Batal
            </a>
            <button type="submit" 
                    class="px-6 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold rounded-xl shadow-md transition flex items-center">
                <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Transaksi Pembelian
            </button>
        </div>
    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let rowIndex = 1;
    const container = document.getElementById('itemsContainer');
    const btnTambah = document.getElementById('btnTambahItem');
    const grandTotalText = document.getElementById('grandTotalText');

    const bahanBakuOptions = `@foreach($bahanBaku as $bb)<option value="{{ $bb->id_bahan_baku }}" data-satuan="{{ $bb->satuan }}" data-harga="{{ $bb->harga_beli }}">{{ $bb->nama_bahan_baku }} ({{ $bb->satuan }})</option>@endforeach`;

    function calculateTotal() {
        let grandTotal = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.input-jumlah').value) || 0;
            const price = parseFloat(row.querySelector('.input-harga').value) || 0;
            const subtotal = qty * price;
            row.querySelector('.input-subtotal').value = subtotal.toLocaleString('id-ID');
            grandTotal += subtotal;
        });
        grandTotalText.innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
    }

    function attachRowEvents(row) {
        const select = row.querySelector('.select-bahan');
        const inputQty = row.querySelector('.input-jumlah');
        const inputHarga = row.querySelector('.input-harga');
        const btnHapus = row.querySelector('.btn-hapus-row');

        select.addEventListener('change', function () {
            const selectedOpt = select.options[select.selectedIndex];
            if (selectedOpt && selectedOpt.dataset.harga) {
                inputHarga.value = selectedOpt.dataset.harga;
            }
            calculateTotal();
        });

        inputQty.addEventListener('input', calculateTotal);
        inputHarga.addEventListener('input', calculateTotal);

        btnHapus.addEventListener('click', function () {
            if (document.querySelectorAll('.item-row').length > 1) {
                row.remove();
                calculateTotal();
            } else {
                alert('Transaksi harus memiliki minimal 1 bahan baku.');
            }
        });
    }

    // Attach row awal
    document.querySelectorAll('.item-row').forEach(attachRowEvents);
    calculateTotal();

    // Tambah baris baru
    btnTambah.addEventListener('click', function () {
        const div = document.createElement('div');
        div.className = 'item-row grid grid-cols-12 gap-3 items-end p-3.5 bg-slate-50/70 border border-slate-200/80 rounded-xl';
        div.innerHTML = `
            <div class="col-span-12 sm:col-span-4">
                <label class="block text-xs font-medium text-slate-600 mb-1">Nama Bahan Baku</label>
                <select name="items[${rowIndex}][id_bahan_baku]" class="select-bahan w-full text-sm px-3 py-2 border border-slate-300 rounded-lg bg-white focus:ring-2 focus:ring-brand-500" required>
                    <option value="">-- Pilih Bahan Baku --</option>
                    ${bahanBakuOptions}
                </select>
            </div>
            <div class="col-span-6 sm:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Jumlah</label>
                <input type="number" step="0.01" min="0.01" name="items[${rowIndex}][jumlah]" value="1" 
                       class="input-jumlah w-full text-sm px-3 py-2 border border-slate-300 rounded-lg bg-white focus:ring-2 focus:ring-brand-500" required>
            </div>
            <div class="col-span-6 sm:col-span-3">
                <label class="block text-xs font-medium text-slate-600 mb-1">Harga Beli Satuan (Rp)</label>
                <input type="number" step="100" min="0" name="items[${rowIndex}][harga_beli]" value="0" 
                       class="input-harga w-full text-sm px-3 py-2 border border-slate-300 rounded-lg bg-white focus:ring-2 focus:ring-brand-500" required>
            </div>
            <div class="col-span-10 sm:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Subtotal (Rp)</label>
                <input type="text" readonly 
                       class="input-subtotal w-full text-sm px-3 py-2 border border-slate-200 rounded-lg bg-slate-100 font-bold text-slate-800" value="0">
            </div>
            <div class="col-span-2 sm:col-span-1 text-right">
                <button type="button" class="btn-hapus-row w-9 h-9 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 transition flex items-center justify-center">
                    <i class="fa-solid fa-trash-can text-sm"></i>
                </button>
            </div>
        `;
        container.appendChild(div);
        attachRowEvents(div);
        rowIndex++;
    });
});
</script>
@endsection
