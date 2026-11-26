<?php

namespace App\Http\Requests;

use App\Models\Sarana;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaranaRequest extends FormRequest
{
    /** Ruang selalu berjumlah 1; jumlah kosong dianggap 1. */
    protected function prepareForValidation(): void
    {
        $jumlah = $this->input('kategori') === 'ruang' || ! filled($this->input('jumlah')) ? 1 : $this->input('jumlah');
        $this->merge(['jumlah' => $jumlah, 'kode_barang' => filled($this->input('kode_barang')) ? trim($this->input('kode_barang')) : null]);
    }

    public function rules(): array
    {
        return [
            'nama_sarana' => ['required', 'string', 'max:150'],
            'kode_barang' => ['nullable', 'string', 'max:50', Rule::unique('sarana', 'kode_barang')->ignore($this->route('sarana'))],
            'spesifikasi' => ['nullable', 'string', 'max:255'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
            'kategori' => ['required', Rule::in(array_keys(Sarana::KATEGORI))],
            'kapasitas' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'status' => ['required', Rule::in(array_keys(Sarana::STATUS))],
        ];
    }

    public function messages(): array
    {
        return ['kode_barang.unique' => 'Kode barang sudah dipakai sarana/barang lain.'];
    }
}
