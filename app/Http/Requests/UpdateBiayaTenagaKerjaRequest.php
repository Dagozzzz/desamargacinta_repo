<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBiayaTenagaKerjaRequest extends FormRequest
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
}
