<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBillOfMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $bomId = $this->route('bill_of_material') ?? $this->route('id');

        return [
            'kode_bom'                    => 'nullable|string|max:50|unique:bills_of_material,kode_bom,' . $bomId,
            'nama_bom'                    => 'required|string|min:2|max:20',
            'id_produk'                   => 'nullable|exists:produk,id_produk',
            'kuantitas'                   => 'required|integer|min:1',
            'satuan'                      => 'required|string|max:30',
            'status'                      => 'nullable|string|in:aktif,draft,nonaktif',
            'keterangan'                  => 'nullable|string',

            // Rincian Komponen Bahan Baku Dinamis
            'components'                  => 'required|array|min:1',
            'components.*.nama_bahan_baku' => 'required|string|min:2|max:20',
            'components.*.id_bahan_baku'  => 'nullable|exists:bahan_baku,id_bahan_baku',
            'components.*.jumlah_kebutuhan'=> 'required|integer|min:1',
            'components.*.satuan'         => 'required|string|max:20',
            'components.*.harga_satuan'   => 'required|integer|min:1',
            'components.*.keterangan'     => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_bom.required'                     => 'Nama produk wajib diisi.',
            'nama_bom.min'                          => 'Nama produk minimal 2 karakter.',
            'nama_bom.max'                          => 'Nama produk maksimal 20 karakter.',
            'kuantitas.required'                    => 'Kuantitas wajib diisi.',
            'kuantitas.min'                         => 'Kuantitas minimal 1.',
            'satuan.required'                       => 'Satuan wajib diisi.',
            'components.required'                   => 'Minimal harus ada 1 detai BOM.',
            'components.*.nama_bahan_baku.required' => 'Nama komponen pada komponen wajib diisi.',
            'components.*.nama_bahan_baku.min'      => 'Nama komponen minimal 2 karakter.',
            'components.*.nama_bahan_baku.max'      => 'Nama komponen maksimal 20 karakter.',
            'components.*.jumlah_kebutuhan.required'=> 'Jumlah kebutuhan wajib diisi.',
            'components.*.jumlah_kebutuhan.min'     => 'Jumlah kebutuhan minimal 1.',
            'components.*.satuan.required'          => 'Satuan wajib diisi.',
            'components.*.harga_satuan.required'    => 'Harga satuan wajib diisi.',
            'components.*.harga_satuan.min'         => 'Harga satuan minimal Rp 1.',
        ];
    }
}
