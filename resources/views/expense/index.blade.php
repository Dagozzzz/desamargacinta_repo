@extends('layouts.app')

@section('title', 'Pencatatan Beban Harian')

@section('content')
{{-- Implementasi KF-014 (Quick Icon Pad) & KF-015 (Voice Logger) --}}
<div x-data="expenseLogger()" class="max-w-md mx-auto space-y-4">
    <div class="bg-white rounded-3xl p-5 shadow-sm border border-gray-200 space-y-4">
        <div>
            <h2 class="text-lg font-black text-gray-800">Pencatatan Pengeluaran Cepat</h2>
            <p class="text-xs text-gray-500">Ketuk ikon pengeluaran atau tekan tombol suara</p>
        </div>

        {{-- 1. Perekam Suara (Voice Logger Web Speech API id-ID - KF-015, AE-01) --}}
        <div class="p-4 bg-emerald-50 rounded-2xl border border-emerald-100 flex flex-col items-center justify-center space-y-2">
            <button @click="toggleSpeech()" 
                    :class="isListening ? 'bg-red-600 animate-bounce' : 'bg-green-700'"
                    class="w-16 h-16 rounded-full text-white shadow-lg flex items-center justify-center text-2xl active:scale-95 transition">
                <span x-text="isListening ? '⏹️' : '🎙️'"></span>
            </button>
            <p class="text-xs font-bold text-gray-700" x-text="isListening ? 'Mendengarkan... Bicara sekarang!' : 'Tekan mic dan ucapkan: Beli gas melon 30 ribu'"></p>
            <template x-if="speechError">
                <p class="text-xs text-red-600 font-semibold" x-text="speechError"></p>
            </template>
        </div>

        {{-- 2. Papan Ikon Cepat (Quick Icon Pad - KF-014: 5 Kategori Wajib) --}}
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Pilih Jenis Pengeluaran:</label>
            <div class="grid grid-cols-3 gap-2">
                <template x-for="cat in categories" :key="cat.name">
                    <button @click="selectCategory(cat.name)"
                            :class="selectedCategory === cat.name ? 'border-green-600 bg-green-50 shadow-sm' : 'border-gray-200 bg-white'"
                            class="p-3 border-2 rounded-2xl flex flex-col items-center justify-center space-y-1 active:scale-95 transition min-h-[70px]">
                        <span class="text-2xl" x-text="cat.icon"></span>
                        <span class="text-[11px] font-bold text-gray-800 text-center leading-tight" x-text="cat.name"></span>
                    </button>
                </template>
            </div>
        </div>

        {{-- 3. Form Input Nominal & Keterangan --}}
        <div class="space-y-3 pt-2">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nominal Uang (Rp):</label>
                <input type="number" x-model.number="nominal" placeholder="Contoh: 30000"
                       class="w-full p-3 border rounded-xl font-black text-xl text-green-800 focus:ring-2 focus:ring-green-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Catatan / Keterangan Singkat:</label>
                <input type="text" x-model="keterangan" placeholder="Contoh: Beli bensin kurir oleh-oleh"
                       class="w-full p-2.5 border rounded-xl text-sm focus:ring-2 focus:ring-green-500">
            </div>

            {{-- Tombol Konfirmasi Simpan (KF-015: Selalu butuh 1 ketukan konfirmasi) --}}
            <button @click="saveExpense()" 
                    :disabled="!nominal || nominal <= 0"
                    class="w-full py-3.5 bg-green-700 disabled:bg-gray-300 text-white font-black rounded-xl text-sm shadow-md active:scale-98 transition">
                💾 Simpan Pengeluaran
            </button>
        </div>
    </div>
</div>

<script>
function expenseLogger() {
    return {
        categories: [
            { name: 'Bahan Dapur', icon: '🍳' },
            { name: 'Gas Elpiji', icon: '🔥' },
            { name: 'Bensin/Transport', icon: '🛵' },
            { name: 'Kemasan/Plastik', icon: '📦' },
            { name: 'Lain-lain', icon: '📝' }
        ],
        selectedCategory: 'Bahan Dapur',
        nominal: '',
        keterangan: '',
        isListening: false,
        speechError: null,
        recognition: null,

        selectCategory(name) {
            this.selectedCategory = name;
        },

        toggleSpeech() {
            if (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window)) {
                this.speechError = 'Suara belum didukung di browser ini. Gunakan tombol ikon di bawah.';
                return;
            }

            if (this.isListening) {
                if (this.recognition) this.recognition.stop();
                this.isListening = false;
                return;
            }

            const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
            this.recognition = new SpeechRec();
            this.recognition.lang = 'id-ID';
            this.recognition.continuous = false;
            this.recognition.interimResults = false;

            this.isListening = true;
            this.speechError = null;

            this.recognition.onresult = async (event) => {
                const transcript = event.results[0][0].transcript;
                this.isListening = false;
                await this.parseWithServer(transcript);
            };

            this.recognition.onerror = (event) => {
                this.isListening = false;
                if (event.error === 'not-allowed') {
                    this.speechError = 'Izin mikrofon belum diberikan. Ketuk gembok di atas untuk mengizinkan.';
                } else {
                    this.speechError = 'Suara tidak terdengar jelas. Coba bicara lebih dekat.';
                }
            };

            this.recognition.start();
        },

        async parseWithServer(transcript) {
            try {
                const res = await fetch('/api/pos/voice-parse', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ transcript })
                });
                const json = await res.json();
                if (json.success && json.data) {
                    this.selectedCategory = json.data.kategori;
                    if (json.data.nominal) this.nominal = parseInt(json.data.nominal);
                    this.keterangan = json.data.keterangan;
                }
            } catch (e) {
                this.keterangan = transcript;
            }
        },

        async saveExpense() {
            try {
                const res = await fetch('/api/pos/expense', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        kategori: this.selectedCategory,
                        nominal: this.nominal,
                        keterangan: this.keterangan,
                        sumber: this.keterangan.includes('Beli') ? 'suara' : 'ikon'
                    })
                });
                const data = await res.json();
                if (data.success) {
                    alert('Pengeluaran berhasil dicatat!');
                    this.nominal = '';
                    this.keterangan = '';
                } else {
                    alert(data.message || 'Gagal menyimpan.');
                }
            } catch (e) {
                alert('Terjadi gangguan saat menyimpan pengeluaran.');
            }
        }
    }
}
</script>
@endsection
