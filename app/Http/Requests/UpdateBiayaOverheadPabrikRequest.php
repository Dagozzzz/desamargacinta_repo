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
            'komponen_biaya'      => 'required|string|max:100',
            'jenis_biaya'         => 'nullable|string|in:tetap,variabel',
            'total_biaya'         => 'required|numeric|min:0',
        ];
    }
}
