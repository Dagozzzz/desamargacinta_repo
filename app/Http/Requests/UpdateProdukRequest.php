<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('harga_jual') && is_string($this->harga_jual)) {
            $this->merge(['harga_jual' => str_replace(',', '.', $this->harga_jual)]);
        }
    }

    public function rules(): array
    {
        return [
            'nama_produk'   => 'required|string|min:3|max:20',
            'id_bom'        => 'nullable|integer',
            'harga_jual'    => 'nullable|numeric|min:1',
            'jumlah_produk' => 'required|integer|min:0',
            'satuan'        => 'required|string|in:Pcs,Unit,Botol,Bungkus,Kg,Box',
            'kategori'      => 'required|string|in:pangan,kriya',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_produk.required'   => 'Nama produk jadi wajib diisi.',
            'nama_produk.string'     => 'Nama produk jadi harus berupa teks.',
            'nama_produk.min'        => 'Nama produk jadi minimal 3 karakter.',
            'nama_produk.max'        => 'Nama produk jadi maksimal 20 karakter.',
            'id_bom.integer'         => 'Formula BOM yang dipilih tidak valid.',
            'harga_jual.numeric'     => 'Harga jual per unit harus berupa angka yang valid.',
            'harga_jual.min'         => 'Harga jual per unit minimal Rp 1 (tidak boleh 0 atau negatif).',
            'jumlah_produk.required' => 'Jumlah stok fisik produk wajib diisi.',
            'jumlah_produk.integer'  => 'Jumlah stok fisik produk harus berupa bilangan bulat.',
            'jumlah_produk.min'      => 'Jumlah stok fisik produk tidak boleh kurang dari 0.',
            'satuan.required'        => 'Satuan unit wajib dipilih, silakan pilih selain "-- Pilih Satuan --".',
            'satuan.in'              => 'Pilihan satuan unit tidak valid, silakan pilih satuan yang tersedia.',
            'kategori.required'      => 'Kategori produk wajib dipilih, silakan pilih selain "-- Pilih Kategori --".',
            'kategori.in'            => 'Pilihan kategori produk tidak valid, silakan pilih kategori yang tersedia.',
        ];
    }
}
