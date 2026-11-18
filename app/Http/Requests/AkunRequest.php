<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/** Form Kelola Akun (khusus operator). */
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
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($akun)],
            // Wajib saat membuat akun; saat edit, kosongkan jika password tidak diganti.
            'password' => [$akun ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'peran' => ['required', 'array', 'min:1'],
            'peran.*' => [Rule::in(array_keys(User::PERAN))],
            'aktif' => ['boolean'],
        ];
    }

    /** Pengaman: operator tidak bisa mengunci dirinya sendiri, dan harus selalu ada operator aktif. */
    public function after(): array
    {
        return [function (Validator $validator) {
            $akun = $this->route('akun');
            $tetapOperator = in_array('operator', (array) $this->input('peran'), true) && $this->boolean('aktif');

            if ($akun && $akun->is($this->user()) && ! $tetapOperator) {
                $validator->errors()->add('peran', 'Anda tidak bisa menghapus role Operator atau menonaktifkan akun Anda sendiri.');
            }

            $operatorLain = User::where('aktif', true)->whereJsonContains('peran', 'operator')
                ->when($akun, fn ($q) => $q->whereKeyNot($akun->id))->exists();
            if ($akun && ! $tetapOperator && ! $operatorLain) {
                $validator->errors()->add('peran', 'Harus selalu ada minimal satu Operator aktif.');
            }
        }];
    }

    public function messages(): array
    {
        return [
            'username.unique' => 'Username sudah dipakai akun lain.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'peran.required' => 'Pilih minimal satu role.',
        ];
    }
}
