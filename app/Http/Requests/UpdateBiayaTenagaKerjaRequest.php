<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBiayaTenagaKerjaRequest extends FormRequest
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
            'pekerja'             => ['required', 'string', 'max:100', 'regex:/^[^0-9]+$/'],
            'jam_kerja'           => 'required|integer|min:1',
            'tarif_per_jam'       => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'bill_of_material_id.exists' => 'Referensi BOM yang dipilih tidak valid.',
            'pekerja.required'           => 'Nama pekerjaan atau posisi pekerja wajib diisi.',
            'pekerja.regex'              => 'Nama pekerjaan / posisi pekerja tidak boleh mengandung angka.',
            'jam_kerja.required'         => 'Alokasi jam kerja wajib diisi.',
            'jam_kerja.integer'          => 'Alokasi jam kerja harus berupa bilangan bulat (tidak boleh desimal).',
            'jam_kerja.min'              => 'Alokasi jam kerja minimal 1 jam.',
            'tarif_per_jam.required'     => 'Tarif upah per jam wajib diisi.',
            'tarif_per_jam.integer'      => 'Tarif upah per jam harus berupa bilangan bulat (tidak boleh desimal).',
            'tarif_per_jam.min'          => 'Tarif upah per jam minimal Rp 1.',
        ];
    }
}
