@extends('layouts.app')

@section('title', 'Tambah Biaya Overhead Pabrik (BOP)')
@section('page_title', 'Master Data / 5. Biaya Overhead Pabrik (BOP) / Tambah')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('master.bop.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar BOP
        </a>
    </div>

    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Komponen Biaya Overhead Pabrik (BOP)</h1>
        <p class="text-sm text-slate-500 mt-1">Gunakan Voice Input untuk mencatat biaya utilitas & overhead secara instan atau gunakan shortcut Icon.</p>
    </div>

    <!-- ==================== FITUR PRIORITAS UTAMA: VOICE INPUT ASSISTANT ==================== -->
    <div class="bg-gradient-to-br from-rose-600 via-rose-700 to-pink-800 text-white rounded-2xl p-6 shadow-md relative overflow-hidden">
        <div class="absolute -right-6 -bottom-6 text-rose-400/20 text-9xl pointer-events-none">
            <i class="fa-solid fa-microphone-lines"></i>
        </div>

        <div class="relative z-10 space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                    <span class="text-xs font-bold uppercase tracking-wider text-rose-100">Fitur Prioritas: Voice Recognition (Speech-to-Text)</span>
                </div>
                <span class="text-[11px] bg-rose-950/60 px-2.5 py-1 rounded-full text-rose-200 border border-rose-400/30">
                    Web Speech API Aktif
                </span>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-5">
                <button type="button" 
                        onclick="toggleVoiceBOP()" 
                        class="w-16 h-16 rounded-2xl bg-white text-rose-600 hover:bg-rose-50 hover:scale-105 active:scale-95 shadow-lg flex items-center justify-center text-2xl font-bold transition-all flex-shrink-0">
                    <i class="fa-solid fa-microphone" id="mic_icon_bop"></i>
                </button>

                <div class="flex-1 text-center sm:text-left">
                    <h3 class="font-bold text-lg text-white" id="voice_title_bop">Diktekan Biaya Overhead Pabrik</h3>
                    <p class="text-xs text-rose-100 mt-0.5" id="voice_desc_bop">
                        Klik mikrofon, lalu ucapkan contoh: <br class="hidden sm:inline"/>
                        <span class="font-mono font-semibold bg-rose-950/40 px-2 py-0.5 rounded text-rose-200">"Biaya listrik pabrik 1500000"</span> atau <span class="font-mono font-semibold bg-rose-950/40 px-2 py-0.5 rounded text-rose-200">"Pemeliharaan mesin 500000"</span>
                    </p>
                </div>

                <div id="soundwave_bop" class="hidden flex items-center space-x-1 h-8 px-3 rounded-xl bg-rose-950/50">
                    <span class="w-1 bg-rose-200 rounded-full animate-wave-1"></span>
                    <span class="w-1 bg-rose-300 rounded-full animate-wave-2"></span>
                    <span class="w-1 bg-white rounded-full animate-wave-3"></span>
                    <span class="w-1 bg-rose-300 rounded-full animate-wave-4"></span>
                    <span class="w-1 bg-rose-200 rounded-full animate-wave-5"></span>
                </div>
            </div>

            <div id="transcript_box_bop" class="hidden p-3 rounded-xl bg-rose-950/50 border border-rose-400/30 text-xs">
                <span class="text-rose-300 font-semibold mr-1"><i class="fa-solid fa-comment-dots mr-1"></i> Suara terdeteksi:</span>
                <span id="transcript_text_bop" class="text-white italic font-medium">Mendengarkan...</span>
            </div>
        </div>
    </div>

    <!-- ==================== SHORTCUT ICON PRESETS ==================== -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 space-y-2">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">
            <i class="fa-solid fa-bolt text-rose-500 mr-1"></i> Shortcut Preset Biaya Overhead (Icon Click):
        </span>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
            <button type="button" onclick="setPresetBOP('Tagihan Listrik Operasional Pabrik', 1500000)" class="p-2.5 rounded-xl border border-slate-200 hover:border-rose-400 hover:bg-rose-50/50 text-left transition flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-xs"><i class="fa-solid fa-bolt"></i></div>
                <div><div class="font-bold text-slate-800">Listrik Pabrik</div><div class="text-[10px] text-slate-400">Rp 1.500.000</div></div>
            </button>
            <button type="button" onclick="setPresetBOP('Pemeliharaan & Pelumas Mesin Produksi', 500000)" class="p-2.5 rounded-xl border border-slate-200 hover:border-rose-400 hover:bg-rose-50/50 text-left transition flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-xs"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                <div><div class="font-bold text-slate-800">Perawatan Mesin</div><div class="text-[10px] text-slate-400">Rp 500.000</div></div>
            </button>
            <button type="button" onclick="setPresetBOP('Penyusutan Alat & Mesin Produksi', 750000)" class="p-2.5 rounded-xl border border-slate-200 hover:border-rose-400 hover:bg-rose-50/50 text-left transition flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center text-xs"><i class="fa-solid fa-chart-line-down"></i></div>
                <div><div class="font-bold text-slate-800">Penyusutan Alat</div><div class="text-[10px] text-slate-400">Rp 750.000</div></div>
            </button>
            <button type="button" onclick="setPresetBOP('Biaya Air Bersih & Sanitasi Pabrik', 250000)" class="p-2.5 rounded-xl border border-slate-200 hover:border-rose-400 hover:bg-rose-50/50 text-left transition flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center text-xs"><i class="fa-solid fa-droplet"></i></div>
                <div><div class="font-bold text-slate-800">Air & Utilitas</div><div class="text-[10px] text-slate-400">Rp 250.000</div></div>
            </button>
        </div>
    </div>

    <!-- ==================== FORM INPUT ==================== -->
    <form action="{{ route('master.bop.store') }}" method="POST" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        @csrf
        @if(request('redirect_to'))
            <input type="hidden" name="redirect_to" value="{{ request('redirect_to') }}">
        @endif

        @include('partials.bom-selector', [
            'boms' => $boms,
            'selectedBomId' => old('bill_of_material_id', $selectedBomId ?? ''),
            'accent' => 'rose',
            'targetType' => 'bop',
        ])

        <div class="space-y-4">
            <div>
                <label for="komponen_biaya" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nama Komponen Biaya Overhead <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       name="komponen_biaya" 
                       id="komponen_biaya" 
                       value="{{ old('komponen_biaya') }}" 
                       maxlength="20"
                       oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '').slice(0, 20)"
                       required 
                       placeholder="Contoh: Listrik Pabrik, Gas LPG (maks 20 huruf)" 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-500 transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="jenis_biaya" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Jenis Biaya Overhead
                    </label>
                    <select name="jenis_biaya" id="jenis_biaya" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-500 transition">
                        <option value="variabel" {{ old('jenis_biaya', 'variabel') === 'variabel' ? 'selected' : '' }}>Biaya Variabel (per Batch / Produksi)</option>
                        <option value="tetap" {{ old('jenis_biaya') === 'tetap' ? 'selected' : '' }}>Biaya Tetap (Penyusutan / Sewa)</option>
                    </select>
                </div>

                <div>
                    <label for="total_biaya" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                        Total Estimasi Biaya (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-xs font-semibold text-slate-400">
                            Rp
                        </div>
                        <input type="number" 
                               step="1" 
                               min="0" 
                               name="total_biaya" 
                               id="total_biaya" 
                               value="{{ old('total_biaya', '') }}" 
                               onkeydown="if(['-','+','e','E','.',','].includes(event.key)) event.preventDefault()"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                               required 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 font-mono text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-500 transition">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end space-x-3 pt-3 border-t border-slate-100">
            <a href="{{ route('master.bop.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium transition shadow-sm">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold transition shadow-sm hover:shadow flex items-center">
                <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Biaya Overhead
            </button>
        </div>

    </form>

</div>

@push('scripts')
<script>
    function setPresetBOP(komponen, total) {
        document.getElementById('komponen_biaya').value = komponen;
        document.getElementById('total_biaya').value = total;
    }

    let recognitionBOP = null;
    let isRecordingBOP = false;

    if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        recognitionBOP = new SpeechRecognition();
        recognitionBOP.lang = 'id-ID';
        recognitionBOP.continuous = false;
        recognitionBOP.interimResults = true;

        recognitionBOP.onstart = function() {
            isRecordingBOP = true;
            document.getElementById('soundwave_bop').classList.remove('hidden');
            document.getElementById('transcript_box_bop').classList.remove('hidden');
            document.getElementById('voice_title_bop').textContent = "Mendengarkan...";
            document.getElementById('mic_icon_bop').className = "fa-solid fa-stop text-white animate-pulse";
        };

        recognitionBOP.onresult = function(event) {
            let transcript = '';
            for (let i = event.resultIndex; i < event.results.length; ++i) {
                transcript += event.results[i][0].transcript;
            }
            document.getElementById('transcript_text_bop').textContent = `"${transcript}"`;
            parseBOPVoice(transcript);
        };

        recognitionBOP.onend = function() {
            isRecordingBOP = false;
            document.getElementById('soundwave_bop').classList.add('hidden');
            document.getElementById('mic_icon_bop').className = "fa-solid fa-microphone text-rose-600";
            document.getElementById('voice_title_bop').textContent = "Diktekan Biaya Overhead Pabrik";
        };
    }

    function toggleVoiceBOP() {
        if (!recognitionBOP) {
            alert('Browser Anda tidak mendukung Web Speech Recognition.');
            return;
        }
        if (isRecordingBOP) {
            recognitionBOP.stop();
        } else {
            recognitionBOP.start();
        }
    }

    function parseBOPVoice(text) {
        const lower = text.toLowerCase();
        let biayaValue = null;

        const ribuMatch = lower.match(/(\d+(?:[\.,]\d+)?)\s*(?:ribu|rb|k)\b/i);
        const numMatch = lower.match(/(?:biaya|sebesar|rp|total)?\s*(\d{1,3}(?:[\.,]\d{3})+|\d{4,})\b/i);

        if (ribuMatch) {
            biayaValue = Math.round(parseFloat(ribuMatch[1].replace(',', '.')) * 1000);
        } else if (numMatch) {
            biayaValue = parseInt(numMatch[1].replace(/[\.,]/g, ''), 10);
        }

        if (biayaValue !== null && !isNaN(biayaValue)) {
            document.getElementById('total_biaya').value = biayaValue;
        }

        let cleanedName = lower
            .replace(/(?:biaya|sebesar|rp|total)\s*\d+(?:[\.,]\d+)*(?:\s*(?:ribu|rb|k))?/gi, '')
            .replace(/\b\d+(?:[\.,]\d+)*\s*(?:ribu|rb|k)\b/gi, '')
            .replace(/\b\d{1,3}(?:[\.,]\d{3})+\b/gi, '')
            .replace(/\b\d{4,}\b/gi, '')
            .replace(/[.,]+$/g, '')
            .replace(/\s+/g, ' ')
            .trim();

        if (cleanedName.length > 2) {
            const formatted = cleanedName.replace(/\b\w/g, c => c.toUpperCase());
            document.getElementById('komponen_biaya').value = formatted;
        }
    }
</script>
@endpush
@endsection
