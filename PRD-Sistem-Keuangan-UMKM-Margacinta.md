---
judul: PRD Sistem Keuangan Perhitungan Biaya Produksi dan Transaksi UMKM Desa Margacinta
versi: 1.0.0
status: disetujui
tanggal: 2026-11-16
penyusun: Senior Product Manager & Business Analyst
klien: Komunitas UMKM Desa Margacinta & Pengurus Desa Wisata Margacinta
dokumen_terkait:
  - docs/01-wawancara/transkrip-margacinta.md
  - docs/02-rich-picture/rich-picture-berjalan.png
  - docs/03-persona/persona-bu-ani-bu-sinta.png
  - docs/04-analisis/class-diagram.png
  - docs/05-analisis/erd-konseptual.png
---

# PRD Sistem Keuangan Perhitungan Biaya Produksi dan Transaksi UMKM Desa Margacinta

## 1. Ringkasan
Sistem Keuangan Perhitungan Biaya Produksi dan Transaksi UMKM Desa Margacinta adalah aplikasi berbasis web responsif (*mobile-friendly*) yang dirancang khusus untuk memfasilitasi pelaku usaha mikro di Desa Wisata Margacinta (produsen Jus Honje, Minyak VCO, Kerajinan Ecoprint, Kripik Singkong/Pisang, dan Rengginang Ketan). Sistem ini menyelesaikan masalah penetapan harga dan pencatatan keuangan melalui otomatisasi perhitungan Harga Pokok Produksi (HPP) berbasis *Bill of Materials* (BOM), simulasi margin keuntungan, *smart pricing guardrail*, serta pencatatan kasir visual (*image-based POS*) dan *voice-based expense logger* yang ramah bagi pengguna dengan literasi teknologi dan akuntansi terbatas. Dokumen ini mencakup **Rilis 1.0.0: Manajemen Master Data Biaya, Perhitungan HPP & Simulasi Margin, Smart Pricing Guardrail, Kasir Visual, Input Biaya Fleksibel, AI Smart Pricing Recommender, dan Pelaporan Keuangan Sederhana**.

## 2. Latar Belakang dan Pernyataan Masalah
Berdasarkan hasil wawancara mendalam, observasi lapangan, serta diagram *Rich Picture* kondisi berjalan di Desa Margacinta, ditemukan beberapa masalah kritis yang menghambat pertumbuhan ekonomi UMKM:

| ID | Pernyataan Masalah | Bukti & Kutipan Lapangan | Dampak Bisnis |
|---|---|---|---|
| **T-01** | Uang pribadi/dapur bercampur aduk dengan kas usaha tanpa pemisahan rekening/pos. | Hasil wawancara poin 1: *"Uang pribadi/dapur bercampur aduk dengan uang usaha..."* | Laba bersih riil tidak diketahui; modal usaha tergerus kebutuhan rumah tangga secara tidak sadar. |
| **T-02** | Perhitungan HPP tidak akurat, hanya menggunakan perkiraan (*feeling*), mengabaikan biaya overhead (gas, listrik, kemasan) dan tenaga kerja sendiri. | Hasil wawancara poin 2, 6, 17: *"Pake feeling aja deh... menyepelekan biaya stiker label, gas elpiji, dan tenaga kerja sendiri."* | Harga jual sering *underprice* (jual rugi) pada produk pangan (jus honje/kripik) dan *overprice* pada ecoprint sehingga tidak laku. |
| **T-03** | Panik dan ketidakmampuan beradaptasi saat harga bahan baku di pasar berfluktuasi mendadak. | Hasil wawancara poin 12: *"Pelaku UMKM biasanya panik, bingung cara menghitung ulang, dan menahan harga (menanggung rugi)..."* | Margin keuntungan tergerus hingga negatif saat harga bahan baku naik; UMKM takut menaikkan harga karena tidak punya data justifikasi. |
| **T-04** | Pencatatan transaksi manual harian di buku tulis sering bolong, memakan waktu lama (30–60 menit), rusak, atau hilang. | Hasil wawancara poin 7, 18, 19: *"Buku ketumpahan air, dimainkan anak, atau tidak sempat dicatat saat lapak ramai... habis 30–60 menit tiap malam."* | Data transaksi hilang permanen; pemilik kelelahan fisik setelah produksi; riwayat omzet tidak terdokumentasi. |
| **T-05** | Antarmuka aplikasi umum terlalu rumit (penuh teks panjang, istilah debit-kredit kaku), tidak cocok untuk pengguna berpendidikan dasar/menengah. | Persona Bu Ani & Bu Sinta: *"Tidak terbiasa aplikasi penuh teks panjang... lebih cepat menangkap tombol bergambar (ikon/foto) atau suara."* | Keengganan mengadopsi teknologi digital (*user resistance*); sistem ditinggalkan bila proses entri memakan waktu > 1 menit. |
| **T-06** | Tidak adanya laporan keuangan formal untuk syarat pengajuan bantuan modal ke BUMDes atau perbankan. | Hasil wawancara poin 23: *"Sebagai syarat jika ingin mengajukan dana bantuan/pinjaman modal ke BUMDes atau bank lokal."* | Akses pembiayaan dan ekspansi usaha terhambat karena ketiadaan laporan laba rugi dan arus kas yang valid. |

## 3. Tujuan dan Ukuran Keberhasilan
- **KB-01** Menghilangkan praktik penjualan rugi (*underpricing*) hingga **0 kasus** pada seluruh produk yang telah memiliki master data BOM terdaftar dalam 3 bulan operasional.
- **KB-02** Memangkas waktu perhitungan HPP produk baru atau HPP penyesuaian bahan baku dari rata-rata **45 menit (manual/kira-kira)** menjadi **< 1 menit** secara otomatis oleh sistem.
- **KB-03** Mempersingkat durasi pencatatan transaksi harian oleh kasir/pemilik dari **30–60 menit per malam** menjadi **< 5 menit per hari** melalui kasir visual dan input suara.
- **KB-04** Menghasilkan laporan laba rugi dan rekapitulasi kas harian/bulanan secara otomatis dengan akurasi selisih kas fisik terhadap sistem sebesar **Rp0** pada penutupan kas harian.
- **KB-05** Meningkatkan rasio adopsi aplikasi oleh pemilik UMKM dan staf hingga minimal **90% transaksi harian tercatat di sistem**, dibuktikan dengan evaluasi berkala mingguan oleh BUMDes.

## 4. Pengguna dan Peran

### 4.1 Tabel Peran dan Matriks Akses
| Peran | Tugas di Sistem | Kemampuan Teknis & Perangkat | Frekuensi Penggunaan | Hak Akses Utama |
|---|---|---|---|---|
| **Pemilik UMKM** (*Owner*) | Mengelola master data bahan, tenaga kerja, BOP, merumuskan BOM, simulasi HPP, menetapkan harga jual, menyetujui rekomendasi AI, memantau laba bersih. | Rendah–Sedang; Smartphone Android layar ≥ 5 inci; terbiasa WhatsApp. | Harian (pagi & malam) | Akses penuh (*Full CRUD*) seluruh modul keuangan, HPP, POS, dan laporan. |
| **Kasir / Staf Produksi** | Mencatat penjualan via kasir visual, menerima pembayaran tunai/QRIS, mencatat biaya operasional fleksibel via ikon/suara. | Rendah; Smartphone kasir atau tablet toko; butuh tombol visual besar. | Sangat Sering (tiap transaksi berjalan) | Akses terbatas: Kasir Visual (POS), Pencatatan Beban Harian, Riwayat Transaksi Toko. Dilarang melihat laba bersih pemilik. |
| **Admin Desa / BUMDes** | Memonitor perkembangan omzet gabungan UMKM binaan, mengunduh laporan agregat untuk pengajuan kredit/bantuan dinas. | Sedang–Tinggi; Laptop / PC kantor desa; terbiasa peramban web dan spreadsheet. | Mingguan / Bulanan | Akses *Read-Only* pada data ringkasan omzet, profil produk UMKM, dan ekspor laporan agregat. |

### 4.2 Profil Persona

```
+---------------------------------------------------------------------------------------------------+
| PERSONA 1: Bu Ani (40 Tahun) - Pemilik UMKM Olahan Makanan & Ecoprint Desa Margacinta             |
+---------------------------------------------------------------------------------------------------+
| Kutipan         : "Saya kadang lupa mencatat transaksi di kertas karena capek produksi. Kalau ada |
|                   aplikasi, saya mending tinggal ketuk gambar atau pakai suara di HP."            |
| Karakteristik   : Pekerja keras, memproduksi jus honje & kripik, mengurus dapur dan usaha sekaligus.|
| Pain Points     : Tidak paham istilah akuntansi (debit, kredit, amortisasi); sering tekor gas/minyak|
| Kebutuhan Utama : Form master data sederhana dengan bahasa pasar; kalkulator otomatis HPP; input   |
|                   pengeluaran belanja via tombol ikon atau rekaman suara singkat.                 |
+---------------------------------------------------------------------------------------------------+

+---------------------------------------------------------------------------------------------------+
| PERSONA 2: Bu Sinta (56 Tahun) - Kasir / Penjaga Galeri Wisata Desa Margacinta                    |
+---------------------------------------------------------------------------------------------------+
| Kutipan         : "Saya cuma mau pesanan oleh-oleh dicatat cepat, pembeli bayar tunai atau QRIS,  |
|                   langsung keluar nota tanpa bikin antrean panjang."                             |
| Karakteristik   : Penglihatan mulai menurun untuk teks kecil; terbiasa transaksi tunai & QRIS.     |
| Pain Points     : Bingung jika harus mengetik nama barang satu per satu di layar sentuh HP.       |
| Kebutuhan Utama : Kasir visual dengan foto produk berwarna, angka total besar, tombol 1-klik nota.|
+---------------------------------------------------------------------------------------------------+
```

## 5. Lingkup Produk

### 5.1 Termasuk (*In-Scope*)
1. **Manajemen Master Data Biaya & Produk**:
   - Master data Bahan Baku (satuan unit, harga beli terbaru, riwayat perubahan harga).
   - Master data Biaya Tenaga Kerja Langsung / BTKL (tarif upah per jam atau per unit jadi).
   - Master data Biaya Overhead Pabrik / BOP (komponen gas elpiji, air/listrik, kemasan/label, penyusutan alat sederhana).
   - Master data Produk Jadi dan formula *Bill of Materials* (BOM) per satuan resep/batch.
2. **Kalkulator HPP & Simulator Auto-Margin**:
   - Penjumlahan otomatis BBB + BTKL + BOP = Total HPP per batch dan HPP per unit.
   - Simulator penetapan harga jual dinamis berdasarkan target persentase *margin profit*.
3. **Smart Pricing Guardrail**:
   - Peringatan sistem seketika (*real-time warning*) jika harga jual yang dimasukkan pengguna berada di bawah HPP (*underprice* / jual rugi).
   - Peringatan jika margin produk melebihi batas wajar daya beli wisatawan (*overprice*).
4. **Kasir Visual (Image-based POS)**:
   - Antarmuka katalog produk berbasis kartu foto (gambar produk, nama ringkas, harga jual).
   - Keranjang belanja interaktif 1-klik sentuh, kalkulasi diskon, dan pemilihan metode bayar (Tunai & QRIS).
   - Cetak struk digital (format teks WhatsApp / unduh PDF ringkas).
5. **Pencatatan Biaya Fleksibel (Ikon & Voice Logger)**:
   - Pencatatan pengeluaran operasional insidental via tombol cepat berikon (misal: Gas, Minyak Goreng, Bensin Kurir, Plastik Kemasan).
   - Transkripsi suara (*Speech-to-Text*) untuk menangkap nominal dan keterangan pengeluaran dari rekaman audio pendek bahasa Indonesia informal.
6. **AI Smart Pricing Recommender (Fitur AI Tunggal)**:
   - Layanan asisten cerdas yang menganalisis kombinasi total biaya bahan baku terkini, estimasi jam kerja, overhead kemasan, serta target margin untuk memberikan saran rentang harga jual ideal (*Optimal*, *Promo/Minimum*, *Premium*).
7. **Pencatatan Akuntansi & Pelaporan Keuangan Sederhana**:
   - Pembuatan otomatis draf Jurnal Umum (*double-entry*) di balik layar saat transaksi jual/beli/beban tersimpan.
   - Laporan Laba Rugi Sederhana dan Laporan Arus Kas Harian/Bulanan.

### 5.2 Tidak Termasuk (*Out-of-Scope* / *Non-Goals*)
1. **AI Automatic Overhead and Labor Allocator TIDAK DIBUAT**: Sistem tidak menggunakan kecerdasan buatan (AI/ML) untuk memperkirakan atau membagi alokasi biaya overhead dan tenaga kerja secara probabilistik. Seluruh alokasi overhead dan tenaga kerja dilakukan secara manual atau deterministik berbasis rumus tetap (per unit, per jam kerja, atau persentase tarif) yang dikonfigurasikan langsung oleh pemilik UMKM pada master data.
2. **Integrasi Payment Gateway Otomatis / Settlement Bank Langsung**: Transaksi QRIS pada rilis 1.0.0 menggunakan penayangan kode QR statis toko (QRIS MPM); verifikasi penerimaan uang dilakukan manual oleh kasir/pemilik tanpa *webhook API callback* perbankan.
3. **Fitur Utang/Piutang Kompleks dan Multi-Gudang**: Rilis 1.0.0 ditujukan untuk perputaran kas cepat (*cash-and-carry*); modul piutang giro atau manajemen logistik multi-cabang tidak dicakup.
4. **Penggajian / Payroll Karyawan Terstruktur**: Sistem hanya mencatat komponen biaya tenaga kerja langsung yang masuk ke kalkulasi HPP produk, bukan sistem absensi dan slip gaji formal bulanan.

### 5.3 Asumsi Pengembangan
- Pengguna mengoperasikan aplikasi pada gawai pintar (*smartphone*) dengan koneksi internet minimal 3G / 512 Kbps di area Desa Margacinta, dengan toleransi *offline cache* untuk transaksi kasir kas.
- Perangkat kasir memiliki mikrofon yang berfungsi baik untuk mendukung input suara pada peramban web modern berbasis Chromium.
- UMKM bersangkutan berstatus non-PKP (Pengusaha Kena Pajak), sehingga transaksi tidak memungut PPN keluaran 11%.

## 6. Kebutuhan Pengguna (User Stories)
- **KP-01** Sebagai pemilik UMKM, saya ingin mendaftarkan rincian bahan baku, tarif tenaga kerja, dan biaya overhead ke sistem, agar seluruh komponen biaya produksi tercatat transparan dan tidak ada yang terlewat. *(asal: T-01, T-02)*
- **KP-02** Sebagai pemilik UMKM, saya ingin menyusun resep/BOM untuk tiap produk dan langsung melihat nilai HPP per unitnya, agar saya mengetahui dengan pasti modal bersih satu botol jus atau satu kain ecoprint. *(asal: T-02)*
- **KP-03** Sebagai pemilik UMKM, saya ingin mendapatkan rekomendasi harga jual optimal dari AI saat harga bahan baku melonjak, agar saya tetap mendapat laba tanpa takut kehilangan pembeli. *(asal: T-03)*
- **KP-04** Sebagai pemilik UMKM, saya ingin sistem memblokir atau memberi peringatan keras saat saya/staf memasukkan harga di bawah HPP, agar usaha saya tidak pernah menjual rugi. *(asal: T-02)*
- **KP-05** Sebagai kasir, saya ingin memilih produk pesanan pembeli hanya dengan mengetuk foto produk di layar sentuh, agar transaksi cepat selesai dan saya tidak perlu mengetik nama barang. *(asal: T-04, T-05)*
- **KP-06** Sebagai kasir/pemilik, saya ingin mencatat pengeluaran mendadak (seperti beli gas atau bensin) cukup dengan memilih ikon gambar atau berbicara lewat suara di HP, agar saya tidak malas mencatat di tengah kesibukan. *(asal: T-04, T-05)*
- **KP-07** Sebagai pemilik UMKM, saya ingin melihat ringkasan keuntungan bersih dan total kas harian setiap malam dalam satu layar, agar saya tahu sisa uang hasil usaha tanpa perlu menghitung berjam-jam. *(asal: T-01, T-04, T-06)*
- **KP-08** Sebagai admin desa, saya ingin melihat laporan agregat total omzet dan perkembangan seluruh UMKM Margacinta, agar BUMDes dapat mengevaluasi program pendampingan usaha desa. *(asal: T-06)*

## 7. Kebutuhan Fungsional (Functional Requirements)

### 7.1 Modul Master Data Biaya & Bill of Materials (BOM)
- **KF-001** [Must] Sistem harus menyediakan antarmuka formulir pengelolaan master data Bahan Baku yang mencakup kolom: `kode_bahan`, `nama_bahan`, `satuan` (gram, ml, lembar, buah), `harga_satuan`, dan `stok`. *(asal: T-02)*
- **KF-002** [Must] Sistem harus menyediakan master data Biaya Tenaga Kerja Langsung (BTKL) dengan opsi basis perhitungan tarif tetap: per jam kerja atau per satuan unit produk jadi. *(asal: T-02)*
- **KF-003** [Must] Sistem harus menyediakan master data Biaya Overhead Pabrik (BOP) dengan komponen biaya tetap (sewa/penyusutan alat) dan variabel (gas elpiji, air, plastik/stiker kemasan) yang dialokasikan berbasis rumus pembagian unit per batch produksi. *(asal: T-02; aturan: AB-01)*
- **KF-004** [Must] Sistem harus mengizinkan pemilik membuat formula *Bill of Materials* (BOM) untuk setiap produk jadi dengan mengombinasikan satu atau lebih bahan baku, alokasi jam kerja BTKL, dan komponen BOP per kuantitas hasil produksi (*batch size*). *(asal: T-02)*

  ```gherkin
  DIBERIKAN produk "Jus Honje 250ml" dengan ukuran batch 50 botol
    DAN kebutuhan bahan: Buah Honje Rp20.000, Gula Rp15.000, Air Rp5.000, Botol & Stiker Rp50.000
    DAN alokasi BTKL: 2 jam x Rp15.000 = Rp30.000
    DAN alokasi BOP: Gas Elpiji Rp10.000
  KETIKA pemilik menyimpan data BOM produk tersebut
  MAKA sistem menghitung total biaya produksi batch Rp130.000
    DAN menetapkan HPP per botol sebesar Rp2.600
  ```

### 7.2 Modul Kalkulator HPP, Auto-Margin & Smart Pricing Guardrail
- **KF-005** [Must] Sistem harus menghitung HPP per unit secara otomatis dengan rumus: `HPP = (Total Biaya Bahan Baku + Total BTKL + Total BOP) / Kuantitas Batch`. *(asal: T-02; aturan: AB-01)*
- **KF-006** [Must] Sistem harus menyediakan simulator *auto-margin* yang otomatis menghitung rekomendasi harga jual berdasarkan persentase target margin yang digeser/diinput oleh pengguna: `Harga Jual = HPP / (1 - (Target Margin % / 100))`. *(asal: T-02; aturan: AB-02)*
- **KF-007** [Must] Sistem harus menjalankan validasi *Smart Pricing Guardrail* seketika (*real-time*) saat harga jual produk disimpan atau diubah. Jika harga jual yang dimasukkan ≤ HPP, sistem wajib menampilkan modal dialog peringatan warna merah (*UNDERPRICE WARNING*) dan meminta konfirmasi eksplisit pemilik sebelum disimpan. *(asal: T-02; aturan: AB-03)*

  ```gherkin
  DIBERIKAN produk "Kripik Singkong Balado" memiliki HPP per bungkus Rp4.500
  KETIKA pemilik menginput harga jual Rp4.000
  MAKA sistem menampilkan dialog peringatan "PERINGATAN JUAL RUGI: Harga jual di bawah modal bersih Rp4.500 (Rugi Rp500 per unit)"
    DAN tombol 'Simpan Paksa' dinonaktifkan selama 3 detik untuk mencegah klik tidak sengaja
  ```

- **KF-008** [Should] Sistem harus menampilkan indikator visual *Overprice Guardrail* (warna kuning) jika harga jual menghasilkan margin di atas 60% untuk produk pangan atau di atas 100% untuk produk kerajinan non-spesial, untuk mencegah produk kalah bersaing. *(asal: T-02; aturan: AB-03)*

### 7.3 Modul Kasir Visual (Image-Based POS)
- **KF-009** [Must] Sistem harus menampilkan layar kasir berbasis galeri grid gambar/ikon produk berukuran minimal 120x120 piksel yang memuat foto produk, nama produk ringkas, dan label harga jual. *(asal: T-04, T-05)*
- **KF-010** [Must] Sistem harus menambahkan item ke keranjang penjualan seketika saat kartu gambar produk disentuh (*1-click action*), serta menyediakan tombol pengubah kuantitas (+ / -) berukuran ramah sentuhan (minimal 44x44 piksel). *(asal: T-05)*
- **KF-011** [Must] Sistem harus menyediakan pilihan cara bayar "Tunai" (dengan tombol pintas pecahan uang pas, Rp20.000, Rp50.000, Rp100.000) dan cara bayar "QRIS" (menampilkan gambar QRIS toko). *(asal: T-04)*
- **KF-012** [Must] Sistem harus menerbitkan nomor struk transaksi otomatis berurutan dengan format `TRX-TTTTMMDD-NNNN` dan mencatat transaksi ke dalam tabel penjualan secara permanen tanpa opsi hapus fisik (*soft-delete/immutable*). *(asal: T-04; aturan: AB-04)*
- **KF-013** [Should] Sistem harus menyediakan fitur pengiriman struk digital sederhana melalui tautan API WhatsApp Web/Mobile yang memuat rincian belanja, nama UMKM Margacinta, dan ucapan terima kasih. *(asal: T-04)*

### 7.4 Modul Pencatatan Biaya Fleksibel (Ikon & Voice Logger)
- **KF-014** [Must] Sistem harus menyediakan fitur pencatatan pengeluaran harian berbasis papan ikon (*Quick Icon Pad*) untuk kategori beban umum: "Bahan Dapur", "Gas Elpiji", "Bensin/Transport", "Kemasan/Plastik", dan "Lain-lain". *(asal: T-04, T-05)*
- **KF-015** [Must] Sistem harus menyediakan fitur pencatatan beban via input suara (*voice note entry*) menggunakan Web Speech API atau perekam suara audio ringkas, yang mengekstraksi nilai nominal angka dan kategori pengeluaran dari ujaran bahasa Indonesia. *(asal: T-04, T-05)*

  ```gherkin
  DIBERIKAN kasir/pemilik menekan tombol mikrofon pada menu Beban Fleksibel
  KETIKA pengguna mengucapkan "Beli gas melon tiga puluh ribu rupiah"
  MAKA sistem mentranskripsikan suara menjadi teks
    DAN mengisi otomatis kolom Kategori: "Gas Elpiji", Nominal: "30000", Keterangan: "Beli gas melon"
    DAN meminta satu ketukan tombol konfirmasi "Simpan Pengeluaran"
  ```

### 7.5 Modul AI Smart Pricing Recommender (Fitur AI Tunggal)
- **KF-016** [Must] Sistem harus menyediakan fitur *AI Smart Pricing Recommender* yang menerima parameter masukan: total biaya bahan baku terkini, durasi jam produksi, komponen kemasan, dan kategori target pembeli (Warga Lokal vs Wisatawan Luar Kota). *(asal: T-02, T-03)*
- **KF-017** [Must] Fitur AI harus mengembalikan keluaran berupa rekomendasi 3 tingkat harga: *Harga Promo/Batas Bawah*, *Harga Rekomendasi Ideal*, dan *Harga Premium Wisatawan*, disertai penjelasan rasional ringkas dalam 1–2 kalimat bahasa Indonesia non-teknis. *(asal: T-02, T-03)*
- **KF-018** [Must] Sistem harus menyediakan tombol aksi "Terapkan Harga Ini" pada kartu rekomendasi AI yang langsung memperbarui nilai `harga_jual` pada master data produk setelah disetujui pemilik. *(asal: T-03)*

### 7.6 Modul Pelaporan Keuangan & Akuntansi Otomatis
- **KF-019** [Must] Setiap transaksi penjualan dan pengeluaran beban yang tersimpan harus otomatis menghasilkan entri Jurnal Umum berpasangan (*double-entry balancing*) sesuai pemetaan bagan akun (COA). *(asal: T-01; aturan: AB-05)*
- **KF-020** [Must] Sistem harus menyajikan Laporan Laba Rugi Sederhana yang menampilkan: Total Pendapatan Penjualan, Total HPP Terjual, Laba Kotor, Total Beban Operasional Fleksibel, dan Laba Bersih untuk periode harian, mingguan, dan bulanan. *(asal: T-01, T-06)*
- **KF-021** [Should] Sistem harus menyediakan dasbor monitoring agregat untuk peran Admin Desa/BUMDes yang menampilkan grafik tren omzet bulanan tanpa memperlihatkan rincian resep rahasia produk UMKM. *(asal: T-06)*

> **Catatan Proporsi MoSCoW**: Dari 21 Kebutuhan Fungsional di atas, terdapat 18 butir berstatus *Must* (mencakup pondasi data dan alur kritis) dan 3 butir *Should*. Seluruh butir *Must* diuji secara ketat terhadap keterpakaian oleh persona desa.

## 8. Atribut Kualitas yang Terukur

| ID | Atribut Kualitas | Rumusan Terukur & Kondisi Pengujian |
|---|---|---|
| **AK-01** | Kinerja Tampilan POS | Katalog kasir visual dengan 50 item produk beserta gambar thumbnail (< 80 KB) harus selesai dimuat dan siap menerima ketukan pengguna dalam waktu **< 1,5 detik** pada koneksi 3G (1 Mbps). |
| **AK-02** | Keterpakaian Kasir (*Usability*) | Pengguna baru (Persona Bu Sinta) yang belum pernah dilatih harus dapat menyelesaikan proses 1 transaksi penjualan (pilih 2 barang, pilih bayar tunai uang pas, cetak struk) dalam waktu **< 20 detik** tanpa bantuan teknis. |
| **AK-03** | Keandalan Input Suara (*Voice Accuracy*) | Fitur *voice expense logger* harus mampu mengenali angka nominal dan memetakan ke salah satu dari 5 kategori beban dengan tingkat akurasi minimal **85%** pada pengujian 20 sampel ujaran audio berlatar kebisingan pasar/dapur ringan. |
| **AK-04** | Keandalan Data (*Offline Resilience*) | Transaksi penjualan kasir yang diinput saat jaringan internet tiba-tiba terputus wajib tersimpan di *IndexedDB/Local Storage* peramban dan otomatis disinkronisasi ke basis data server dalam waktu **< 5 detik** setelah koneksi pulih tanpa ada duplikasi nomor struk. |
| **AK-05** | Keamanan & Integritas Data | Hak akses kasir dibatasi secara ketat (*Role-Based Access Control*); kasir tidak memiliki hak akses teknis maupun antarmuka untuk melihat nominal Laba Bersih UMKM, saldo modal, maupun mengubah formula resep BOM. |
| **AK-06** | Audit Trail & Ketertelusuran | Setiap pembatalan transaksi kasir (*void transaction*) wajib merekam alasan pembatalan, identitas pengguna, dan waktu pembatalan; catatan pembatalan bersifat *read-only* dan tidak dapat dihapus dari basis data. |

## 9. Aturan Bisnis (Business Rules)
- **AB-01 Alokasi Overhead dan Tenaga Kerja Deterministik**: Alokasi biaya overhead pabrik (BOP) dan biaya tenaga kerja langsung (BTKL) dihitung secara deterministik berbasis rumus tetap per batch produksi yang disetujui pemilik:
  $$\text{Total HPP Batch} = \sum \text{Biaya Bahan Baku} + (\text{Jam Kerja} \times \text{Tarif Upah}) + \text{Alokasi BOP Tetap} + \text{Alokasi BOP Variabel}$$
  Sistem dilarang menggunakan estimasi *black-box* AI untuk membagi pos biaya ini.
- **AB-02 Batas Margin Keuntungan Wajar**:
  - Produk Pangan & Minuman (Jus Honje, Kripik, Rengginang): Margin keuntungan standar adalah 25% – 50% dari harga jual.
  - Produk Kerajinan Kriya (Ecoprint, VCO Botol Kaca): Margin keuntungan standar adalah 35% – 70% dari harga jual.
- **AB-03 Smart Pricing Guardrail Boundary**:
  - Kondisi Kritis (*Underprice Blocker*): Harga Jual < HPP per Unit. Wajib memunculkan modal dialog merah dan konfirmasi ganda.
  - Kondisi Peringatan (*Overprice Warning*): Margin Jual > Margin Maksimum Kategori. Menampilkan lencana kuning peringatan daya saing.
- **AB-04 Kekekalan Catatan Transaksi (*Immutability*)**: Transaksi penjualan yang telah berstatus *Lunas* tidak dapat disunting nominalnya atau dihapus. Jika terjadi kesalahan input oleh kasir, koreksi dilakukan melalui mekanisme transaksi *Retur/Void* dengan pencatatan nomor transaksi rujukan.
- **AB-05 Integritas Penjurnalan Akuntansi Otomatis**:
  - Penjualan Tunai: Debit Akun Kas (`1101`), Kredit Akun Pendapatan Penjualan (`4101`).
  - Pencatatan HPP Penjualan: Debit Akun Harga Pokok Penjualan (`5101`), Kredit Akun Persediaan Barang Jadi (`1104`).
  - Pengeluaran Beban Fleksibel: Debit Akun Beban Terkait (`6xxx`), Kredit Akun Kas (`1101`).

## 10. Batasan dan Antarmuka Eksternal

### 10.1 Batasan Sistem (System Constraints)
- **BT-01 Perangkat Klien**: Aplikasi dapat diakses optimal melalui peramban Google Chrome / Mozilla Firefox / Safari versi terbaru pada gawai seluler berbasis Android (versi 9.0+) dan iOS (versi 14+), dengan resolusi layar minimal 360x640 piksel.
- **BT-02 Lingkungan Hosting & Server**: Kompatibel dengan lingkungan *shared hosting* atau VPS ekonomis berbasis Linux (Ubuntu 22.04 LTS), Node.js (v18 LTS / v20 LTS) atau PHP 8.2+, basis data MySQL 8.0 / MariaDB 10.6, dengan alokasi RAM minimal 1 GB.
- **BT-03 Mode Operasi Offline Ringan**: Kasir visual wajib memanfaatkan *Service Worker* dan penyimpanan lokal *IndexedDB* untuk mencatat pesanan saat koneksi internet Desa Margacinta tidak stabil.

### 10.2 Antarmuka Eksternal (External Interfaces)
- **AE-01 Antarmuka Suara (Web Speech API / Audio Recording)**: Memanfaatkan Web Speech Recognition bawaan peramban atau kompresi audio ringkas (WebM/Opus) untuk fitur *voice note expense logger*.
- **AE-02 Antarmuka AI Model (LLM Provider API)**: Menggunakan koneksi HTTPS aman ke Gemini API / OpenAI API yang memproses prompt terstruktur JSON untuk kalkulasi rekomendasi harga jual cerdas (*Smart Pricing Recommender*).
- **AE-03 Antarmuka Cetak & Berbagi Struk**: Integrasi *direct URL scheme* ke WhatsApp Web (`https://wa.me/?text=...`) dan dukungan pustaka pencetakan termal Bluetooth via Web Bluetooth API (opsional untuk printer kasir mini 58mm).
- **AE-04 Ekspor Data**: Fasilitas ekspor laporan laba rugi dan daftar transaksi ke format dokumen CSV dan lembar sebar (Excel-compatible `.xlsx`) untuk pelaporan BUMDes.

## 11. Model Data Konseptual

Model data berikut diturunkan secara presisi dari **Class Diagram** dan **Entity Relationship Diagram (ERD)** yang telah disepakati:

```mermaid
erDiagram
    USERS ||--o{ PENJUALAN : "mencatat"
    PELANGGAN ||--o{ PENJUALAN : "melakukan"
    PENJUALAN ||--|{ DETAIL_PENJUALAN : "memiliki"
    PRODUK ||--o{ DETAIL_PENJUALAN : "dijual_pada"
    
    PRODUK ||--|| BOM : "memiliki"
    BOM ||--|{ DETAIL_BOM : "terdiri_dari"
    BAHAN_BAKU ||--o{ DETAIL_BOM : "dipakai_dalam"
    
    SUPPLIER ||--o{ PEMBELIAN : "memasok"
    PEMBELIAN ||--|{ DETAIL_PEMBELIAN : "memuat"
    BAHAN_BAKU ||--o{ DETAIL_PEMBELIAN : "dibeli_dalam"
    
    PRODUK ||--o{ BIAYA_PRODUKSI : "dihitung_pada"
    BIAYA_PRODUKSI ||--|{ BIAYA_TENAGA_KERJA_LANGSUNG : "menyerap"
    BIAYA_PRODUKSI ||--|{ BIAYA_OVERHEAD_PABRIK : "menyerap"
    
    COA ||--o{ JURNAL_UMUM : "digunakan_pada"
    PENJUALAN ||..o{ JURNAL_UMUM : "menghasilkan"
    PEMBELIAN ||..o{ JURNAL_UMUM : "menghasilkan"
```

### Tabel Rincian Entitas dan Atribut Kunci
| Nama Entitas | Atribut Kunci & Kolom Utama | Tipe Data & Batasan | Relasi |
|---|---|---|---|
| `users` | `id_user` (PK), `username`, `password_hash`, `nama_lengkap`, `role` | UUID / INT, `role` ENUM('pemilik', 'kasir', 'admin_desa') | 1 User : N Penjualan |
| `pelanggan` | `id_pelanggan` (PK), `nama`, `no_telepon`, `alamat` | INT / UUID, Nullable untuk pelanggan umum (*walk-in*) | 1 Pelanggan : N Penjualan |
| `supplier` | `id_supplier` (PK), `nama_supplier`, `no_telp`, `alamat` | INT / UUID, Penyedia bahan baku lokal | 1 Supplier : N Pembelian |
| `bahan_baku` | `id_bahan_baku` (PK), `nama_bahan_baku`, `satuan`, `harga_satuan`, `stok` | INT, VARCHAR(100), DECIMAL(12,2) | 1 Bahan Baku : N Detail BOM |
| `produk` | `id_produk` (PK), `nama_produk`, `harga_jual`, `stok`, `satuan`, `gambar_url`, `status_aktif` | INT, VARCHAR(100), DECIMAL(12,2), status_aktif BOOLEAN | 1 Produk : 1 BOM, 1 Produk : N Penjualan |
| `bom` | `id_bom` (PK), `id_produk` (FK), `nama_bom`, `kuantitas_hasil`, `satuan` | INT, FK -> produk(`id_produk`), DECIMAL(10,2) | 1 BOM : N Detail BOM |
| `detail_bom` | `id_detail_bom` (PK), `id_bom` (FK), `id_bahan_baku` (FK), `jumlah_kebutuhan`, `subtotal_biaya` | INT, FK -> bom, FK -> bahan_baku, DECIMAL(12,2) | N Detail BOM : 1 Bahan Baku |
| `biaya_produksi` | `id_biaya_produksi` (PK), `tanggal`, `id_produk` (FK), `jumlah_produksi`, `total_biaya_bbb`, `total_biaya_btkl`, `total_biaya_bop`, `hpp_per_unit` | INT, DATE, FK -> produk, DECIMAL(12,2) | 1 Biaya Produksi : N BTKL, 1 : N BOP |
| `biaya_tenaga_kerja_langsung` | `id_btkl` (PK), `id_biaya_produksi` (FK), `peran_pekerja`, `jam_kerja`, `tarif_per_jam`, `total_btkl` | INT, FK -> biaya_produksi, DECIMAL(12,2) | Komponen penambah HPP |
| `biaya_overhead_pabrik` | `id_bop` (PK), `id_biaya_produksi` (FK), `komponen_biaya`, `jenis_biaya`, `nominal` | INT, FK -> biaya_produksi, VARCHAR(100), DECIMAL(12,2) | Komponen penambah HPP |
| `pembelian` | `id_pembelian` (PK), `tanggal`, `id_supplier` (FK), `total_biaya`, `keterangan` | INT, DATE, FK -> supplier, DECIMAL(12,2) | 1 Pembelian : N Detail Pembelian |
| `detail_pembelian` | `id_detail_pembelian` (PK), `id_pembelian` (FK), `id_bahan_baku` (FK), `jumlah`, `harga_beli`, `subtotal` | INT, FK -> pembelian, FK -> bahan_baku | Relasi detail belanja bahan |
| `penjualan` | `id_penjualan` (PK), `nomor_transaksi`, `tanggal`, `total_transaksi`, `metode_bayar`, `id_pelanggan` (FK), `id_user` (FK) | INT, VARCHAR(30) UNIQUE, ENUM('TUNAI', 'QRIS') | 1 Penjualan : N Detail Penjualan |
| `detail_penjualan` | `id_detail_penjualan` (PK), `id_penjualan` (FK), `id_produk` (FK), `jumlah_produk`, `harga_satuan`, `subtotal` | INT, FK -> penjualan, FK -> produk, DECIMAL(12,2) | Rekapitulasi keranjang belanja |
| `coa` (Bagan Akun) | `kode_akun` (PK), `nama_akun`, `jenis_akun` | VARCHAR(10), VARCHAR(100), ENUM('Aset','Kewajiban','Modal','Pendapatan','Beban') | Master referensi jurnal |
| `jurnal_umum` | `id_jurnal` (PK), `tanggal`, `nomor_bukti`, `kode_akun` (FK), `keterangan`, `debit`, `kredit` | INT, DATE, VARCHAR(30), DECIMAL(12,2) | Pencatatan double-entry otomatis |

## 12. Matriks Ketertelusuran (Traceability Matrix)

| ID Kebutuhan | Asal Temuan | Tujuan Bisnis | Relasi Diagram / Tabel | Kasus Uji | Prioritas |
|---|---|---|---|---|---|
| **KF-001** | T-02 | KB-01, KB-02 | `bahan_baku`, `detail_pembelian` | TC-MD-01 | Must |
| **KF-002** | T-02 | KB-01, KB-02 | `biaya_tenaga_kerja_langsung` | TC-MD-02 | Must |
| **KF-003** | T-02 | KB-01, KB-02 | `biaya_overhead_pabrik` | TC-MD-03 | Must |
| **KF-004** | T-02 | KB-01, KB-02 | `bom`, `detail_bom`, `produk` | TC-BOM-01 | Must |
| **KF-005** | T-02 | KB-01, KB-02 | `biaya_produksi` (HPP calculation) | TC-HPP-01 | Must |
| **KF-006** | T-02, T-03 | KB-01 | Modul Simulator Margin | TC-SIM-01 | Must |
| **KF-007** | T-02 | KB-01 | Guardrail Validator (`produk.harga_jual`) | TC-GRD-01 | Must |
| **KF-008** | T-02 | KB-01 | Guardrail Overprice Indicator | TC-GRD-02 | Should |
| **KF-009** | T-04, T-05 | KB-03, KB-05 | Antarmuka Kasir Visual (`produk.gambar_url`) | TC-POS-01 | Must |
| **KF-010** | T-04, T-05 | KB-03, KB-05 | Keranjang Belanja POS | TC-POS-02 | Must |
| **KF-011** | T-04 | KB-03, KB-04 | `penjualan.metode_bayar` (Tunai & QRIS) | TC-POS-03 | Must |
| **KF-012** | T-04 | KB-04 | `penjualan`, `detail_penjualan` | TC-POS-04 | Must |
| **KF-013** | T-04 | KB-03 | Modul Generator Struk WhatsApp | TC-POS-05 | Should |
| **KF-014** | T-04, T-05 | KB-03, KB-05 | Quick Icon Pad (`biaya_overhead_pabrik`) | TC-EXP-01 | Must |
| **KF-015** | T-04, T-05 | KB-03, KB-05 | Voice Logger Service (Web Speech API) | TC-EXP-02 | Must |
| **KF-016** | T-02, T-03 | KB-01, KB-02 | Endpoint AI Smart Pricing Recommender | TC-AI-01 | Must |
| **KF-017** | T-02, T-03 | KB-01 | Kartu Output Rekomendasi 3 Tingkat | TC-AI-02 | Must |
| **KF-018** | T-03 | KB-01 | Aksi Pembaruan `produk.harga_jual` | TC-AI-03 | Must |
| **KF-019** | T-01, T-06 | KB-04 | `jurnal_umum`, `coa` | TC-ACC-01 | Must |
| **KF-020** | T-01, T-06 | KB-04 | Laporan Laba Rugi | TC-ACC-02 | Must |
| **KF-021** | T-06 | KB-05 | Dasbor BUMDes Desa Margacinta | TC-DSB-01 | Should |

## 13. Isu Terbuka (Open Issues)
- [ ] **IT-01** Standarisasi takaran gram/mililiter untuk bahan baku rempah dan daun ecoprint lokal yang diambil dari kebun sendiri (apakah dihargai Rp0 atau diberi nilai nominal substitusi pasar) — *Penanggung jawab: Tim Pendamping Desa & Ibu Ani, Tenggat: 30 November 2026*.
- [ ] **IT-02** Penentuan format QRIS toko: apakah satu kode QR rekening bersama BUMDes atau masing-masing pemilik UMKM mendaftarkan QRIS mandiri — *Penanggung jawab: Pengurus BUMDes Margacinta, Tenggat: 25 November 2026*.
- [ ] **IT-03** Mekanisme cetak fisik: apakah perlu subsidi pengadaan printer bluetooth mini untuk lapak fisik atau cukup mengandalkan struk digital WhatsApp — *Penanggung jawab: Dinas Koperasi Pangandaran & Pemilik, Tenggat: 10 Desember 2026*.

## 14. Glosarium
- **BOM (*Bill of Materials*)**: Daftar terperinci seluruh bahan baku, takaran, jam tenaga kerja, dan overhead yang diperlukan untuk memproduksi satu satuan unit/batch produk jadi.
- **BBB**: Biaya Bahan Baku langsung yang habis dipakai dalam proses produksi.
- **BTKL**: Biaya Tenaga Kerja Langsung yang dibayarkan kepada pekerja yang terlibat langsung dalam pembuatan barang.
- **BOP**: Biaya Overhead Pabrik, yaitu seluruh biaya produksi selain BBB dan BTKL (contoh: bahan bakar gas elpiji, air cucian, plastik kemasan, stiker label, penyusutan wajan/kompor).
- **HPP (*Harga Pokok Produksi*)**: Total akumulasi biaya produksi (BBB + BTKL + BOP) yang dikeluarkan untuk menghasilkan satu unit produk siap jual.
- **Guardrail**: Mekanisme pembatas atau pagar pengaman logika dalam perangkat lunak untuk mencegah pengguna mengambil keputusan yang merugikan (contoh: menjual di bawah HPP).
- **Image-based POS**: Aplikasi kasir (*Point of Sale*) yang mengutamakan navigasi visual berupa foto produk dan tombol grafis besar untuk mempercepat entri transaksi tanpa banyak mengetik.
- **Speech-to-Text**: Teknologi konversi sinyal audio percakapan menjadi teks digital yang kemudian diparsing menjadi data terstruktur (kategori dan nominal).

## 15. Catatan untuk Implementasi Berbantuan AI (LLM Coding Guidelines)
- **Aturan Batasan Fitur AI**: AI yang diimplementasikan dalam kode aplikasi **HANYA SATU**, yaitu *AI Smart Pricing Recommender*. **DILARANG KERAS** membuat fitur *AI automatic overhead and labor allocator* atau fungsi probabilistik untuk menebak biaya overhead. Alokasi BOP dan BTKL wajib mematuhi rumus matematika deterministik pada aturan bisnis `AB-01`.
- **Kepatuhan Penandaan ID**: Setiap berkas logika perhitungan, komponen UI, skema basis data, dan berkas pengujian unit wajib menyertakan komentar rujukan ID kebutuhan (contoh: `// Implementasi KF-005: Kalkulasi HPP per Unit`, `// Implementasi KF-007: Smart Pricing Guardrail Underprice Blocker`).
- **Penanganan Ambiguitas**: Apabila terdapat istilah bisnis atau kondisi percabangan yang tidak tercantum dalam dokumen ini, AI pengembang wajib **bertanya untuk klarifikasi**, bukan membuat asumsi fitur baru di luar lingkup Bab 5.1.
- **Penjagaan Integritas Transaksi**: Dilarang meng-generate tombol atau fungsi `DELETE FROM penjualan` atau `DELETE FROM jurnal_umum`. Seluruh koreksi wajib mengikuti pola penjurnalan pembalik dan *soft cancellation* sesuai aturan bisnis `AB-04` dan `AB-05`.

## 16. Riwayat Versi dan Persetujuan

| Versi | Tanggal | Ringkasan Perubahan | Penyusun | Peninjau & Persetujuan |
|---|---|---|---|---|
| **0.8.0** | 2026-11-10 | Draf inisial hasil wawancara UMKM Margacinta dan pemetaan Rich Picture | Tim Analis Sistem | Koordinator Kelompok |
| **0.9.0** | 2026-11-14 | Integrasi Class Diagram, ERD, Persona Bu Ani & Bu Sinta, serta pembatasan fitur AI | Senior PM / BA | Dosen Pembimbing Proyek |
| **1.0.0** | 2026-11-16 | Versi final disetujui: Penegasan satu fitur AI (Smart Pricing Recommender) dan penolakan AI Allocator (Out of Scope) | Senior PM / BA | Perwakilan Pengurus UMKM Margacinta |
