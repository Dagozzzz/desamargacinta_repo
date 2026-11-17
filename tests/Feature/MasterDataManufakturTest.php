<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\BahanBaku;
use App\Models\Produk;
use App\Models\BiayaTenagaKerja;
use App\Models\BiayaOverheadPabrik;

class MasterDataManufakturTest extends TestCase
{
    public function test_sidebar_has_all_five_master_data_menus(): void
    {
        $response = $this->get('/dashboard');
        $response->assertStatus(200);

        // Pastikan kelima menu berurutan ada di sidebar
        $response->assertSee('1. Bill of Material (BOM)');
        $response->assertSee('2. Bahan Baku (BBB)');
        $response->assertSee('3. Produk Jadi');
        $response->assertSee('4. Tenaga Kerja (BTKL)');
        $response->assertSee('5. Overhead Pabrik (BOP)');
    }

    public function test_bahan_baku_crud(): void
    {
        $response = $this->get('/master/bahan-baku');
        $response->assertStatus(200);

        $payload = [
            'nama_bahan_baku' => 'Bahan Baku Test ' . uniqid(),
            'satuan'          => 'Kg',
            'harga_beli'      => 45000.00,
        ];

        $postRes = $this->post('/master/bahan-baku', $payload);
        $postRes->assertRedirect('/master/bahan-baku');
        $this->assertDatabaseHas('bahan_baku', ['nama_bahan_baku' => $payload['nama_bahan_baku']]);
    }

    public function test_produk_crud(): void
    {
        $response = $this->get('/master/produk');
        $response->assertStatus(200);

        $payload = [
            'nama_produk'   => 'Produk Jadi Test ' . uniqid(),
            'jumlah_produk' => 20,
        ];

        $postRes = $this->post('/master/produk', $payload);
        $postRes->assertRedirect('/master/produk');
        $this->assertDatabaseHas('produk', ['nama_produk' => $payload['nama_produk']]);
    }

    public function test_btkl_crud(): void
    {
        $response = $this->get('/master/btkl');
        $response->assertStatus(200);

        $payload = [
            'pekerja'       => 'Tukang Bubut ' . uniqid(),
            'tarif_per_jam' => 38000.00,
        ];

        $postRes = $this->post('/master/btkl', $payload);
        $postRes->assertRedirect('/master/btkl');
        $this->assertDatabaseHas('biaya_tenaga_kerja_langsung', ['pekerja' => $payload['pekerja']]);
    }

    public function test_bop_crud(): void
    {
        $response = $this->get('/master/bop');
        $response->assertStatus(200);

        $payload = [
            'komponen_biaya' => 'Biaya Air Pabrik ' . uniqid(),
            'total_biaya'    => 350000.00,
        ];

        $postRes = $this->post('/master/bop', $payload);
        $postRes->assertRedirect('/master/bop');
        $this->assertDatabaseHas('biaya_overhead_pabrik', ['komponen_biaya' => $payload['komponen_biaya']]);
    }
}
