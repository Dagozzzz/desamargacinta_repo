<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Implementasi KF-010, KF-011, AK-04 & ERR-POS-01, ERR-POS-02: Validasi Penjualan POS Kasir
class StoreSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_uuid' => ['nullable', 'string', 'uuid'],
            'metode_bayar' => ['required', 'in:TUNAI,QRIS'],
            'uang_diterima' => ['nullable', 'numeric', 'min:0'],
            'id_pelanggan' => ['nullable', 'integer', 'exists:pelanggan,id_pelanggan'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_produk' => ['required', 'integer', 'exists:produk,id_produk'],
            'items.*.jumlah_produk' => ['required', 'numeric', 'min:0.01'],
            'items.*.harga_satuan' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Pilih barang dulu dengan mengetuk foto produk.',
            'items.min' => 'Pilih barang dulu dengan mengetuk foto produk.',
            'items.*.id_produk.exists' => 'Produk pilihan tidak ditemukan di katalog toko.',
            'items.*.jumlah_produk.min' => 'Jumlah barang minimal 1.',
            'metode_bayar.required' => 'Pilih cara pembayaran: Tunai atau QRIS.',
        ];
    }
}
