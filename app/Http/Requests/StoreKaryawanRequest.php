<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Jabatan;

class StoreKaryawanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Ambil data jabatan yang dipilih user
        $jabatan = Jabatan::find($this->jabatan_id);
        $minGajiDefault = $jabatan ? $jabatan->gaji_pokok_default : 0;

        return [
            'nama' => 'required|string|max:255',
            'jabatan_id' => 'required|exists:jabatans,id',
            // Validasi: Gaji pokok minimal harus sebesa gaji_pokok_default jabatan
            'gaji_pokok' => 'required|numeric|min:' . $minGajiDefault,
            'tanggal_masuk' => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        $jabatan = Jabatan::find($this->jabatan_id);
        $minGajiFormatted = $jabatan ? 'Rp ' . number_format($jabatan->gaji_pokok_default, 0, ',', '.') : 'default jabatan';

        return [
            'nama.required' => 'Nama karyawan wajib diisi.',
            'jabatan_id.required' => 'Jabatan wajib dipilih.',
            'gaji_pokok.required' => 'Gaji pokok wajib diisi.',
            'gaji_pokok.min' => "Gaji pokok tidak boleh lebih kecil dari gaji default jabatan ({$minGajiFormatted}).",
        ];
    }
}