<?php

namespace App\Http\Requests;

use App\Models\Sarana;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaranaRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama_sarana' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(array_keys(Sarana::KATEGORI))],
            'kapasitas' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'status' => ['required', Rule::in(array_keys(Sarana::STATUS))],
        ];
    }
}
