<?php

namespace App\Http\Requests;

use App\Models\Spmb;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SpmbRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'tahun_ajaran' => ['required', 'regex:/^\d{4}\/\d{4}$/', Rule::unique('spmb', 'tahun_ajaran')->ignore(Spmb::latest('id')->value('id'))],
            'status' => ['required', Rule::in(array_keys(Spmb::STATUS))],
            'kuota' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'link_portal' => ['nullable', 'url:http,https', 'max:255'],
            'persyaratan' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return ['tahun_ajaran.regex' => 'Tahun ajaran ditulis seperti 2027/2028.'];
    }
}
