<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengaturanLogRequest extends FormRequest
{
    public function rules(): array
    {
        return ['log_simpan_hari' => ['required', 'integer', 'min:1', 'max:365']];
    }

    public function messages(): array
    {
        return [
            'log_simpan_hari.required' => 'Isi lama penyimpanan log dalam hari.',
            'log_simpan_hari.min' => 'Lama penyimpanan minimal 1 hari.',
            'log_simpan_hari.max' => 'Lama penyimpanan maksimal 365 hari.',
        ];
    }
}
