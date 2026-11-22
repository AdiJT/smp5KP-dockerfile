<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Form Kelola Akun (khusus operator). Operator tidak bisa menambah operator lain, hanya role pengelola. */
class AkunRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['aktif' => $this->boolean('aktif'), 'username' => strtolower(trim((string) $this->input('username')))]);
    }

    public function rules(): array
    {
        $akun = $this->route('akun');

        return [
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'alpha_dash', 'max:50', Rule::unique('users', 'username')->ignore($akun)],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($akun)], // opsional; login bisa lewat username
            // Wajib saat membuat akun; saat edit, kosongkan jika password tidak diganti.
            'password' => [$akun ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'aktif' => ['boolean'],
        ] + ($akun?->adalahOperator() ? [] : [
            // Akun operator tetap: role dan status aktifnya tidak bisa diubah, jadi tidak divalidasi.
            'peran' => ['required', 'array', 'min:1'],
            'peran.*' => [Rule::in(array_keys(User::peranBisaDiberikan()))],
        ]);
    }

    public function messages(): array
    {
        return [
            'username.unique' => 'Username sudah dipakai akun lain.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'peran.required' => 'Pilih minimal satu role.',
            'peran.*.in' => 'Role tidak valid. Role Operator tidak bisa diberikan, hanya ada satu Operator.',
        ];
    }
}
