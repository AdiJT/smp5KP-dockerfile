<?php

namespace App\Http\Requests;

use App\Models\ProfilSekolah;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfilRequest extends FormRequest
{
    /** Admin boleh menempel seluruh kode <iframe> dari Google Maps; yang disimpan hanya isi src-nya. */
    protected function prepareForValidation(): void
    {
        $peta = trim((string) $this->input('peta_embed'));
        if (preg_match('/<iframe[^>]*\ssrc\s*=\s*["\']([^"\']+)["\']/i', $peta, $m)) {
            $peta = html_entity_decode($m[1], ENT_QUOTES);
        }
        $this->merge([
            'peta_embed' => $peta !== '' ? $peta : null,
            'wa_operator' => preg_replace('/[\s\-]/', '', (string) $this->input('wa_operator')) ?: null,
        ]);
    }

    public function rules(): array
    {
        $gambar = ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'];

        return [
            'nama_sekolah' => ['required', 'string', 'max:150'],
            'peta_embed' => ['nullable', 'string', 'max:1500', 'regex:~^https://(www\.google\.com/maps|maps\.google\.com)(/|\?)~'],
            'youtube_url' => ['nullable', 'string', 'max:1500', function ($atribut, $nilai, $gagal) {
                $baris = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $nilai))));
                if (count($baris) > 3) {
                    $gagal('Maksimal 3 video (satu tautan per baris).');
                }
                foreach ($baris as $b) {
                    if (! preg_match('~^https://((www|m)\.)?(youtube\.com|youtu\.be)/~', $b) || ! ProfilSekolah::embedDari($b)) {
                        $gagal('Setiap baris harus berupa tautan video atau playlist YouTube (https://www.youtube.com/watch?v=... atau https://youtu.be/...).');
                        break;
                    }
                }
            }],
            'mars_audio' => ['nullable', 'file', 'mimetypes:audio/mpeg', 'max:10240'],
            'judul_beranda' => ['nullable', 'string', 'max:150'],
            'teks_beranda' => ['nullable', 'string', 'max:300'],
            'wa_operator' => ['nullable', 'regex:/^(\+62|62|0)8[0-9]{7,13}$/'],
            'npsn' => ['nullable', 'string', 'max:20'],
            'akreditasi' => ['nullable', 'string', 'max:30'],
            'nama_kepala_sekolah' => ['nullable', 'string', 'max:150'],
            'sambutan' => ['nullable', 'string', 'max:2000'],
            'sejarah' => ['nullable', 'string', 'max:20000'],
            'visi' => ['nullable', 'string', 'max:1000'],
            'misi' => ['nullable', 'string', 'max:5000'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'foto_kepala_sekolah' => $gambar,
            'struktur_organisasi' => $gambar,
            'foto_gedung' => $gambar,
            'foto_latar' => $gambar,
            // Kolom foto yang dicentang "hapus" (hanya dua kolom foto profil yang diizinkan).
            'hapus' => ['nullable', 'array'],
            'hapus.*' => [Rule::in(['foto_kepala_sekolah', 'struktur_organisasi', 'foto_gedung', 'foto_latar', 'mars_audio'])],
        ];
    }

    public function messages(): array
    {
        return [
            'peta_embed.regex' => 'Tautan peta harus dari Google Maps (diawali https://www.google.com/maps). Tempel tautan embed atau kode iframe dari Google Maps.',
            'mars_audio.mimetypes' => 'Berkas Mars harus berformat MP3.',
            'wa_operator.regex' => 'Nomor WhatsApp operator tidak valid. Gunakan format 08xx xxxx xxxx.',
            'uploaded' => ':attribute gagal diunggah. Kemungkinan melebihi batas unggah server (upload_max_filesize di php.ini). Perbesar batas itu lalu coba lagi.',
        ];
    }

    public function attributes(): array
    {
        return ['npsn' => 'NPSN', 'peta_embed' => 'tautan peta', 'judul_beranda' => 'judul beranda', 'teks_beranda' => 'kalimat di bawah judul', 'foto_kepala_sekolah' => 'foto kepala sekolah', 'struktur_organisasi' => 'gambar struktur organisasi', 'foto_gedung' => 'foto gedung sekolah', 'foto_latar' => 'foto latar beranda', 'youtube_url' => 'tautan YouTube', 'wa_operator' => 'nomor WhatsApp operator', 'mars_audio' => 'berkas Mars'];
    }
}
