<?php

namespace App\Http\Requests;

use App\Models\Prestasi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PrestasiRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['tampil_galeri' => $this->boolean('tampil_galeri')]);
    }

    public function rules(): array
    {
        return [
            'nama_prestasi' => ['required', 'string', 'max:200'],
            'peraih' => ['required', 'string', 'max:200'],
            'tingkat' => ['required', Rule::in(array_keys(Prestasi::TINGKAT))],
            'tahun' => ['required', 'integer', 'between:1980,'.(date('Y') + 1)],
            'tautan' => ['nullable', 'url:http,https', 'max:500'],
            'tampil_galeri' => ['boolean'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function attributes(): array
    {
        return ['tautan' => 'tautan', 'nama_prestasi' => 'nama prestasi', 'peraih' => 'siswa / tim'];
    }
}
