<?php

namespace App\Http\Requests;

use App\Models\Berita;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BeritaRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['sorotan' => $this->boolean('sorotan'), 'tampil_galeri' => $this->boolean('tampil_galeri')]);
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:200'],
            'kategori' => ['required', Rule::in(Berita::KATEGORI)],
            'tautan' => ['nullable', 'url:http,https', 'max:500'],
            'ringkasan' => ['nullable', 'string', 'max:300'],
            'isi' => ['required', 'string', 'max:20000'],
            'tanggal' => ['required', 'date'],
            'status' => ['required', Rule::in(['draf', 'terbit'])],
            'sorotan' => ['boolean'],
            'tampil_galeri' => ['boolean'],
            // mimes memeriksa isi file, bukan hanya ekstensi.
            'gambar' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function attributes(): array
    {
        return ['tautan' => 'tautan', 'isi' => 'isi berita', 'gambar' => 'gambar utama'];
    }
}
