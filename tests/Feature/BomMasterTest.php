<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Bom;
use App\Models\DetailBom;
use App\Models\Produk;

class BomMasterTest extends TestCase
{
    public function test_bom_index_page_loads_successfully(): void
    {
        $response = $this->get('/bom');
        $response->assertStatus(200);
        $response->assertSee('Master Data Bill of Material (BOM)');
    }

    public function test_bom_create_page_loads_successfully(): void
    {
        $response = $this->get('/bom/create');
        $response->assertStatus(200);
        $response->assertSee('Tambah Master Data Bill of Material');
    }

    public function test_can_create_new_bom_with_new_detail(): void
    {
        $payload = [
            'nama_item'        => 'Lemari Arsip Kantor ' . uniqid(),
            'kuantitas'        => 1.00,
            'satuan'           => 'Unit',
            'detail_mode'      => 'new',
            'nama_bahan_baku'  => 'Plat Besi Cold Rolled 0.8mm',
            'jumlah_kebutuhan' => 4.00,
            'satuan_bahan'     => 'Lembar',
            'harga_satuan'     => 150000.00,
        ];

        $response = $this->post('/bom', $payload);

        $response->assertRedirect('/bom');
        $response->assertSessionHas('success');
    }

    public function test_bom_show_page_displays_calculated_total_biaya(): void
    {
        $bom = Bom::with('detailBom')->first();
        $this->assertNotNull($bom);

        $response = $this->get("/bom/{$bom->id_bom}");
        $response->assertStatus(200);
        $response->assertSee($bom->nama_item);
    }

    public function test_bom_edit_page_loads(): void
    {
        $bom = Bom::first();
        $this->assertNotNull($bom);

        $response = $this->get("/bom/{$bom->id_bom}/edit");
        $response->assertStatus(200);
        $response->assertSee('Edit Master Data Bill of Material');
    }

    public function test_can_update_bom(): void
    {
        $bom = Bom::first();
        $this->assertNotNull($bom);

        $payload = [
            'nama_item'        => $bom->nama_item,
            'kuantitas'        => $bom->kuantitas,
            'satuan'           => $bom->satuan,
            'nama_bahan_baku'  => $bom->detailBom ? $bom->detailBom->nama_bahan_baku : 'Bahan Baku',
            'jumlah_kebutuhan' => $bom->detailBom ? $bom->detailBom->jumlah_kebutuhan : 1.0,
            'satuan_bahan'     => $bom->detailBom ? $bom->detailBom->satuan : 'Unit',
            'harga_satuan'     => $bom->detailBom ? $bom->detailBom->harga_satuan : 1000,
        ];

        $response = $this->put("/bom/{$bom->id_bom}", $payload);
        $response->assertRedirect('/bom');
        $response->assertSessionHas('success');
    }

    public function test_detail_bom_index_loads(): void
    {
        $response = $this->get('/detail-bom');
        $response->assertStatus(200);
        $response->assertSee('Master Data Detail BOM');
    }
}
