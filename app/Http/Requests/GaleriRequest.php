<?php

namespace App\Http\Requests;

use App\Models\Galeri;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GaleriRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(Galeri::KATEGORI)],
            // Foto wajib saat unggah baru, opsional saat edit.
            'foto' => [$this->isMethod('POST') ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ];
    }
}
