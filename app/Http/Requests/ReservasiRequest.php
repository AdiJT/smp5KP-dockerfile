<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Form publik reservasi sarana (pemohon tidak login).
 * Sengaja TANPA cek bentrok otomatis: admin memeriksa jadwal secara manual (batasan sistem).
 */
class ReservasiRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['no_hp' => preg_replace('/[\s\-]/', '', (string) $this->input('no_hp'))]);
    }

    public function rules(): array
    {
        return [
            'sarana_id' => ['required', Rule::exists('sarana', 'id')->where('status', 'tersedia')],
            'nama' => ['required', 'string', 'max:150'],
            'unit' => ['nullable', 'string', 'max:150'],
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,13}$/'],
            'tanggal' => ['required', 'date', 'after:today', 'before:+1 year'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'keperluan' => ['required', 'string', 'max:300'],
            'setuju' => ['accepted'],
            'setuju_data' => ['accepted'],
            'website' => ['prohibited'], // honeypot
        ];
    }

    public function messages(): array
    {
        return [
            'sarana_id.required' => 'Pilih sarana yang ingin dipakai.',
            'sarana_id.exists' => 'Sarana tidak tersedia untuk direservasi.',
            'no_hp.regex' => 'Nomor WhatsApp tidak valid. Gunakan format 08xx xxxx xxxx.',
            'tanggal.after' => 'Tanggal pakai paling cepat besok.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
            'setuju.accepted' => 'Centang pernyataan bahwa jadwal diverifikasi manual.',
            'setuju_data.accepted' => 'Persetujuan penggunaan data pribadi wajib dicentang.',
            'website.prohibited' => 'Pengajuan tidak dapat diproses.',
        ];
    }

    public function attributes(): array
    {
        return ['unit' => 'instansi / unit', 'tanggal' => 'tanggal pakai'];
    }
}
