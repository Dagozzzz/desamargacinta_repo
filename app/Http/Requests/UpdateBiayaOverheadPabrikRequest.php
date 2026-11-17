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
            'komponen_biaya' => 'required|string|max:100',
            'total_biaya'    => 'required|numeric|min:0',
        ];
    }
}
