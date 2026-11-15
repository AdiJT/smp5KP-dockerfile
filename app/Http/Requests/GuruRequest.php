<?php

namespace App\Http\Requests;

use App\Models\GuruStaf;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuruRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama_guru' => ['required', 'string', 'max:150'],
            'nip' => ['nullable', 'string', 'max:30'],
            'kategori' => ['required', Rule::in(array_keys(GuruStaf::KATEGORI))],
            'jabatan' => ['required', 'string', 'max:150'],
            'mapel' => ['nullable', 'string', 'max:100'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'aktif' => ['boolean'],
            'foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['aktif' => $this->boolean('aktif'), 'urutan' => $this->input('urutan') ?: 0]);
    }

    public function attributes(): array
    {
        return ['nama_guru' => 'nama', 'nip' => 'NIP', 'mapel' => 'mata pelajaran'];
    }
}
