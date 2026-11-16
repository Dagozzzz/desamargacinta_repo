<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// Implementasi Bab 4.1 PRD, AK-05, G-04: API Resource Kasir Visual (Tanpa HPP, Laba, & Resep BOM)
class CashierProductResource extends JsonResource
{
    /**
     * Transformasi resource ke format aman untuk kasir (hanya foto, nama, harga jual, stok)
     */
    public function toArray(Request $request): array
    {
        return [
            'id_produk' => $this->id_produk,
            'nama_produk' => $this->nama_produk,
            'kategori' => $this->kategori,
            'harga_jual' => (float) $this->harga_jual,
            'stok' => (float) $this->stok,
            'satuan' => $this->satuan,
            'gambar_url' => $this->gambar_url ?: '/images/placeholder-product.png',
            'status_aktif' => (bool) $this->status_aktif,
            // HPP, BOM, dan detail biaya SENGAJA TIDAK DISERTAKAN demi kepatuhan AK-05 & G-04
        ];
    }
}
