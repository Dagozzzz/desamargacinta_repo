<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBiayaTenagaKerjaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pekerja'       => 'required|string|max:100',
            'tarif_per_jam' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'pekerja.required'       => 'Nama pekerjaan atau posisi pekerja wajib diisi.',
            'tarif_per_jam.required' => 'Tarif upah per jam wajib diisi.',
        ];
    }
}
