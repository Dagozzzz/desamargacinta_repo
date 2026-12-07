@extends('layouts.app')

@section('title', 'Tambah Biaya Tenaga Kerja (BTKL)')
@section('page_title', 'Master Data / 4. Biaya Tenaga Kerja Langsung (BTKL) / Tambah')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('master.btkl.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar BTKL
        </a>
    </div>

    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Tarif Tenaga Kerja Langsung (BTKL)</h1>
        <p class="text-sm text-slate-500 mt-1">Gunakan Voice Input untuk mencatat tarif pekerja secara lisan atau gunakan shortcut Icon.</p>
    </div>

    <!-- ==================== FITUR PRIORITAS UTAMA: VOICE INPUT ASSISTANT ==================== -->
    <div class="bg-gradient-to-br from-purple-600 via-purple-700 to-indigo-800 text-white rounded-2xl p-6 shadow-md relative overflow-hidden">
        <div class="absolute -right-6 -bottom-6 text-purple-400/20 text-9xl pointer-events-none">
            <i class="fa-solid fa-microphone-lines"></i>
        </div>

        <div class="relative z-10 space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                    <span class="text-xs font-bold uppercase tracking-wider text-purple-100">Fitur Prioritas: Voice Recognition (Speech-to-Text)</span>
                </div>
                <span class="text-[11px] bg-purple-900/60 px-2.5 py-1 rounded-full text-purple-200 border border-purple-400/30">
                    Web Speech API Aktif
                </span>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-5">
                <button type="button" 
                        onclick="toggleVoiceBTKL()" 
                        class="w-16 h-16 rounded-2xl bg-white text-purple-700 hover:bg-purple-50 hover:scale-105 active:scale-95 shadow-lg flex items-center justify-center text-2xl font-bold transition-all flex-shrink-0">
                    <i class="fa-solid fa-microphone" id="mic_icon_btk"></i>
                </button>

                <div class="flex-1 text-center sm:text-left">
                    <h3 class="font-bold text-lg text-white" id="voice_title_btk">Ditekan Tarif Tenaga Kerja</h3>
                    <p class="text-xs text-purple-100 mt-0.5" id="voice_desc_btk">
                        Klik mikrofon, lalu ucapkan contoh: <br class="hidden sm:inline"/>
                        <span class="font-mono font-semibold bg-purple-950/40 px-2 py-0.5 rounded text-purple-200">"Bagian dapur tarif 35000 per jam"</span> atau <span class="font-mono font-semibold bg-purple-950/40 px-2 py-0.5 rounded text-purple-200">"Tukang angkut 25000"</span>
                    </p>
                </div>

                <div id="soundwave_btk" class="hidden flex items-center space-x-1 h-8 px-3 rounded-xl bg-purple-950/50">
                    <span class="w-1 bg-purple-200 rounded-full animate-wave-1"></span>
                    <span class="w-1 bg-purple-300 rounded-full animate-wave-2"></span>
                    <span class="w-1 bg-white rounded-full animate-wave-3"></span>
                    <span class="w-1 bg-purple-300 rounded-full animate-wave-4"></span>
                    <span class="w-1 bg-purple-200 rounded-full animate-wave-5"></span>
                </div>
            </div>

            <div id="transcript_box_btk" class="hidden p-3 rounded-xl bg-purple-950/50 border border-purple-400/30 text-xs">
                <span class="text-purple-300 font-semibold mr-1"><i class="fa-solid fa-comment-dots mr-1"></i> Suara terdeteksi:</span>
                <span id="transcript_text_btk" class="text-white italic font-medium">Mendengarkan...</span>
            </div>
        </div>
    </div>

    <!-- ==================== SHORTCUT ICON PRESETS ==================== -->
    <!-- <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 space-y-2">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">
            <i class="fa-solid fa-bolt text-purple-500 mr-1"></i> Shortcut Preset Posisi Pekerja (Icon Click):
        </span>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
            <button type="button" onclick="setPresetBTK('Tukang Kayu Utama / Perakitan', 35000)" class="p-2.5 rounded-xl border border-slate-200 hover:border-purple-400 hover:bg-purple-50/50 text-left transition flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-xs"><i class="fa-solid fa-hammer"></i></div>
                <div><div class="font-bold text-slate-800">Tukang Kayu</div><div class="text-[10px] text-slate-400">Rp 35.000 / Jam</div></div>
            </button>
            <button type="button" onclick="setPresetBTK('Operator Las & Konstruksi Logam', 32000)" class="p-2.5 rounded-xl border border-slate-200 hover:border-purple-400 hover:bg-purple-50/50 text-left transition flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-xs"><i class="fa-solid fa-fire"></i></div>
                <div><div class="font-bold text-slate-800">Operator Las</div><div class="text-[10px] text-slate-400">Rp 32.000 / Jam</div></div>
            </button>
            <button type="button" onclick="setPresetBTK('Tukang Finishing & Sanding Cat', 30000)" class="p-2.5 rounded-xl border border-slate-200 hover:border-purple-400 hover:bg-purple-50/50 text-left transition flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center text-xs"><i class="fa-solid fa-spray-can"></i></div>
                <div><div class="font-bold text-slate-800">Finishing Cat</div><div class="text-[10px] text-slate-400">Rp 30.000 / Jam</div></div>
            </button>
            <button type="button" onclick="setPresetBTK('Operator Jahit Busa & Pembungkus', 28000)" class="p-2.5 rounded-xl border border-slate-200 hover:border-purple-400 hover:bg-purple-50/50 text-left transition flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center text-xs"><i class="fa-solid fa-scissors"></i></div>
                <div><div class="font-bold text-slate-800">Operator Jahit</div><div class="text-[10px] text-slate-400">Rp 28.000 / Jam</div></div>
            </button>
        </div>
    </div> -->

    <!-- ==================== FORM INPUT ==================== -->
    <form action="{{ route('master.btkl.store') }}" method="POST" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        @csrf
        @if(request('redirect_to'))
            <input type="hidden" name="redirect_to" value="{{ request('redirect_to') }}">
        @endif

        @include('partials.bom-selector', [
            'boms' => $boms,
            'selectedBomId' => old('bill_of_material_id', $selectedBomId ?? ''),
            'accent' => 'purple',
            'targetType' => 'btkl',
        ])

        <div class="space-y-4">
            <div>
                <label for="pekerja" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nama Pekerjaan / Posisi Pekerja <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       name="pekerja" 
                       id="pekerja" 
                       value="{{ old('pekerja') }}" 
                       required 
                       placeholder="Contoh: Pengolah Coconut Oil, Packing Produk" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="jam_kerja" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Alokasi Jam Kerja (Jam) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" 
                           step="any" 
                           min="0.01" 
                           name="jam_kerja" 
                           id="jam_kerja" 
                           value="{{ old('jam_kerja', 1) }}" 
                           oninput="hitungEstimasiBtkl()"
                           required 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 font-mono text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                </div>

                <div>
                    <label for="tarif_per_jam" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Tarif Upah Per Jam Kerja (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-xs font-semibold text-slate-400">
                            Rp
                        </div>
                        <input type="number" 
                               step="any" 
                               min="1" 
                               name="tarif_per_jam" 
                               id="tarif_per_jam" 
                               value="{{ old('tarif_per_jam', '') }}" 
                               oninput="hitungEstimasiBtkl()"
                               required 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 font-mono text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                    </div>
                </div>
            </div>

            <div class="p-3.5 rounded-xl bg-purple-50 border border-purple-200 flex items-center justify-between">
                <span class="text-xs font-semibold text-purple-800">Total BTKL Per Batch BOM (Jam &times; Tarif):</span>
                <span id="total_btkl_preview" class="text-base font-extrabold font-mono text-purple-900">Rp 0</span>
            </div>
        </div>

        <div class="flex items-center justify-end space-x-3 pt-3 border-t border-slate-100">
            <a href="{{ route('master.btkl.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium transition shadow-sm">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white text-sm font-semibold transition shadow-sm hover:shadow flex items-center">
                <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Tenaga Kerja
            </button>
        </div>

    </form>

</div>

@push('scripts')
<script>
    function hitungEstimasiBtkl() {
        const jam = parseFloat(document.getElementById('jam_kerja')?.value) || 0;
        const tarif = parseFloat(document.getElementById('tarif_per_jam')?.value) || 0;
        const total = jam * tarif;
        const preview = document.getElementById('total_btkl_preview');
        if (preview) {
            preview.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
    }

    function setPresetBTK(pekerja, tarif) {
        document.getElementById('pekerja').value = pekerja;
        document.getElementById('tarif_per_jam').value = tarif;
        hitungEstimasiBtkl();
    }

    let recognitionBTK = null;
    let isRecordingBTK = false;

    if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        recognitionBTK = new SpeechRecognition();
        recognitionBTK.lang = 'id-ID';
        recognitionBTK.continuous = false;
        recognitionBTK.interimResults = true;

        recognitionBTK.onstart = function() {
            isRecordingBTK = true;
            document.getElementById('soundwave_btk').classList.remove('hidden');
            document.getElementById('transcript_box_btk').classList.remove('hidden');
            document.getElementById('voice_title_btk').textContent = "Mendengarkan...";
            document.getElementById('mic_icon_btk').className = "fa-solid fa-stop text-rose-600 animate-pulse";
        };

        recognitionBTK.onresult = function(event) {
            let transcript = '';
            for (let i = event.resultIndex; i < event.results.length; ++i) {
                transcript += event.results[i][0].transcript;
            }
            document.getElementById('transcript_text_btk').textContent = `"${transcript}"`;
            parseBTKVoice(transcript);
        };

        recognitionBTK.onend = function() {
            isRecordingBTK = false;
            document.getElementById('soundwave_btk').classList.add('hidden');
            document.getElementById('mic_icon_btk').className = "fa-solid fa-microphone text-purple-700";
            document.getElementById('voice_title_btk').textContent = "Diktekan Tarif Tenaga Kerja";
        };
    }

    function toggleVoiceBTKL() {
        if (!recognitionBTK) {
            alert('Browser Anda tidak mendukung Web Speech Recognition.');
            return;
        }
        if (isRecordingBTK) {
            recognitionBTK.stop();
        } else {
            recognitionBTK.start();
        }
    }

    function parseBTKVoice(text) {
        const lower = text.toLowerCase();
<<<<<<< HEAD
        let tarifValue = null;

        // 1. Cek format "20 ribu" / "20 rb" / "20k"
        const ribuMatch = lower.match(/(\d+(?:[\.,]\d+)?)\s*(?:ribu|rb|k)\b/i);
        // 2. Cek format angka ribuan bertitik/koma atau >= 4 digit (misal: 20.000, 35000)
        const numMatch = lower.match(/(?:tarif|upah|harga|rp|sebesar)?\s*(\d{1,3}(?:[\.,]\d{3})+|\d{4,})\b/i);

        if (ribuMatch) {
            tarifValue = Math.round(parseFloat(ribuMatch[1].replace(',', '.')) * 1000);
        } else if (numMatch) {
            tarifValue = parseInt(numMatch[1].replace(/[\.,]/g, ''), 10);
        }

        if (tarifValue !== null && !isNaN(tarifValue)) {
            document.getElementById('tarif_per_jam').value = tarifValue;
        }

        let cleanedName = lower
            .replace(/(?:tarif|upah|harga|rp|sebesar)\s*\d+(?:[\.,]\d+)*(?:\s*(?:ribu|rb|k))?/gi, '')
            .replace(/\b\d+(?:[\.,]\d+)*\s*(?:ribu|rb|k)\b/gi, '')
            .replace(/\b\d{1,3}(?:[\.,]\d{3})+\b/gi, '')
            .replace(/\b\d{4,}\b/gi, '')
=======
        const jamMatch = lower.match(/(\d+(?:[\.,]\d+)?)\s*jam\b/i);
        if (jamMatch) {
            document.getElementById('jam_kerja').value = jamMatch[1].replace(',', '.');
        }

        const tarifMatch = lower.match(/(?:tarif|upah|harga|rp|sebesar)\s*(\d+(?:[\.,]\d+)?)/i) || lower.match(/\b(\d{4,})\b/);
        if (tarifMatch) {
            document.getElementById('tarif_per_jam').value = tarifMatch[1].replace(/[\.,]/g, '');
        }

        let cleanedName = lower
            .replace(/(?:tarif|upah|harga|rp|sebesar)\s*\d+/gi, '')
            .replace(/\d+(?:[\.,]\d+)?\s*jam\b/gi, '')
>>>>>>> 50da1609d2998b10154ca9756a5907b1a43f6d69
            .replace(/\bper\s*jam\b/gi, '')
            .replace(/[.,]+$/g, '')
            .replace(/\s+/g, ' ')
            .trim();

        if (cleanedName.length > 2) {
            const formatted = cleanedName.replace(/\b\w/g, c => c.toUpperCase());
            document.getElementById('pekerja').value = formatted;
        }
        hitungEstimasiBtkl();
    }

    document.addEventListener('DOMContentLoaded', hitungEstimasiBtkl);
</script>
@endpush
@endsection
