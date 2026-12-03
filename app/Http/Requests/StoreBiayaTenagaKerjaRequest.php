<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBiayaTenagaKerjaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('jam_kerja') && is_string($this->jam_kerja)) {
            $this->merge(['jam_kerja' => str_replace(',', '.', $this->jam_kerja)]);
        }
        if ($this->has('tarif_per_jam') && is_string($this->tarif_per_jam)) {
            $this->merge(['tarif_per_jam' => str_replace(',', '.', $this->tarif_per_jam)]);
        }
    }

    public function rules(): array
    {
        return [
            'bill_of_material_id' => 'nullable|integer|exists:bills_of_material,id',
            'pekerja'             => 'required|string|max:100',
            'jam_kerja'           => 'nullable|numeric|min:0.01',
            'tarif_per_jam'       => 'required|numeric|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'bill_of_material_id.exists' => 'Referensi BOM yang dipilih tidak valid.',
            'pekerja.required'           => 'Nama pekerjaan atau posisi pekerja wajib diisi.',
            'jam_kerja.min'              => 'Jam kerja minimal 0.01 jam.',
            'tarif_per_jam.required'     => 'Tarif upah per jam wajib diisi.',
        ];
    }
}
