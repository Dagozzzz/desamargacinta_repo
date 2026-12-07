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
            'harga_jual'    => 'nullable|numeric|min:0',
            'jumlah_produk' => 'required|integer|min:0',
            'satuan'        => 'nullable|string|max:30',
            'kategori'      => 'nullable|string|max:50',
        ];
    }
}
