<?php

namespace Tests\Feature;

use App\Models\BillOfMaterial;
use App\Models\BiayaOverheadPabrik;
use App\Models\BiayaTenagaKerja;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BtklBopFromBomTest extends TestCase
{
    use DatabaseTransactions;

    public function test_btkl_and_bop_create_pages_render_bom_selector(): void
    {
        $bom = BillOfMaterial::create([
            'kode_bom'  => 'BOM-TEST-' . uniqid(),
            'nama_bom'  => 'Minyak Kelapa Murni',
            'kuantitas' => 10,
            'satuan'    => 'Botol',
            'status'    => 'aktif',
        ]);

        $bom->details()->create([
            'nama_bahan_baku'  => 'Kelapa Segar',
            'jumlah_kebutuhan' => 5,
            'satuan'           => 'Kg',
            'harga_satuan'     => 10000,
            'subtotal_biaya'   => 50000,
        ]);

        $btklRes = $this->get(route('master.btkl.create', ['bom_id' => $bom->id]));
        $btklRes->assertStatus(200);
        $btklRes->assertSee('Ambil Referensi dari Isi Bagian BOM');
        $btklRes->assertSee('step="any"', false);
        $btklRes->assertSee($bom->kode_bom);
        $btklRes->assertSee('Kelapa Segar');

        $bopRes = $this->get(route('master.bop.create', ['bom_id' => $bom->id]));
        $bopRes->assertStatus(200);
        $bopRes->assertSee('Ambil Referensi dari Isi Bagian BOM');
        $bopRes->assertSee($bom->kode_bom);
        $bopRes->assertSee('Kelapa Segar');
    }

    public function test_storing_btkl_and_bop_with_bom_feeds_biaya_produksi_without_random_data(): void
    {
        $bom = BillOfMaterial::create([
            'kode_bom'  => 'BOM-ACC-' . uniqid(),
            'nama_bom'  => 'Keripik Pisang',
            'kuantitas' => 10,
            'satuan'    => 'Pcs',
            'status'    => 'aktif',
        ]);

        // BBB = 50.000
        $bom->details()->create([
            'nama_bahan_baku'  => 'Pisang Kepok',
            'jumlah_kebutuhan' => 5,
            'satuan'           => 'Kg',
            'harga_satuan'     => 10000,
            'subtotal_biaya'   => 50000,
        ]);

        // 1. Sebelum BTKL dan BOP diisi, Biaya Produksi harus menampilkan Rp 0 (bukan data acak)
        $emptyHppRes = $this->get(route('transaksi.biaya-produksi.index', ['bom_id' => $bom->id]));
        $emptyHppRes->assertStatus(200);
        $emptyHppRes->assertSee('Belum ada data BTKL yang diambil dari BOM ini.');
        $emptyHppRes->assertSee('Belum ada data BOP yang diambil dari BOM ini.');
        $emptyHppRes->assertSee('Rp 5.000'); // 50.000 / 10 Pcs = Rp 5.000

        // 2. Simpan BTKL terhubung ke BOM: 2 jam x 15.000 = 30.000
        $postBtkl = $this->post(route('master.btkl.store'), [
            'bill_of_material_id' => $bom->id,
            'pekerja'             => 'Penggoreng Keripik Pisang',
            'jam_kerja'           => 2,
            'tarif_per_jam'       => 15000,
        ]);
        $postBtkl->assertRedirect(route('master.btkl.index'));

        $this->assertDatabaseHas('biaya_tenaga_kerja_langsung', [
            'bill_of_material_id' => $bom->id,
            'pekerja'             => 'Penggoreng Keripik Pisang',
            'total_btkl'          => 30000.00,
        ]);

        // 3. Simpan BOP terhubung ke BOM: 20.000
        $postBop = $this->post(route('master.bop.store'), [
            'bill_of_material_id' => $bom->id,
            'komponen_biaya'      => 'Minyak & Gas Produksi Keripik',
            'jenis_biaya'         => 'variabel',
            'total_biaya'         => 20000,
        ]);
        $postBop->assertRedirect(route('master.bop.index'));

        $this->assertDatabaseHas('biaya_overhead_pabrik', [
            'bill_of_material_id' => $bom->id,
            'komponen_biaya'      => 'Minyak & Gas Produksi Keripik',
            'total_biaya'         => 20000.00,
        ]);

        // 4. Cek halaman Biaya Produksi & HPP: BBB (50.000) + BTKL (30.000) + BOP (20.000) = 100.000 / 10 Pcs = Rp 10.000
        $hppRes = $this->get(route('transaksi.biaya-produksi.index', ['bom_id' => $bom->id]));
        $hppRes->assertStatus(200);
        $hppRes->assertSee('Penggoreng Keripik Pisang');
        $hppRes->assertSee('Minyak &amp; Gas Produksi Keripik', false);
        $hppRes->assertSee('Rp 10.000');
        $hppRes->assertSee('Rp 100.000');

        // 5. Cek halaman Index, Show, Edit, Update pada BTKL, BOP, dan BOM Show
        $btklRow = BiayaTenagaKerja::where('bill_of_material_id', $bom->id)->firstOrFail();
        $bopRow = BiayaOverheadPabrik::where('bill_of_material_id', $bom->id)->firstOrFail();

        $this->get(route('master.btkl.index', ['bom_id' => $bom->id]))->assertStatus(200)->assertSee($bom->kode_bom);
        $this->get(route('master.btkl.show', $btklRow->id_btkl))->assertStatus(200)->assertSee($bom->kode_bom);
        $this->get(route('master.btkl.edit', $btklRow->id_btkl))->assertStatus(200)->assertSee('Ambil Referensi dari Isi Bagian BOM');
        $this->put(route('master.btkl.update', $btklRow->id_btkl), [
            'bill_of_material_id' => $bom->id,
            'pekerja'             => 'Penggoreng Senior',
            'jam_kerja'           => '1,5',
            'tarif_per_jam'       => 15000,
        ])->assertRedirect(route('master.btkl.index'));
        $this->assertDatabaseHas('biaya_tenaga_kerja_langsung', [
            'id_btkl'    => $btklRow->id_btkl,
            'pekerja'    => 'Penggoreng Senior',
            'jam_kerja'  => 1.50,
            'total_btkl' => 22500.00,
        ]);

        $this->get(route('master.bop.index', ['bom_id' => $bom->id]))->assertStatus(200)->assertSee($bom->kode_bom);
        $this->get(route('master.bop.show', $bopRow->id_bop))->assertStatus(200)->assertSee($bom->kode_bom);
        $this->get(route('master.bop.edit', $bopRow->id_bop))->assertStatus(200)->assertSee('Ambil Referensi dari Isi Bagian BOM');
        $this->put(route('master.bop.update', $bopRow->id_bop), [
            'bill_of_material_id' => $bom->id,
            'komponen_biaya'      => 'Gas & Listrik Keripik',
            'jenis_biaya'         => 'tetap',
            'total_biaya'         => 25000,
        ])->assertRedirect(route('master.bop.index'));
        $this->assertDatabaseHas('biaya_overhead_pabrik', [
            'id_bop'      => $bopRow->id_bop,
            'jenis_biaya' => 'tetap',
            'total_biaya' => 25000.00,
        ]);

        $this->get(route('master.bill-of-material.show', $bom->id))
             ->assertStatus(200)
             ->assertSee('Penggoreng Senior')
             ->assertSee('Gas &amp; Listrik Keripik', false);
    }
}
