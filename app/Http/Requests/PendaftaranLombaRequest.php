<?php

namespace App\Http\Requests;

use App\Models\Lomba;
use Illuminate\Foundation\Http\FormRequest;

/** Form publik pendaftaran lomba dengan unggah karya (pengunjung tidak login). */
class PendaftaranLombaRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['no_hp' => preg_replace('/[\s\-]/', '', (string) $this->input('no_hp'))]);
    }

    public function rules(): array
    {
        return [
            'lomba_id' => ['required', 'integer', function ($attribute, $value, $fail) {
                $lomba = Lomba::dibuka()->find($value);
                if (! $lomba) {
                    $fail('Lomba tidak tersedia atau pendaftarannya sudah ditutup.');
                } elseif ($lomba->penuh()) {
                    // shortcut: kuota lomba dicek tanpa penguncian; dua pendaftar di detik yang sama bisa melebihi 1 kursi. Pakai lockForUpdate seperti Kegiatan bila kuota lomba ketat.
                    $fail('Kuota lomba ini sudah penuh.');
                }
            }],
            'nama' => ['required', 'string', 'max:150'],
            'asal_instansi' => ['required', 'string', 'max:150'],
            'kelas' => ['required', 'string', 'max:20'],
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,13}$/'],
            'setuju_data' => ['accepted'],
            'website' => ['prohibited'], // honeypot
        ] + (config('smpn5.karya_lomba') ? [
            'judul_karya' => ['required', 'string', 'max:200'],
            // mimes memeriksa ISI berkas (bukan hanya ekstensi); maks 5 MB.
            'berkas' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'setuju' => ['accepted'],
        ] : []);
    }

    public function messages(): array
    {
        return [
            'lomba_id.required' => 'Pilih lomba yang ingin diikuti.',
            'no_hp.regex' => 'Nomor WhatsApp tidak valid. Gunakan format 08xx xxxx xxxx.',
            'berkas.mimes' => 'Berkas karya harus PDF, JPG, atau PNG.',
            'berkas.max' => 'Berkas karya maksimal 5 MB.',
            'setuju.accepted' => 'Centang pernyataan bahwa karya milik Anda dan data benar.',
            'setuju_data.accepted' => 'Persetujuan penggunaan data pribadi wajib dicentang.',
            'website.prohibited' => 'Pendaftaran tidak dapat diproses.',
        ];
    }

    public function attributes(): array
    {
        return ['asal_instansi' => 'asal sekolah', 'judul_karya' => 'judul karya', 'berkas' => 'berkas karya'];
    }
}
