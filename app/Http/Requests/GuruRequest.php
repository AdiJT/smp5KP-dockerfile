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
            'nip' => ['nullable', 'string', 'max:30', function ($attr, $nilai, $fail) {
                $ada = GuruStaf::where('nip', trim($nilai))->when($this->route('guru'), fn ($q, $g) => $q->whereKeyNot($g->id))->first();
                if ($ada) {
                    $fail("NIP ini sudah terdaftar atas nama {$ada->nama_guru}.");
                }
            }],
            'kategori' => ['required', Rule::in(array_keys(GuruStaf::KATEGORI))],
            'jabatan' => ['required', 'string', 'max:150'],
            'mapel' => ['nullable', 'string', 'max:100'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'aktif' => ['boolean'],
            'foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'tetap_simpan' => ['nullable', 'boolean'],
        ];
    }

    /** Nama yang sama dengan data lain ditolak, kecuali pengguna menegaskan bahwa itu orang berbeda. */
    public function after(): array
    {
        return [function ($validator) {
            if ($this->boolean('tetap_simpan') || $validator->errors()->has('nama_guru')) {
                return;
            }
            $nama = GuruStaf::normalisasiNama($this->input('nama_guru'));
            $ada = GuruStaf::select('id', 'nama_guru')->when($this->route('guru'), fn ($q, $g) => $q->whereKeyNot($g->id))->get()
                ->first(fn ($g) => GuruStaf::normalisasiNama($g->nama_guru) === $nama);
            if ($ada) {
                $validator->errors()->add('nama_guru', "Nama ini sudah ada ({$ada->nama_guru}). Periksa agar tidak ganda. Jika memang orang berbeda, centang \"Tetap simpan\" di bawah.");
            }
        }];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['aktif' => $this->boolean('aktif'), 'urutan' => $this->input('urutan') ?: 0, 'nip' => filled($this->input('nip')) ? trim($this->input('nip')) : null]);
    }

    public function attributes(): array
    {
        return ['nama_guru' => 'nama', 'nip' => 'NIP', 'mapel' => 'mata pelajaran'];
    }
}
