<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\BillOfMaterial;

class BillOfMaterialModuleTest extends TestCase
{
    public function test_dashboard_page_loads_with_sidebar_navigation(): void
    {
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Manufaktur');
        $response->assertSee('Bill of Material (BOM)');
    }

    public function test_bom_index_page_loads(): void
    {
        $response = $this->get('/master/bill-of-material');
        $response->assertStatus(200);
        $response->assertSee('Master Data Bill of Material (BOM)');
    }

    public function test_bom_create_page_loads(): void
    {
        $response = $this->get('/master/bill-of-material/create');
        $response->assertStatus(200);
        $response->assertSee('Tambah Master Data Bill of Material (BOM)');
    }

    public function test_can_store_bom_with_dynamic_components(): void
    {
        $uniqueKode = 'BOM-TEST-' . uniqid();
        $payload = [
            'kode_bom'   => $uniqueKode,
            'nama_bom'   => 'Lemari Besi 2 Pintu Heavy Duty',
            'kuantitas'  => 1.00,
            'satuan'     => 'Unit',
            'status'     => 'aktif',
            'keterangan' => 'Uji coba penyimpanan BOM dengan multiple komponen.',
            'components' => [
                [
                    'nama_bahan_baku'  => 'Plat Besi SPCC 1.2mm',
                    'jumlah_kebutuhan' => 4.00,
                    'satuan'           => 'Lembar',
                    'harga_satuan'     => 175000.00,
                ],
                [
                    'nama_bahan_baku'  => 'Kunci Sentral & Handle Aluminium',
                    'jumlah_kebutuhan' => 1.00,
                    'satuan'           => 'Set',
                    'harga_satuan'     => 85000.00,
                ],
            ],
        ];

        $response = $this->post('/master/bill-of-material', $payload);
        $response->assertRedirect('/master/bill-of-material');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('bills_of_material', [
            'kode_bom' => $uniqueKode,
            'nama_bom' => 'Lemari Besi 2 Pintu Heavy Duty',
        ]);
    }

    public function test_bom_show_page_loads(): void
    {
        $bom = BillOfMaterial::first();
        $this->assertNotNull($bom);

        $response = $this->get("/master/bill-of-material/{$bom->id}");
        $response->assertStatus(200);
        $response->assertSee($bom->kode_bom);
    }

    public function test_bom_edit_page_loads(): void
    {
        $bom = BillOfMaterial::first();
        $this->assertNotNull($bom);

        $response = $this->get("/master/bill-of-material/{$bom->id}/edit");
        $response->assertStatus(200);
        $response->assertSee('Edit Master Data Bill of Material');
    }
}
