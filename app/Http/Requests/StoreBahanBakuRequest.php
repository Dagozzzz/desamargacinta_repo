<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBahanBakuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_bahan_baku' => 'required|string|max:100',
            'satuan'          => 'required|string|max:30',
            'harga_beli'      => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_bahan_baku.required' => 'Nama bahan baku wajib diisi.',
            'satuan.required'          => 'Satuan bahan baku wajib diisi.',
            'harga_beli.required'      => 'Harga beli satuan wajib diisi.',
            'harga_beli.numeric'       => 'Harga beli harus berupa angka.',
        ];
    }
}
