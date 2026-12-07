<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProdukRequest extends FormRequest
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
            'harga_jual'    => 'nullable|numeric|min:0',
            'jumlah_produk' => 'required|integer|min:0',
            'satuan'        => 'nullable|string|max:30',
            'kategori'      => 'nullable|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_produk.required'   => 'Nama produk jadi wajib diisi.',
            'harga_jual.numeric'     => 'Harga jual per unit harus berupa angka.',
            'harga_jual.min'         => 'Harga jual per unit tidak boleh negatif.',
            'jumlah_produk.required' => 'Jumlah stok awal produk wajib diisi.',
        ];
    }
}