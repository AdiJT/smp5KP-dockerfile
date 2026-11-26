<?php

namespace App\Http\Requests;

use App\Support\Teks;
use App\Models\Kegiatan;
use Illuminate\Foundation\Http\FormRequest;

/** Form publik pendaftaran kegiatan (pengunjung tidak login). */
class PendaftaranKegiatanRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['no_hp' => preg_replace('/[\s\-]/', '', (string) $this->input('no_hp'))]);
    }

    public function rules(): array
    {
        return [
            'kegiatan_id' => ['required', 'integer', function ($attribute, $value, $fail) {
                $kegiatan = Kegiatan::mendatang()->find($value);
                if (! $kegiatan) {
                    $fail('Kegiatan tidak tersedia atau sudah lewat.');
                } elseif ($kegiatan->penuh()) {
                    $fail('Kuota kegiatan ini sudah penuh.');
                }
            }],
            'nama' => ['required', 'string', 'max:150'],
            'asal_instansi' => ['nullable', 'string', 'max:150'],
            'no_hp' => ['required', 'regex:'.Teks::NOMOR_WA],
            'setuju' => ['accepted'],
            'setuju_data' => ['accepted'],
            'website' => ['prohibited'], // honeypot
        ];
    }

    public function messages(): array
    {
        return [
            'kegiatan_id.required' => 'Pilih kegiatan yang ingin diikuti.',
            'no_hp.regex' => Teks::PESAN_NOMOR_WA,
            'setuju.accepted' => 'Centang pernyataan sebelum mengirim.',
            'setuju_data.accepted' => 'Persetujuan penggunaan data pribadi wajib dicentang.',
            'website.prohibited' => 'Pendaftaran tidak dapat diproses.',
        ];
    }
}
