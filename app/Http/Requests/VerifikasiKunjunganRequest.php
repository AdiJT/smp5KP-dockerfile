<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerifikasiKunjunganRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'aksi' => ['required', 'in:setujui,tolak'],
            'catatan_admin' => ['nullable', 'required_if:aksi,tolak', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'catatan_admin.required_if' => 'Tulis alasan penolakan agar pengunjung tahu dan bisa mengajukan ulang.',
        ];
    }
}
