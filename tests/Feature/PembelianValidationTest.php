<?php

namespace Tests\Feature;

use App\Models\DetailPembelian;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PembelianValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_purchase_form_exposes_the_requested_input_limits(): void
    {
        $response = $this->get(route('transaksi.pembelian.index'));

        $response->assertOk()
            ->assertSee('minlength="2"', false)
            ->assertSee('maxlength="20"', false)
            ->assertSee('step="0.01" min="1"', false)
            ->assertSee('step="0.01" min="0.01"', false)
            ->assertSee('Harga satuan (hitung otomatis)');
    }

    public function test_purchase_rejects_values_below_minimum_and_invalid_unit(): void
    {
        $response = $this->post(route('transaksi.pembelian.store'), [
            'tanggal' => '2026-12-09',
            'items' => [[
                'nama_bahan_baku' => 'A',
                'jumlah' => 0.99,
                'satuan' => 'box',
                'total_harga' => 0,
            ]],
        ]);

        $response->assertSessionHasErrors([
            'items.0.nama_bahan_baku',
            'items.0.jumlah',
            'items.0.satuan',
            'items.0.total_harga',
        ]);
        $this->assertDatabaseCount('pembelian', 0);
    }

    public function test_purchase_rejects_names_longer_than_twenty_characters(): void
    {
        $response = $this->post(route('transaksi.pembelian.store'), [
            'tanggal' => '2026-12-09',
            'items' => [[
                'nama_bahan_baku' => str_repeat('B', 21),
                'jumlah' => 1,
                'satuan' => 'kg',
                'total_harga' => 1,
            ]],
        ]);

        $response->assertSessionHasErrors('items.0.nama_bahan_baku');
        $this->assertDatabaseCount('pembelian', 0);
    }

    public function test_purchase_accepts_limits_and_calculates_unit_price_server_side(): void
    {
        $namaBahan = str_repeat('B', 20);

        $response = $this->post(route('transaksi.pembelian.store'), [
            'tanggal' => '2026-12-09',
            'items' => [[
                'nama_bahan_baku' => $namaBahan,
                'jumlah' => 2,
                'satuan' => 'kg',
                'total_harga' => 5.01,
                'harga_beli' => 99999,
            ]],
        ]);

        $response->assertRedirect(route('transaksi.pembelian.index'));
        $this->assertDatabaseHas('detail_pembelian', [
            'nama_bahan_baku' => $namaBahan,
            'jumlah' => '2.00',
            'harga_beli' => '2.51',
            'subtotal' => '5.01',
        ]);
        $this->assertSame(1, DetailPembelian::count());
    }

    public function test_purchase_accepts_a_two_character_material_name(): void
    {
        $response = $this->post(route('transaksi.pembelian.store'), [
            'tanggal' => '2026-12-09',
            'items' => [[
                'nama_bahan_baku' => 'BB',
                'jumlah' => 1,
                'satuan' => 'kg',
                'total_harga' => 1,
            ]],
        ]);

        $response->assertRedirect(route('transaksi.pembelian.index'));
        $this->assertDatabaseHas('detail_pembelian', ['nama_bahan_baku' => 'BB']);
    }

    public function test_purchase_accepts_large_quantities_without_an_application_maximum(): void
    {
        $response = $this->post(route('transaksi.pembelian.store'), [
            'tanggal' => '2026-12-09',
            'items' => [[
                'nama_bahan_baku' => 'Bahan skala besar',
                'jumlah' => 1000000000,
                'satuan' => 'kg',
                'total_harga' => 1000000000,
            ]],
        ]);

        $response->assertRedirect(route('transaksi.pembelian.index'));
        $this->assertDatabaseHas('detail_pembelian', [
            'nama_bahan_baku' => 'Bahan skala besar',
            'jumlah' => '1000000000.00',
            'harga_beli' => '1.00',
        ]);
    }

    public function test_purchase_rejects_a_calculated_unit_price_that_rounds_to_zero(): void
    {
        $response = $this->post(route('transaksi.pembelian.store'), [
            'tanggal' => '2026-12-09',
            'items' => [[
                'nama_bahan_baku' => 'Bahan baku',
                'jumlah' => 1000000000,
                'satuan' => 'kg',
                'total_harga' => 0.01,
            ]],
        ]);

        $response->assertSessionHasErrors('items.0.harga_satuan');
        $this->assertDatabaseCount('pembelian', 0);
    }

    public function test_validation_message_is_indonesian_and_attached_to_the_matching_field(): void
    {
        $response = $this->from(route('transaksi.pembelian.index'))
            ->followingRedirects()
            ->post(route('transaksi.pembelian.store'), [
                'tanggal' => '2026-12-09',
                'items' => [[
                    'nama_bahan_baku' => 'A',
                    'jumlah' => 1,
                    'satuan' => 'kg',
                    'total_harga' => 1,
                ]],
            ]);

        $response->assertOk()
            ->assertSee('Terjadi kesalahan masukan. Nama bahan baku tidak boleh kurang dari 2 karakter.')
            ->assertSee("x-text=\"errorFor(index, 'nama_bahan_baku')\"", false);
    }
}
