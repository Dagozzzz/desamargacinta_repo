<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Implementasi KF-014, KF-015 & ERR-VOI-06: Validasi Entri Beban Operasional
class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kategori' => ['required', 'in:Bahan Dapur,Gas Elpiji,Bensin/Transport,Kemasan/Plastik,Lain-lain'],
            'nominal' => ['required', 'numeric', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'sumber' => ['nullable', 'in:ikon,suara,manual'],
            'tanggal' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'kategori.required' => 'Pilih jenis pengeluaran.',
            'nominal.required' => 'Isi nominal uang pengeluaran.',
            'nominal.min' => 'Nominal uang tidak boleh Rp0 atau minus.',
        ];
    }
}
