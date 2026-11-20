<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfilRequest extends FormRequest
{
    public function rules(): array
    {
        $gambar = ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'];

        return [
            'nama_sekolah' => ['required', 'string', 'max:150'],
            'judul_beranda' => ['nullable', 'string', 'max:150'],
            'teks_beranda' => ['nullable', 'string', 'max:300'],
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
            'hapus.*' => [Rule::in(['foto_kepala_sekolah', 'struktur_organisasi', 'foto_gedung', 'foto_latar'])],
        ];
    }

    public function attributes(): array
    {
        return ['npsn' => 'NPSN', 'judul_beranda' => 'judul beranda', 'teks_beranda' => 'kalimat di bawah judul', 'foto_kepala_sekolah' => 'foto kepala sekolah', 'struktur_organisasi' => 'gambar struktur organisasi', 'foto_gedung' => 'foto gedung sekolah', 'foto_latar' => 'foto latar beranda'];
    }
}
