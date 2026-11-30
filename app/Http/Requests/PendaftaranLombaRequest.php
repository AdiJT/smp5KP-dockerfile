<?php

namespace App\Http\Requests;

use App\Support\Teks;
use App\Models\Lomba;
use Illuminate\Foundation\Http\FormRequest;

/** Form publik pendaftaran lomba dengan unggah karya (pengunjung tidak login). */
class PendaftaranLombaRequest extends FormRequest
{
    /** Anggota tim di luar ketua/pendaftar. */
    public const MAKS_ANGGOTA = 10;

    protected function prepareForValidation(): void
    {
        // Baris anggota yang kosong (nama dan kelas) dibuang; urutan kunci dirapikan.
        $anggota = collect((array) $this->input('anggota'))
            ->filter(fn ($a) => is_array($a) && (filled($a['nama'] ?? null) || filled($a['kelas'] ?? null)))
            ->map(fn ($a) => ['nama' => trim((string) ($a['nama'] ?? '')), 'kelas' => trim((string) ($a['kelas'] ?? ''))])
            ->values()->all();
        $tim = $this->input('jenis_peserta') === 'tim';
        $this->merge([
            'no_hp' => preg_replace('/[\s\-]/', '', (string) $this->input('no_hp')),
            'jenis_peserta' => $tim ? 'tim' : 'tunggal',
            'anggota' => $tim ? $anggota : [],
            'nama_tim' => $tim ? trim((string) $this->input('nama_tim')) : null,
        ]);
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
            'jenis_peserta' => ['required', 'in:tunggal,tim'],
            'nama_tim' => ['nullable', 'required_if:jenis_peserta,tim', 'string', 'max:150'],
            'anggota' => ['array', 'max:'.self::MAKS_ANGGOTA],
            'anggota.*.nama' => ['required', 'string', 'max:150'],
            'anggota.*.kelas' => ['required', 'string', 'max:20'],
            'nama' => ['required', 'string', 'max:150'],
            'asal_instansi' => ['required', 'string', 'max:150'],
            'kelas' => ['required', 'string', 'max:20'],
            'no_hp' => ['required', 'regex:'.Teks::NOMOR_WA],
            'setuju_data' => ['accepted'],
            'website' => ['prohibited'], // honeypot
        ] + (config('smpn5.karya_lomba') ? [
            'judul_karya' => ['required', 'string', 'max:200'],
            // mimes memeriksa ISI berkas (bukan hanya ekstensi); maks 5 MB.
            'berkas' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'setuju' => ['accepted'],
        ] : []);
    }

    /** Tim minimal berisi ketua dan satu anggota. */
    public function after(): array
    {
        return [function ($validator) {
            if ($this->input('jenis_peserta') === 'tim' && count((array) $this->input('anggota')) < 1 && ! $validator->errors()->has('anggota')) {
                $validator->errors()->add('anggota', 'Tambahkan minimal satu anggota tim.');
            }
        }];
    }

    public function messages(): array
    {
        return [
            'nama_tim.required_if' => 'Isi nama tim.',
            'anggota.max' => 'Anggota tim maksimal '.self::MAKS_ANGGOTA.' orang di luar ketua.',
            'anggota.*.nama.required' => 'Isi nama untuk setiap anggota.',
            'anggota.*.kelas.required' => 'Isi kelas untuk setiap anggota.',
            'lomba_id.required' => 'Pilih lomba yang ingin diikuti.',
            'no_hp.regex' => Teks::PESAN_NOMOR_WA,
            'berkas.mimes' => 'Berkas karya harus PDF, JPG, atau PNG.',
            'berkas.max' => 'Berkas karya maksimal 5 MB.',
            'setuju.accepted' => 'Centang pernyataan bahwa karya milik Anda dan data benar.',
            'setuju_data.accepted' => 'Persetujuan penggunaan data pribadi wajib dicentang.',
            'website.prohibited' => 'Pendaftaran tidak dapat diproses.',
        ];
    }

    public function attributes(): array
    {
        return ['nama_tim' => 'nama tim', 'asal_instansi' => 'asal sekolah', 'judul_karya' => 'judul karya', 'berkas' => 'berkas karya'];
    }
}
