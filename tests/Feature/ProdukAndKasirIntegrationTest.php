<?php

namespace Tests\Feature;

use App\Models\Produk;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class ProdukAndKasirIntegrationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_produk_jadi_supports_harga_jual_and_edit_flow(): void
    {
        $namaAwal = 'Coconut Oil VCO ' . uniqid();
        $resCreate = $this->post(route('master.produk.store'), [
            'nama_produk'   => $namaAwal,
            'harga_jual'    => '25000',
            'jumlah_produk' => 15,
            'satuan'        => 'Botol',
            'kategori'      => 'kriya',
        ]);
        $resCreate->assertRedirect(route('master.produk.index'));

        $produk = Produk::where('nama_produk', $namaAwal)->firstOrFail();
        $this->assertEquals(25000.0, (float) $produk->harga_jual);
        $this->assertEquals(15.0, (float) $produk->stok);
        $this->assertEquals(15, (int) $produk->jumlah_produk);

        // Index menampilkan harga jual dan tombol edit
        $indexRes = $this->get(route('master.produk.index'));
        $indexRes->assertStatus(200);
        $indexRes->assertSee('Harga Jual / Unit');
        $indexRes->assertSee('Rp 25.000');
        $indexRes->assertSee(route('master.produk.edit', $produk->id_produk), false);

        // Halaman edit & update harga jual + stok
        $this->get(route('master.produk.edit', $produk->id_produk))
             ->assertStatus(200)
             ->assertSee('Harga Jual Per Unit (Rp)');

        $namaBaru = 'VCO Premium ' . uniqid();
        $this->put(route('master.produk.update', $produk->id_produk), [
            'nama_produk'   => $namaBaru,
            'harga_jual'    => '30000',
            'jumlah_produk' => 12,
            'satuan'        => 'Botol',
            'kategori'      => 'kriya',
        ])->assertRedirect(route('master.produk.index'));

        $produk->refresh();
        $this->assertEquals($namaBaru, $produk->nama_produk);
        $this->assertEquals(30000.0, (float) $produk->harga_jual);
        $this->assertEquals(12.0, (float) $produk->stok);
        $this->assertEquals(12, (int) $produk->jumlah_produk);
    }

    public function test_kasir_uses_produk_jadi_price_and_decrements_stock_automatically(): void
    {
        $nama = 'Keripik Honje ' . uniqid();
        $this->post(route('master.produk.store'), [
            'nama_produk'   => $nama,
            'harga_jual'    => '15000',
            'jumlah_produk' => 10,
            'satuan'        => 'Pcs',
            'kategori'      => 'pangan',
        ])->assertRedirect(route('master.produk.index'));

        $produk = Produk::where('nama_produk', $nama)->firstOrFail();

        // Halaman POS memuat nama, harga jual, dan stok dari Produk Jadi
        $posRes = $this->get(route('pos.index'));
        $posRes->assertStatus(200);
        $posRes->assertSee($nama);
        $posRes->assertSee('15000');

        // Checkout 3 unit (harga di server otomatis diambil dari Produk Jadi: 3 x 15.000 = 45.000)
        $checkoutRes = $this->postJson(route('pos.checkout'), [
            'client_uuid'   => (string) Str::uuid(),
            'metode_bayar'  => 'TUNAI',
            'uang_diterima' => 50000,
            'items'         => [
                [
                    'id_produk'     => $produk->id_produk,
                    'jumlah_produk' => 3,
                    'harga_satuan'  => 100, // sengaja dibedakan untuk uji bahwa server memakai harga master Produk Jadi
                ],
            ],
        ]);

        $checkoutRes->assertStatus(200)
                    ->assertJsonPath('success', true)
                    ->assertJsonPath('data.total_transaksi', 45000)
                    ->assertJsonPath('data.kembalian', 5000);

        $produk->refresh();
        $this->assertEquals(7.0, (float) $produk->stok);
        $this->assertEquals(7, (int) $produk->jumlah_produk);

        // Cek stok melebihi sisa (8 > 7) harus ditolak dan stok tetap 7
        $failRes = $this->postJson(route('pos.checkout'), [
            'client_uuid'   => (string) Str::uuid(),
            'metode_bayar'  => 'QRIS',
            'items'         => [
                [
                    'id_produk'     => $produk->id_produk,
                    'jumlah_produk' => 8,
                ],
            ],
        ]);
        $failRes->assertStatus(422);

        $produk->refresh();
        $this->assertEquals(7.0, (float) $produk->stok);
        $this->assertEquals(7, (int) $produk->jumlah_produk);
    }
}
