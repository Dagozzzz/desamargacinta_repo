<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBiayaOverheadPabrikRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bill_of_material_id' => 'nullable|integer|exists:bills_of_material,id',
            'komponen_biaya'      => ['required', 'string', 'max:20', 'regex:/^[a-zA-Z\s]+$/'],
            'jenis_biaya'         => 'nullable|string|in:tetap,variabel',
            'total_biaya'         => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'bill_of_material_id.exists' => 'Referensi BOM yang dipilih tidak valid.',
            'komponen_biaya.required'    => 'Nama komponen biaya overhead wajib diisi.',
            'komponen_biaya.max'         => 'Nama komponen biaya overhead maksimal 20 huruf.',
            'komponen_biaya.regex'       => 'Nama komponen biaya overhead hanya boleh berisi huruf.',
            'total_biaya.required'       => 'Total estimasi biaya overhead wajib diisi.',
            'total_biaya.numeric'        => 'Total estimasi biaya hanya boleh berisi angka.',
            'total_biaya.min'            => 'Total estimasi biaya tidak boleh bernilai negatif.',
        ];
    }
}
