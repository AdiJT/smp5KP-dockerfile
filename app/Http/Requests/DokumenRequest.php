<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DokumenRequest extends FormRequest
{
    /** Jenis dokumen tidak bisa diubah setelah dibuat. */
    private function tipe(): ?string
    {
        return $this->route('dokumen')?->tipe ?? $this->input('tipe');
    }

    public function rules(): array
    {
        $baru = $this->isMethod('POST');

        return [
            'judul' => ['required', 'string', 'max:200'],
            'kategori' => ['required', 'string', 'max:100'],
            'tipe' => [$baru ? 'required' : 'sometimes', Rule::in(['file', 'tautan'])],
            // Berkas: PDF/Word/Excel, maks 5 MB, tipe diperiksa dari isi file.
            'berkas' => [$this->tipe() === 'file' && $baru ? 'required' : 'nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:5120'],
            // Tautan: hanya http/https (menolak "javascript:").
            'alamat' => [$this->tipe() === 'tautan' ? 'required' : 'nullable', 'url:http,https', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return ['berkas' => 'berkas', 'alamat' => 'alamat tautan'];
    }
}
