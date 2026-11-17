@extends('layouts.app')

@section('title', 'Tambah Bahan Baku (BBB)')
@section('page_title', 'Master Data / 2. Bahan Baku (BBB) / Tambah')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('master.bahan-baku.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar Bahan Baku
        </a>
    </div>

    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Master Data Bahan Baku (BBB)</h1>
        <p class="text-sm text-slate-500 mt-1">Dapat diisi secara manual, menggunakan shortcut Icon, atau melalui perintah suara (Voice Input).</p>
    </div>

    <!-- ==================== FITUR PRIORITAS UTAMA: VOICE INPUT ASSISTANT ==================== -->
    <div class="bg-gradient-to-br from-amber-500 via-amber-600 to-amber-700 text-white rounded-2xl p-6 shadow-md relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute -right-6 -bottom-6 text-amber-400/20 text-9xl pointer-events-none">
            <i class="fa-solid fa-microphone-lines"></i>
        </div>

        <div class="relative z-10 space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-100">Fitur Prioritas: Voice Recognition (Speech-to-Text)</span>
                </div>
                <span class="text-[11px] bg-amber-800/60 px-2.5 py-1 rounded-full text-amber-200 border border-amber-400/30">
                    Web Speech API Aktif
                </span>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-5">
                <!-- Large Mic Button -->
                <button type="button" 
                        id="btn_mic_bbb" 
                        onclick="toggleVoiceRecognition()" 
                        class="w-16 h-16 rounded-2xl bg-white text-amber-600 hover:bg-amber-50 hover:scale-105 active:scale-95 shadow-lg flex items-center justify-center text-2xl font-bold transition-all flex-shrink-0">
                    <i class="fa-solid fa-microphone" id="mic_icon"></i>
                </button>

                <!-- Status & Speech Instruction -->
                <div class="flex-1 text-center sm:text-left">
                    <h3 class="font-bold text-lg text-white" id="voice_status_title">Diktekan Data Bahan Baku Anda</h3>
                    <p class="text-xs text-amber-100 mt-0.5" id="voice_status_desc">
                        Klik tombol mikrofon di samping, lalu ucapkan contoh: <br class="hidden sm:inline"/>
                        <span class="font-mono font-semibold bg-amber-800/40 px-2 py-0.5 rounded text-amber-200">"Tambah bahan baku Kayu Mahoni 50 pcs harga 450000"</span>
                    </p>
                </div>

                <!-- Animated Soundwave Indicator (Muncul saat recording) -->
                <div id="soundwave_box" class="hidden flex items-center space-x-1 h-8 px-3 rounded-xl bg-amber-900/50">
                    <span class="w-1 bg-amber-200 rounded-full animate-wave-1"></span>
                    <span class="w-1 bg-amber-300 rounded-full animate-wave-2"></span>
                    <span class="w-1 bg-white rounded-full animate-wave-3"></span>
                    <span class="w-1 bg-amber-300 rounded-full animate-wave-4"></span>
                    <span class="w-1 bg-amber-200 rounded-full animate-wave-5"></span>
                </div>
            </div>

            <!-- Live Speech Result Transcript -->
            <div id="voice_transcript_box" class="hidden p-3 rounded-xl bg-amber-950/40 border border-amber-400/30 text-xs">
                <span class="text-amber-300 font-semibold mr-1"><i class="fa-solid fa-comment-dots mr-1"></i> Suara terdeteksi:</span>
                <span id="voice_transcript_text" class="text-white italic font-medium">Mendengarkan...</span>
            </div>
        </div>
    </div>

    <!-- ==================== FITUR SHORTCUT ICON ==================== -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 space-y-2">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">
            <i class="fa-solid fa-bolt text-amber-500 mr-1"></i> Shortcut Preset Material (Icon Click):
        </span>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
            <button type="button" onclick="setPreset('Kayu Mahoni Solid Grade A', 'M3', 450000)" class="p-2.5 rounded-xl border border-slate-200 hover:border-amber-400 hover:bg-amber-50/50 text-left transition flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-xs"><i class="fa-solid fa-tree"></i></div>
                <div><div class="font-bold text-slate-800">Kayu Mahoni</div><div class="text-[10px] text-slate-400">Rp 450.000 / M3</div></div>
            </button>
            <button type="button" onclick="setPreset('Plat Besi SPCC 1.2mm', 'Lembar', 175000)" class="p-2.5 rounded-xl border border-slate-200 hover:border-amber-400 hover:bg-amber-50/50 text-left transition flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-xs"><i class="fa-solid fa-sheet-plastic"></i></div>
                <div><div class="font-bold text-slate-800">Plat Besi SPCC</div><div class="text-[10px] text-slate-400">Rp 175.000 / Lbr</div></div>
            </button>
            <button type="button" onclick="setPreset('Busa High-Density Super', 'Set', 160000)" class="p-2.5 rounded-xl border border-slate-200 hover:border-amber-400 hover:bg-amber-50/50 text-left transition flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center text-xs"><i class="fa-solid fa-couch"></i></div>
                <div><div class="font-bold text-slate-800">Busa Foam</div><div class="text-[10px] text-slate-400">Rp 160.000 / Set</div></div>
            </button>
            <button type="button" onclick="setPreset('Cat Finishing Duco Gloss', 'Liter', 75000)" class="p-2.5 rounded-xl border border-slate-200 hover:border-amber-400 hover:bg-amber-50/50 text-left transition flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center text-xs"><i class="fa-solid fa-paint-roller"></i></div>
                <div><div class="font-bold text-slate-800">Cat Duco</div><div class="text-[10px] text-slate-400">Rp 75.000 / Ltr</div></div>
            </button>
        </div>
    </div>

    <!-- ==================== FORM INPUT ==================== -->
    <form action="{{ route('master.bahan-baku.store') }}" method="POST"
      id="formBahanBaku"
      class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
    @csrf

    <div class="space-y-4">

       <!-- Nama Bahan Baku dari Master BOM -->
<div>
    <label for="nama_bahan_baku"
           class="block text-xs font-semibold text-slate-700 uppercase mb-1.5">
        Nama BOM <span class="text-rose-500">*</span>
    </label>

    <select name="nama_bahan_baku"
            id="nama_bahan_baku"
            required
            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-sm">

        <option value="">-- Pilih Nama BOM --</option>

        @foreach($daftarBahanBaku as $bahan)
            <option value="{{ $bahan->nama_bom }}"
                {{ old('nama_bahan_baku') == $bahan->nama_bom ? 'selected' : '' }}>
                {{ $bahan->nama_bom }}
            </option>
        @endforeach

    </select>
</div>

        <!-- Satuan dan Harga -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            <div>
                <label for="satuan"
                       class="block text-xs font-semibold text-slate-700 uppercase mb-1.5">
                    Satuan Pengukuran
                </label>

                <input type="text"
                       name="satuan"
                       id="satuan"
                       value="{{ old('satuan', 'Pcs') }}"
                       list="daftar_satuan"
                       required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-sm">

                <datalist id="daftar_satuan">
                    <option value="Pcs">
                    <option value="Unit">
                    <option value="Kg">
                    <option value="M3">
                    <option value="Meter">
                    <option value="Lembar">
                    <option value="Liter">
                    <option value="Set">
                </datalist>
            </div>

            <div>
                <label for="harga_beli"
                       class="block text-xs font-semibold text-slate-700 uppercase mb-1.5">
                    Harga Beli Satuan (Rp)
                </label>

                <input type="number"
                       name="harga_beli"
                       id="harga_beli"
                       value="{{ old('harga_beli', 0) }}"
                       min="0"
                       step="0.01"
                       required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-sm">
            </div>
        </div>

        <div class="border-t border-slate-200 pt-5">
            <h3 class="text-sm font-bold text-slate-800 mb-1">
                Perhitungan Persediaan Bahan Baku
            </h3>

            <p class="text-xs text-slate-500 mb-4">
                Masukkan jumlah persediaan awal, pembelian, dan persediaan akhir.
                Sistem akan menghitung pemakaian secara otomatis.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                <!-- Persediaan Awal -->
                <div>
                    <label for="persediaan_awal"
                           class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Persediaan Awal
                    </label>

                    <input type="number"
                           name="persediaan_awal"
                           id="persediaan_awal"
                           value="{{ old('persediaan_awal', 0) }}"
                           min="0"
                           step="0.01"
                           required
                           class="stok-input w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>

                <!-- Pembelian -->
                <div>
                    <label for="pembelian"
                           class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Pembelian
                    </label>

                    <input type="number"
                           name="pembelian"
                           id="pembelian"
                           value="{{ old('pembelian', 0) }}"
                           min="0"
                           step="0.01"
                           required
                           class="stok-input w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>

                <!-- Persediaan Akhir -->
                <div>
                    <label for="persediaan_akhir"
                           class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Persediaan Akhir
                    </label>

                    <input type="number"
                           name="persediaan_akhir"
                           id="persediaan_akhir"
                           value="{{ old('persediaan_akhir', 0) }}"
                           min="0"
                           step="0.01"
                           required
                           class="stok-input w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
        </div>

        <!-- Hasil Perhitungan -->
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 space-y-4">

            <h3 class="text-sm font-bold text-amber-900">
                Hasil Perhitungan Otomatis
            </h3>

            <div class="flex justify-between items-center">
                <span class="text-sm text-slate-600">
                    Pemakaian Bahan Baku
                </span>

                <span id="hasil_pemakaian"
                      class="text-lg font-bold text-slate-900">
                    0
                </span>
            </div>

            <div class="flex justify-between items-center border-t border-amber-200 pt-3">
                <span class="text-sm text-slate-600">
                    Total Biaya Pemakaian
                </span>

                <span id="hasil_biaya"
                      class="text-xl font-bold text-amber-700">
                    Rp0
                </span>
            </div>

            <input type="hidden"
                   name="pemakaian"
                   id="pemakaian">

            <input type="hidden"
                   name="biaya_pemakaian"
                   id="biaya_pemakaian">

            <p id="pesan_error" class="hidden text-xs text-red-600">
                Persediaan akhir tidak boleh melebihi total persediaan tersedia.
            </p>
        </div>

    </div>

    <!-- Tombol -->
    <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">

        <a href="{{ route('master.bahan-baku.index') }}"
           class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-700 text-sm">
            Batal
        </a>

        <button type="submit"
                id="btnSimpan"
                class="px-6 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold">
            <i class="fa-solid fa-floppy-disk mr-2"></i>
            Simpan Bahan Baku
        </button>

    </div>
</form>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const awal = document.getElementById('persediaan_awal');
    const pembelian = document.getElementById('pembelian');
    const akhir = document.getElementById('persediaan_akhir');
    const harga = document.getElementById('harga_beli');

    const hasilPemakaian = document.getElementById('hasil_pemakaian');
    const hasilBiaya = document.getElementById('hasil_biaya');

    const inputPemakaian = document.getElementById('pemakaian');
    const inputBiaya = document.getElementById('biaya_pemakaian');

    const pesanError = document.getElementById('pesan_error');
    const btnSimpan = document.getElementById('btnSimpan');

    const rupiah = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 2
    });

    function hitungBiaya() {

        const stokAwal = parseFloat(awal.value) || 0;
        const jumlahPembelian = parseFloat(pembelian.value) || 0;
        const stokAkhir = parseFloat(akhir.value) || 0;
        const hargaBeli = parseFloat(harga.value) || 0;

        const totalTersedia = stokAwal + jumlahPembelian;
        const pemakaian = totalTersedia - stokAkhir;

        const valid = stokAkhir <= totalTersedia;

        const biaya = valid ? pemakaian * hargaBeli : 0;

        hasilPemakaian.textContent =
            valid ? pemakaian.toLocaleString('id-ID') : 'Tidak valid';

        hasilBiaya.textContent = rupiah.format(biaya);

        inputPemakaian.value = valid ? pemakaian : '';
        inputBiaya.value = valid ? biaya : '';

        pesanError.classList.toggle('hidden', valid);
        btnSimpan.disabled = !valid;

        btnSimpan.classList.toggle('opacity-50', !valid);
        btnSimpan.classList.toggle('cursor-not-allowed', !valid);
    }

    [awal, pembelian, akhir, harga].forEach(input => {
        input.addEventListener('input', hitungBiaya);
    });

    document.getElementById('formBahanBaku')
        .addEventListener('submit', function(e) {
            hitungBiaya();

            if (btnSimpan.disabled) {
                e.preventDefault();
            }
        });

    hitungBiaya();
});
</script>
<script>
    function setPreset(nama, satuan, harga) {
        document.getElementById('nama_bahan_baku').value = nama;
        document.getElementById('satuan').value = satuan;
        document.getElementById('harga_beli').value = harga;
    }

    // ==================== IMPLEMENTASI WEB SPEECH API (VOICE INPUT) ====================
    let recognition = null;
    let isRecording = false;

    if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        recognition = new SpeechRecognition();
        recognition.lang = 'id-ID';
        recognition.continuous = false;
        recognition.interimResults = true;

        recognition.onstart = function() {
            isRecording = true;
            document.getElementById('soundwave_box').classList.remove('hidden');
            document.getElementById('voice_transcript_box').classList.remove('hidden');
            document.getElementById('voice_status_title').textContent = "Mendengarkan Perintah Suara...";
            document.getElementById('voice_status_desc').textContent = "Ucapkan nama bahan, satuan, dan harganya...";
            document.getElementById('mic_icon').className = "fa-solid fa-stop text-rose-600 animate-pulse";
        };

        recognition.onresult = function(event) {
            let transcript = '';
            for (let i = event.resultIndex; i < event.results.length; ++i) {
                transcript += event.results[i][0].transcript;
            }
            document.getElementById('voice_transcript_text').textContent = `"${transcript}"`;

            // Parsing natural speech: contoh "Tambah bahan baku Kayu 50 pcs harga 10000"
            parseBahanBakuVoice(transcript);
        };

        recognition.onerror = function(event) {
            console.error('Speech error:', event.error);
            stopVoice();
        };

        recognition.onend = function() {
            stopVoice();
        };
    } else {
        document.getElementById('voice_status_desc').textContent = "Browser Anda belum mendukung Web Speech API.";
    }

    function toggleVoiceRecognition() {
        if (!recognition) {
            alert('Browser Anda tidak mendukung Web Speech Recognition.');
            return;
        }
        if (isRecording) {
            recognition.stop();
        } else {
            recognition.start();
        }
    }

    function stopVoice() {
        isRecording = false;
        document.getElementById('soundwave_box').classList.add('hidden');
        document.getElementById('mic_icon').className = "fa-solid fa-microphone text-amber-600";
        document.getElementById('voice_status_title').textContent = "Diktekan Data Bahan Baku Anda";
        document.getElementById('voice_status_desc').textContent = "Klik mikrofon untuk mengulang dikte suara...";
    }

    function parseBahanBakuVoice(text) {
        const lower = text.toLowerCase();

        // 1. Ekstrak Harga: misal "harga 10000" atau "rp 50000"
        const hargaMatch = lower.match(/(?:harga|rp|biaya|sebesar)\s*(\d+(?:[\.,]\d+)?)/i);
        if (hargaMatch) {
            const rawHarga = hargaMatch[1].replace(/[\.,]/g, '');
            document.getElementById('harga_beli').value = rawHarga;
        }

        // 2. Ekstrak Satuan: pcs, kg, m3, meter, lembar, liter, batang
        const satuanMatch = lower.match(/\b(pcs|unit|kg|m3|meter|lembar|liter|batang|set|roll)\b/i);
        if (satuanMatch) {
            document.getElementById('satuan').value = satuanMatch[1].toUpperCase();
        }

        // 3. Ekstrak Nama: hapus kata pemicu "tambah bahan baku", "bahan baku", "harga ...", dsb.
        let cleanedName = lower
            .replace(/tambah\s*(?:bahan\s*baku)?/gi, '')
            .replace(/bahan\s*baku/gi, '')
            .replace(/(?:harga|rp|biaya|sebesar)\s*\d+/gi, '')
            .replace(/\b\d+\s*(?:pcs|unit|kg|m3|meter|lembar|liter|batang|set|roll)\b/gi, '')
            .trim();

        if (cleanedName.length > 2) {
            // Capitalize each word
            const formattedName = cleanedName.replace(/\b\w/g, c => c.toUpperCase());
            document.getElementById('nama_bahan_baku').value = formattedName;
        }
    }
</script>
@endpush
@endsection
