@extends('layouts.app')

@section('title', 'Kalkulator HPP dan Harga Jual')
@section('page_title', 'HPP & Pricing - Biaya Produksi & HPP')

@section('content')
<div class="space-y-6">

    <!-- TOP HEADER SECTION: Judul Halaman & Tombol Aksi -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">HPP & Pricing</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Kalkulator HPP dan harga jual</h1>
        </div>
        <div class="flex items-center gap-2.5">
            <!-- <a href="#riwayat" class="px-4 py-2 bg-white hover:bg-slate-50 text-emerald-700 border border-emerald-300 text-xs sm:text-sm font-semibold rounded-xl shadow-sm transition flex items-center">
                <i class="fa-solid fa-clock-rotate-left mr-2"></i> Riwayat HPP
            </a> -->
            <!-- <form action="{{ route('transaksi.biaya-produksi.simpan-harga') }}" method="POST">
                @csrf
                <input type="hidden" name="bom_id" value="{{ $activeBom?->id }}">
                <input type="hidden" name="harga_saran" value="{{ $hargaSaran }}">
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold rounded-xl shadow-sm transition flex items-center">
                    <i class="fa-solid fa-check mr-2"></i> Simpan harga saran
                </button>
            </form> -->
        </div>
    </div>

    <!-- PRODUCT TAB SELECTOR (Pill Tabs Horizontal) -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
        @forelse($boms as $tab)
            @php
                $isActive = $activeBom && $activeBom->id == $tab->id;
                $tabName = $tab->nama_bom ?: ($tab->produk?->nama_produk ?: $tab->kode_bom);
            @endphp
            <a href="{{ route('transaksi.biaya-produksi.index', ['bom_id' => $tab->id]) }}" 
               class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold whitespace-nowrap transition-all shadow-sm {{ $isActive ? 'bg-slate-900 text-white' : 'bg-white hover:bg-slate-100 text-slate-700 border border-slate-200' }}">
                {{ $tab->kode_bom }} — {{ $tabName }}
            </a>
        @empty
            <div class="w-full p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-800 flex items-center justify-between gap-3">
                <span><i class="fa-solid fa-circle-info mr-1.5"></i> Belum ada Master Data BOM. Silakan buat BOM terlebih dahulu agar biaya produksi & HPP terhitung otomatis dari data asli.</span>
                <a href="{{ route('master.bill-of-material.create') }}" class="px-3.5 py-2 rounded-xl bg-amber-600 text-white font-semibold whitespace-nowrap">+ Buat BOM</a>
            </div>
        @endforelse
    </div>

    <!-- MAIN TWO COLUMN GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- ==================== KOLOM KIRI (7/12): RINCIAN BIAYA PER BATCH ==================== -->
        <div class="lg:col-span-7 space-y-4">
            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
                
                <!-- Card Header -->
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900">Rincian Biaya Produksi</h2>
                        @if($activeBom)
                            <p class="text-xs text-slate-400 mt-0.5">Sumber: {{ $activeBom->kode_bom }} — {{ $activeBom->nama_bom }}</p>
                        @endif
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                            1 batch = {{ rtrim(rtrim(number_format($batchKuantitas, 2, ',', '.'), '0'), ',') }} {{ $satuanOutput }}
                        </span>
                    </div>
                </div>

                <!-- 1. TABEL BAHAN BAKU (HEADER HIJAU LEMBUT) -->
                <div class="overflow-hidden rounded-xl border border-emerald-100">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-emerald-50 text-emerald-900 font-bold border-b border-emerald-100">
                                <th class="py-2.5 px-4 w-5/12">Bahan baku (BOM)</th>
                                <th class="py-2.5 px-4 w-4/12 text-center">Jumlah x harga</th>
                                <th class="py-2.5 px-4 w-3/12 text-right">Biaya</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse($bahanItems as $b)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-2.5 px-4 font-medium text-slate-800">{{ $b['nama_bahan'] }}</td>
                                    <td class="py-2.5 px-4 text-center text-slate-500 font-mono text-[11px]">{{ $b['formula'] }}</td>
                                    <td class="py-2.5 px-4 text-right font-semibold text-slate-900 font-mono">Rp {{ number_format($b['biaya'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-4 px-4 text-center text-slate-400 italic">
                                        Belum ada rincian bahan baku pada BOM ini.
                                    </td>
                                </tr>
                            @endforelse
                            <!-- Subtotal Bahan -->
                            <tr class="bg-slate-50/50 font-bold text-slate-900 border-t border-slate-200">
                                <td colspan="2" class="py-2.5 px-4">Subtotal bahan</td>
                                <td class="py-2.5 px-4 text-right font-extrabold text-slate-900 font-mono">Rp {{ number_format($subtotalBahan, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- 2. TABEL TENAGA KERJA (HEADER BIRU LEMBUT) -->
                <div class="overflow-hidden rounded-xl border border-blue-100">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-blue-50 text-blue-900 font-bold border-b border-blue-100">
                                <th class="py-2.5 px-4 w-5/12">
                                    <div class="flex items-center gap-1.5">
                                        <span>Tenaga kerja (BTKL)</span>
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-extrabold {{ !empty($btkl['has_master_data']) ? 'bg-blue-600 text-white' : 'bg-amber-500 text-white' }} tracking-wider">
                                            {{ !empty($btkl['has_master_data']) ? 'MASTER BOM' : 'BELUM DIISI' }}
                                        </span>
                                    </div>
                                </th>
                                <th class="py-2.5 px-4 w-4/12 text-center">Jam x tarif</th>
                                <th class="py-2.5 px-4 w-3/12 text-right">Biaya</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse($btkl['items'] ?? [] as $rowBtkl)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-2.5 px-4 font-medium text-slate-800">{{ $rowBtkl['pekerja'] }}</td>
                                    <td class="py-2.5 px-4 text-center text-slate-500 font-mono text-[11px]">{{ $rowBtkl['formula_teks'] }}</td>
                                    <td class="py-2.5 px-4 text-right font-semibold text-slate-900 font-mono">Rp {{ number_format($rowBtkl['total_btkl'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-3 px-4 bg-amber-50/60">
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-amber-800">
                                            <span><i class="fa-solid fa-triangle-exclamation mr-1"></i> Belum ada data BTKL yang diambil dari BOM ini.</span>
                                            @if($activeBom)
                                                <a href="{{ route('master.btkl.create', ['bom_id' => $activeBom->id, 'redirect_to' => 'biaya_produksi']) }}"
                                                   class="px-3 py-1 rounded-lg bg-purple-600 hover:bg-purple-700 text-white font-semibold whitespace-nowrap text-[11px]">
                                                    + Input BTKL dari BOM ini
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            <tr class="bg-slate-50/50 font-bold text-slate-900 border-t border-slate-200">
                                <td colspan="2" class="py-2.5 px-4">Subtotal tenaga kerja</td>
                                <td class="py-2.5 px-4 text-right font-extrabold text-slate-900 font-mono">Rp {{ number_format($btkl['total_btkl'], 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- 3. TABEL OVERHEAD PABRIK (HEADER KUNING/ORANYE LEMBUT) -->
                <div class="overflow-hidden rounded-xl border border-amber-100">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-amber-50 text-amber-900 font-bold border-b border-amber-100">
                                <th class="py-2.5 px-4 w-5/12">
                                    <div class="flex items-center gap-1.5">
                                        <span>Overhead pabrik (BOP)</span>
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-extrabold {{ !empty($bop['has_master_data']) ? 'bg-amber-600 text-white' : 'bg-rose-500 text-white' }} tracking-wider">
                                            {{ !empty($bop['has_master_data']) ? 'MASTER BOM' : 'BELUM DIISI' }}
                                        </span>
                                    </div>
                                </th>
                                <th class="py-2.5 px-4 w-4/12 text-center">Dasar alokasi</th>
                                <th class="py-2.5 px-4 w-3/12 text-right">Biaya</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse($bop['items'] as $itemBop)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-2.5 px-4 font-medium text-slate-800">{{ $itemBop['komponen_biaya'] }}</td>
                                    <td class="py-2.5 px-4 text-center text-slate-500 font-medium text-[11px]">{{ $itemBop['dasar_alokasi'] }}</td>
                                    <td class="py-2.5 px-4 text-right font-semibold text-slate-900 font-mono">Rp {{ number_format($itemBop['biaya'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-3 px-4 bg-amber-50/60">
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-amber-800">
                                            <span><i class="fa-solid fa-triangle-exclamation mr-1"></i> Belum ada data BOP yang diambil dari BOM ini.</span>
                                            @if($activeBom)
                                                <a href="{{ route('master.bop.create', ['bom_id' => $activeBom->id, 'redirect_to' => 'biaya_produksi']) }}"
                                                   class="px-3 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-semibold whitespace-nowrap text-[11px]">
                                                    + Input BOP dari BOM ini
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            <tr class="bg-slate-50/50 font-bold text-slate-900 border-t border-slate-200">
                                <td colspan="2" class="py-2.5 px-4">Subtotal overhead</td>
                                <td class="py-2.5 px-4 text-right font-extrabold text-slate-900 font-mono">Rp {{ number_format($bop['total_bop'], 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- PERSENTASE KOMPOSISI BIAYA -->
                <div class="space-y-2 pt-2">
                    <div class="flex items-center gap-4 text-[11px] font-semibold text-slate-600">
                        <span class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-sm bg-emerald-500"></span>
                            Bahan {{ $pctBahan }} %
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-sm bg-blue-500"></span>
                            Tenaga kerja {{ $pctTenagaKerja }} %
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-sm bg-amber-500"></span>
                            Overhead {{ $pctOverhead }} %
                        </span>
                    </div>
                    <!-- Segmented Progress Bar -->
                    <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden flex shadow-inner">
                        <div style="width: {{ $pctBahan }}%" class="bg-emerald-500 h-full"></div>
                        <div style="width: {{ $pctTenagaKerja }}%" class="bg-blue-500 h-full"></div>
                        <div style="width: {{ $pctOverhead }}%" class="bg-amber-500 h-full"></div>
                    </div>
                </div>

                <!-- BOX HITAM HASIL HPP PER UNIT -->
                <div class="bg-slate-900 text-white rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-md">
                    <div>
                        <p class="text-[11px] font-medium text-slate-400">HPP per {{ $satuanOutput }}</p>
                        <p class="text-3xl font-black tracking-tight text-white mt-0.5">Rp {{ number_format($hppPerUnit, 0, ',', '.') }}</p>
                    </div>
                    <div class="text-left sm:text-right">
                        <p class="text-xs text-slate-300 font-mono font-medium">Rp {{ number_format($totalBatch, 0, ',', '.') }} &divide; {{ rtrim(rtrim(number_format($batchKuantitas, 2, ',', '.'), '0'), ',') }} {{ $satuanOutput }}</p>
                        <span class="inline-flex items-center text-[10px] text-emerald-400 mt-1 font-semibold">
                            <i class="fa-solid fa-check-double mr-1"></i> {{ $alokasiAi['sumber'] }}
                        </span>
                    </div>
                </div>

                <!-- Info Sumber Perhitungan -->
                <div class="p-3 bg-purple-50/70 border border-purple-100 rounded-xl flex items-start gap-2.5 text-xs text-purple-900">
                    <i class="fa-solid fa-sitemap text-purple-600 mt-0.5 text-sm"></i>
                    <div>
                        <span class="font-bold">Validasi Data BOM & HPP:</span>
                        <p class="text-purple-700 mt-0.5">{{ $alokasiAi['analisis'] }}</p>
                    </div>
                </div>

            </div>

        </div>

        <!-- ==================== KOLOM KANAN (5/12): AUTO-MARGIN SIMULATOR ==================== -->
        <div class="lg:col-span-5 space-y-6">

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-6">
                
                <!-- Card Header -->
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900">Auto-margin simulator</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Target margin keuntungan atas harga jual</p>
                    </div>
                    <span id="labelMarginText" class="text-2xl font-black text-emerald-600">{{ number_format($targetMargin) }}%</span>
                </div>

                <!-- Green Range Slider -->
                <div class="space-y-3">
                    <input type="range" id="marginSlider" min="5" max="80" step="1" value="{{ $targetMargin }}"
                           class="w-full h-2.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-emerald-600 focus:outline-none">
                    
                    <!-- Quick Preset Margin Buttons (25%, 30%, 35%, 40%) -->
                    <div class="flex items-center justify-between gap-2 pt-1">
                        @foreach([25, 30, 35, 40] as $preset)
                            <button type="button" onclick="setPresetMargin({{ $preset }})"
                                    class="preset-btn px-4 py-1.5 rounded-full text-xs font-bold transition-all border {{ $targetMargin == $preset ? 'bg-slate-900 text-white border-slate-900 shadow-sm' : 'bg-white hover:bg-slate-50 text-slate-700 border-slate-200' }}"
                                    data-preset="{{ $preset }}">
                                {{ $preset }}%
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Summary Box Simulator -->
                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 space-y-3">
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-500 font-medium">HPP per {{ $satuanOutput }}</span>
                        <span class="font-extrabold text-slate-900 font-mono">Rp {{ number_format($hppPerUnit, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between items-center text-xs pt-1 border-t border-slate-200/60">
                        <span class="text-slate-500 font-medium">Harga saran (dibulatkan Rp 500)</span>
                        <span id="textHargaSaran" class="font-black text-emerald-600 font-mono text-sm">Rp {{ number_format($hargaSaran, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-500 font-medium">Laba per {{ $satuanOutput }}</span>
                        <span id="textLabaBungkus" class="font-bold text-slate-800 font-mono">Rp {{ number_format($labaPerBungkus, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-500 font-medium">Laba per batch</span>
                        <span id="textLabaBatch" class="font-bold text-slate-800 font-mono">Rp {{ number_format($labaPerBatch, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between items-center text-xs pt-1 border-t border-slate-200/60">
                        <span class="text-slate-500 font-medium">Status harga saran</span>
                        <span id="textStatusHarga" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">
                            Wajar
                        </span>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- ==================== BAGIAN BAWAH: SMART PRICING GUARDRAIL ==================== -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-base sm:text-lg font-bold text-slate-900">Smart pricing guardrail</h3>
                <p class="text-xs text-slate-400">Peta pengaman batas jual rugi (Underprice), zona wajar pasar, dan kemahalan (Overprice)</p>
            </div>
            <div>
                @if($hargaSekarang > 0)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $hargaSekarang <= $hppPerUnit ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200' }} border">
                        <i class="fa-solid {{ $hargaSekarang <= $hppPerUnit ? 'fa-triangle-exclamation text-rose-500' : 'fa-check text-emerald-500' }} mr-1.5"></i>
                        Harga sekarang Rp {{ number_format($hargaSekarang, 0, ',', '.') }} - margin {{ $marginSekarang }} %
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                        Harga jual produk belum ditetapkan
                    </span>
                @endif
            </div>
        </div>

        <!-- Guardrail Visual Diagram Scale (Persis Foto) -->
        <div class="pt-8 pb-4 px-2 sm:px-6">
            
            <div class="relative w-full">
                
                <!-- Pin HPP Point Marker -->
                <div class="absolute -top-7 left-[25%] -translate-x-1/2 flex flex-col items-center">
                    <span class="text-[10px] font-bold text-slate-700 uppercase">HPP Rp {{ number_format($hppPerUnit, 0, ',', '.') }}</span>
                    <div class="w-0.5 h-3 bg-slate-900 mt-0.5"></div>
                </div>

                <!-- Pin Harga Sekarang (Garis Vertikal Biru) -->
                <div class="absolute -top-7 left-[52%] -translate-x-1/2 flex flex-col items-center z-10">
                    <span class="text-[10px] font-bold text-blue-700 whitespace-nowrap">Sekarang Rp {{ number_format($hargaSekarang, 0, ',', '.') }}</span>
                    <div class="w-0.5 h-16 bg-blue-500 mt-0.5"></div>
                </div>

                <!-- Pin Harga Saran (Garis Bawah Hijau) -->
                <div class="absolute -bottom-8 left-[58%] -translate-x-1/2 flex flex-col items-center z-10">
                    <div class="w-0.5 h-3 bg-emerald-600 mb-0.5"></div>
                    <span id="guardrailSaranText" class="text-[10px] font-bold text-emerald-700 whitespace-nowrap">Saran Rp {{ number_format($hargaSaran, 0, ',', '.') }}</span>
                </div>

                <!-- 3 Zona Berwarna Sesuai Foto -->
                <div class="w-full h-8 rounded-xl flex overflow-hidden shadow-inner text-[11px] font-bold">
                    <!-- 1. Underprice Zone (Kuning/Oranye Lembut) -->
                    <div class="w-1/4 bg-amber-100/90 text-amber-800 flex items-center justify-center border-r border-slate-900 border-dashed">
                        Underprice
                    </div>
                    <!-- 2. Wajar Zone (Hijau Lembut) -->
                    <div class="w-1/2 bg-emerald-100/70 text-emerald-900 flex items-center justify-center">
                        Wajar
                    </div>
                    <!-- 3. Overprice Zone (Merah Muda Lembut) -->
                    <div class="w-1/4 bg-rose-100/90 text-rose-800 flex items-center justify-center border-l border-slate-200">
                        Overprice
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

<!-- SCRIPT INTERAKTIF AUTO-MARGIN & PERHITUNGAN LANGSUNG -->
<script>
    const hppValue = {{ (float) $hppPerUnit }};
    const batchQty = {{ (float) $batchKuantitas }};

    const slider = document.getElementById('marginSlider');
    const labelMargin = document.getElementById('labelMarginText');
    const textHargaSaran = document.getElementById('textHargaSaran');
    const textLabaBungkus = document.getElementById('textLabaBungkus');
    const textLabaBatch = document.getElementById('textLabaBatch');
    const textStatus = document.getElementById('textStatusHarga');
    const guardrailSaran = document.getElementById('guardrailSaranText');

    function updateSimulator(marginPercent) {
        labelMargin.innerText = marginPercent + '%';

        // Formula: Harga = HPP / (1 - (margin / 100))
        const factor = (100 - marginPercent) / 100;
        const rawPrice = factor > 0 ? (hppValue / factor) : hppValue;

        // Dibulatkan ke kelipatan Rp 500 persis foto
        const roundedPrice = Math.ceil(rawPrice / 500) * 500;
        const labaBungkus = roundedPrice - hppValue;
        const labaBatch = labaBungkus * batchQty;

        textHargaSaran.innerText = 'Rp ' + roundedPrice.toLocaleString('id-ID');
        textLabaBungkus.innerText = 'Rp ' + labaBungkus.toLocaleString('id-ID');
        textLabaBatch.innerText = 'Rp ' + labaBatch.toLocaleString('id-ID');
        if (guardrailSaran) {
            guardrailSaran.innerText = 'Saran Rp ' + roundedPrice.toLocaleString('id-ID');
        }

        // Status kewajaran
        if (marginPercent < 25) {
            textStatus.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800';
            textStatus.innerText = 'Tipis';
        } else if (marginPercent > 50) {
            textStatus.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800';
            textStatus.innerText = 'Tinggi';
        } else {
            textStatus.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800';
            textStatus.innerText = 'Wajar';
        }
    }

    slider.addEventListener('input', function() {
        updateSimulator(parseInt(this.value));
        // Reset preset highlight
        document.querySelectorAll('.preset-btn').forEach(btn => {
            if (btn.getAttribute('data-preset') == this.value) {
                btn.className = 'preset-btn px-4 py-1.5 rounded-full text-xs font-bold transition-all border bg-slate-900 text-white border-slate-900 shadow-sm';
            } else {
                btn.className = 'preset-btn px-4 py-1.5 rounded-full text-xs font-bold transition-all border bg-white hover:bg-slate-50 text-slate-700 border-slate-200';
            }
        });
    });

    function setPresetMargin(val) {
        slider.value = val;
        updateSimulator(val);
        document.querySelectorAll('.preset-btn').forEach(btn => {
            if (btn.getAttribute('data-preset') == val) {
                btn.className = 'preset-btn px-4 py-1.5 rounded-full text-xs font-bold transition-all border bg-slate-900 text-white border-slate-900 shadow-sm';
            } else {
                btn.className = 'preset-btn px-4 py-1.5 rounded-full text-xs font-bold transition-all border bg-white hover:bg-slate-50 text-slate-700 border-slate-200';
            }
        });
    }
</script>
@endsection
