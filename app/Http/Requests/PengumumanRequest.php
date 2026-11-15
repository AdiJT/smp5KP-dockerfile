<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengumumanRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'teks' => ['required', 'string', 'max:120'],
            // Hanya alamat web (http/https) atau alamat di situs ini (diawali /); menolak "javascript:".
            'tautan' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/)/'],
            'tampil_sampai' => ['nullable', 'date'],
            'aktif' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['aktif' => $this->boolean('aktif')]);
    }

    public function messages(): array
    {
        return ['tautan.regex' => 'Tautan harus diawali http://, https://, atau / (alamat di situs ini).'];
    }
}
