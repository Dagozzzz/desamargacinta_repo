<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_produk'   => 'required|string|min:3|max:20',
            'id_bom'        => 'nullable|integer',
            'jumlah_produk' => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_produk.required'   => 'Nama produk jadi wajib diisi.',
            'jumlah_produk.required' => 'Jumlah stok awal produk wajib diisi.',
        ];
    }
}