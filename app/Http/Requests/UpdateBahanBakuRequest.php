<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBahanBakuRequest extends FormRequest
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
}
