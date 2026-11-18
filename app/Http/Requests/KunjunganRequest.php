<?php

namespace App\Http\Requests;

use App\Models\Kunjungan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Form publik pengajuan kunjungan (pengunjung tidak login). */
class KunjunganRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        // "0812-3456 7890" dan "081234567890" dianggap sama.
        $this->merge(['no_hp' => preg_replace('/[\s\-]/', '', (string) $this->input('no_hp'))]);
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'instansi' => ['required', 'string', 'max:150'],
            'jenis_kunjungan' => ['required', Rule::in(array_keys(Kunjungan::JENIS))],
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,13}$/'],
            'tanggal' => ['required', 'date', 'after:today', 'before:+1 year'],
            'keperluan' => ['required', 'string', 'max:300'],
            // Opsional. mimes memeriksa ISI berkas (bukan hanya ekstensi); maks 5 MB.
            'surat' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'setuju' => ['accepted'],
            'setuju_data' => ['accepted'],
            'website' => ['prohibited'], // honeypot: kolom tersembunyi, hanya bot yang mengisinya
        ];
    }

    public function messages(): array
    {
        return [
            'no_hp.regex' => 'Nomor WhatsApp tidak valid. Gunakan format 08xx xxxx xxxx.',
            'tanggal.after' => 'Tanggal kunjungan paling cepat besok.',
            'setuju.accepted' => 'Centang pernyataan bahwa data yang diisi benar.',
            'setuju_data.accepted' => 'Persetujuan penggunaan data pribadi wajib dicentang.',
            'website.prohibited' => 'Pengajuan tidak dapat diproses.',
            'surat.mimes' => 'Surat harus berupa PDF, JPG, atau PNG.',
            'surat.max' => 'Berkas surat maksimal 5 MB.',
        ];
    }

    public function attributes(): array
    {
        return ['no_hp' => 'nomor WhatsApp', 'jenis_kunjungan' => 'jenis kunjungan', 'tanggal' => 'tanggal kunjungan'];
    }
}
