<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBiayaOverheadPabrikRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'komponen_biaya' => 'required|string|max:100',
            'total_biaya'    => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'komponen_biaya.required' => 'Nama komponen biaya overhead wajib diisi.',
            'total_biaya.required'    => 'Total estimasi biaya overhead wajib diisi.',
        ];
    }
}
