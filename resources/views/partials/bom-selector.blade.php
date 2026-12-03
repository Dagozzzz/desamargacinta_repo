@php
    $accent = $accent ?? 'purple';
    $targetType = $targetType ?? 'btkl';
    $selectedBomId = (string) ($selectedBomId ?? '');

    $ringClass = $accent === 'rose' ? 'focus:ring-rose-500 border-rose-200' : 'focus:ring-purple-500 border-purple-200';
    $badgeBg = $accent === 'rose' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-purple-50 text-purple-700 border-purple-200';
    $btnClass = $accent === 'rose'
        ? 'bg-rose-50 hover:bg-rose-100 text-rose-700 border-rose-200'
        : 'bg-purple-50 hover:bg-purple-100 text-purple-700 border-purple-200';

    $bomsPayload = $boms->map(function ($bom) {
        return [
            'id'           => $bom->id,
            'kode_bom'     => $bom->kode_bom,
            'nama_bom'     => $bom->nama_bom,
            'produk_nama'  => $bom->produk?->nama_produk,
            'kuantitas'    => (float) $bom->kuantitas,
            'satuan'       => $bom->satuan,
            'total_biaya'  => (float) $bom->total_biaya,
            'details'      => $bom->details->map(function ($d) {
                return [
                    'nama_bahan_baku'  => $d->nama_bahan_baku,
                    'jumlah_kebutuhan' => (float) $d->jumlah_kebutuhan,
                    'satuan'           => $d->satuan,
                    'harga_satuan'     => (float) $d->harga_satuan,
                    'subtotal_biaya'   => (float) $d->subtotal_biaya,
                ];
            })->values(),
        ];
    })->values();
@endphp

<div class="rounded-2xl border {{ $accent === 'rose' ? 'border-rose-200 bg-rose-50/30' : 'border-purple-200 bg-purple-50/30' }} p-4 sm:p-5 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div class="flex items-center space-x-2.5">
            <span class="px-2.5 py-1 rounded-lg text-xs font-bold border {{ $badgeBg }}">
                <i class="fa-solid fa-sitemap mr-1"></i> Sumber BOM
            </span>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Ambil Referensi dari Isi Bagian BOM</h3>
                <p class="text-xs text-slate-500">Pilih formula BOM agar biaya ini langsung terhubung dan tidak menjadi data acak pada perhitungan HPP.</p>
            </div>
        </div>
        <a href="{{ route('master.bill-of-material.create') }}" class="text-xs font-semibold text-brand-700 hover:text-brand-800 whitespace-nowrap">
            <i class="fa-solid fa-plus mr-1"></i> Buat BOM Baru
        </a>
    </div>

    @if($boms->isEmpty())
        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 flex items-center justify-between gap-3">
            <span><i class="fa-solid fa-circle-info mr-1.5"></i> Belum ada data Bill of Material (BOM). Silakan buat BOM terlebih dahulu agar data biaya akurat.</span>
            <a href="{{ route('master.bill-of-material.create') }}" class="px-3 py-1.5 rounded-lg bg-amber-600 text-white font-semibold whitespace-nowrap">Tambah BOM</a>
        </div>
    @endif

    <div>
        <label for="bill_of_material_id" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
            Pilih Formula Bill of Material (BOM) @if($boms->isNotEmpty())<span class="text-rose-500">*</span>@endif
        </label>
        <select name="bill_of_material_id"
                id="bill_of_material_id"
                {{ $boms->isNotEmpty() ? 'required' : '' }}
                onchange="renderSelectedBomPreview(this.value)"
                class="w-full px-4 py-2.5 rounded-xl border bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 {{ $ringClass }} transition">
            <option value="">-- Pilih Formula BOM ({{ $boms->count() }} tersedia) --</option>
            @foreach($boms as $bom)
                <option value="{{ $bom->id }}" {{ $selectedBomId === (string) $bom->id ? 'selected' : '' }}>
                    {{ $bom->kode_bom }} — {{ $bom->nama_bom }} (Output: {{ rtrim(rtrim(number_format($bom->kuantitas, 2, ',', '.'), '0'), ',') }} {{ $bom->satuan }} | {{ $bom->details->count() }} Bahan)
                </option>
            @endforeach
        </select>
    </div>

    <!-- Live Preview Isi Bagian BOM Terpilih -->
    <div id="bom_preview_box" class="hidden bg-white rounded-xl border border-slate-200 p-4 space-y-3 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 border-b border-slate-100">
            <div>
                <span id="bom_preview_kode" class="text-[11px] font-mono font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-700"></span>
                <span id="bom_preview_nama" class="text-sm font-bold text-slate-900 ml-1.5"></span>
                <span id="bom_preview_produk" class="text-xs text-slate-500 block mt-0.5"></span>
            </div>
            <div class="text-right">
                <span class="text-[10px] uppercase tracking-wider text-slate-400 block">Output Standar & Total BBB</span>
                <span id="bom_preview_output" class="text-xs font-bold text-slate-800"></span>
                <span class="mx-1 text-slate-300">|</span>
                <span id="bom_preview_total_bbb" class="text-xs font-bold font-mono text-emerald-700"></span>
            </div>
        </div>

        <div>
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1.5">
                Isi Komponen Bahan Baku di BOM ini:
            </p>
            <div class="overflow-x-auto rounded-lg border border-slate-100">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-semibold">
                        <tr>
                            <th class="py-1.5 px-3">Komponen Bahan</th>
                            <th class="py-1.5 px-3 text-center">Kebutuhan</th>
                            <th class="py-1.5 px-3 text-right">Subtotal BBB</th>
                        </tr>
                    </thead>
                    <tbody id="bom_preview_details" class="divide-y divide-slate-100 text-slate-700"></tbody>
                </table>
            </div>
        </div>

        <div class="pt-1">
            <span class="text-[11px] font-semibold text-slate-500 block mb-1.5">
                <i class="fa-solid fa-wand-magic-sparkles mr-1"></i> Isi otomatis nama biaya dari data BOM ini:
            </span>
            <div id="bom_quick_suggestions" class="flex flex-wrap gap-1.5"></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const bomCatalogData = @json($bomsPayload);
    const bomTargetType = @json($targetType);

    function escapeHtmlBom(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function applyBomSuggestion(text) {
        if (bomTargetType === 'btkl') {
            const input = document.getElementById('pekerja');
            if (input) input.value = text;
        } else {
            const input = document.getElementById('komponen_biaya');
            if (input) input.value = text;
        }
    }

    function renderSelectedBomPreview(bomId) {
        const box = document.getElementById('bom_preview_box');
        if (!box) return;

        const bom = bomCatalogData.find(b => String(b.id) === String(bomId));
        if (!bom) {
            box.classList.add('hidden');
            return;
        }

        box.classList.remove('hidden');
        document.getElementById('bom_preview_kode').textContent = bom.kode_bom;
        document.getElementById('bom_preview_nama').textContent = bom.nama_bom;
        document.getElementById('bom_preview_produk').textContent = bom.produk_nama
            ? ('Produk Jadi: ' + bom.produk_nama)
            : 'Formula Produksi';
        document.getElementById('bom_preview_output').textContent = `${bom.kuantitas} ${bom.satuan}`;
        document.getElementById('bom_preview_total_bbb').textContent = 'Rp ' + Number(bom.total_biaya || 0).toLocaleString('id-ID');

        const tbody = document.getElementById('bom_preview_details');
        if (!bom.details || bom.details.length === 0) {
            tbody.innerHTML = '<tr><td colspan="3" class="py-2 px-3 text-center text-slate-400 italic">Belum ada rincian bahan baku pada BOM ini.</td></tr>';
        } else {
            tbody.innerHTML = bom.details.map(d => `
                <tr>
                    <td class="py-1.5 px-3 font-medium text-slate-800">${escapeHtmlBom(d.nama_bahan_baku)}</td>
                    <td class="py-1.5 px-3 text-center font-mono">${d.jumlah_kebutuhan} ${escapeHtmlBom(d.satuan)}</td>
                    <td class="py-1.5 px-3 text-right font-mono text-emerald-700">Rp ${Number(d.subtotal_biaya || 0).toLocaleString('id-ID')}</td>
                </tr>
            `).join('');
        }

        const sugContainer = document.getElementById('bom_quick_suggestions');
        const suggestions = bomTargetType === 'btkl'
            ? [
                `Pengolah ${bom.nama_bom}`,
                `Operator Produksi ${bom.nama_bom}`,
                `Packing ${bom.nama_bom} (${bom.kuantitas} ${bom.satuan})`,
              ]
            : [
                `Listrik & Utilitas (${bom.nama_bom})`,
                `Gas / Energi Proses (${bom.nama_bom})`,
                `Kemasan & Label (${bom.kuantitas} ${bom.satuan} ${bom.nama_bom})`,
                `Pemeliharaan Alat (${bom.nama_bom})`,
              ];

        sugContainer.innerHTML = suggestions.map(s => `
            <button type="button"
                    data-suggestion="${escapeHtmlBom(s)}"
                    onclick="applyBomSuggestion(this.getAttribute('data-suggestion'))"
                    class="px-2.5 py-1 rounded-lg border text-[11px] font-semibold transition {{ $btnClass }}">
                + ${escapeHtmlBom(s)}
            </button>
        `).join('');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const selectEl = document.getElementById('bill_of_material_id');
        if (selectEl && selectEl.value) {
            renderSelectedBomPreview(selectEl.value);
        }
    });
</script>
@endpush
