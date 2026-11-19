<?php

namespace App\Http\Requests\Auth;

use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // Satu kolom untuk username atau email. Akun nonaktif tidak bisa login.
        $kolom = filter_var($this->input('login'), FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $kredensial = [$kolom => $this->input('login'), 'password' => $this->input('password'), 'aktif' => true];

        if (! Auth::attempt($kredensial, $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            // Yang dicatat hanya username akun yang memang ada. Nama yang tidak dikenal TIDAK disimpan,
            // karena bisa saja berisi password yang salah diketik di kolom username.
            $dikenal = User::where($kolom, $this->input('login'))->value('username');
            LogAktivitas::catat('login_gagal', 'Login', $dikenal, namaAkun: $dikenal ?? '(tidak dikenal)', ip: $this->ip());

            throw ValidationException::withMessages([
                'login' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());

        $akun = Auth::user();
        LogAktivitas::catat('login', 'Login', $akun->username, peran: implode(',', $akun->peran ?? []), ip: $this->ip());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'login' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('login')).'|'.$this->ip());
    }
}
