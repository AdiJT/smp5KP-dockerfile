<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Form admin untuk membuat/mengubah kegiatan. */
class KegiatanRequest extends FormRequest
{
    public function rules(): array
    {
        // Saat edit, kuota tidak boleh lebih kecil dari peserta yang sudah dikonfirmasi.
        $terisi = $this->route('kegiatan')?->jumlahTerisi() ?? 0;

        return [
            'nama_kegiatan' => ['required', 'string', 'max:200'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['nullable', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'date_format:H:i', 'after:jam_mulai'],
            'lokasi' => ['required', 'string', 'max:150'],
            'kuota' => ['required', 'integer', 'min:'.max(1, $terisi), 'max:100000'],
        ];
    }

    public function messages(): array
    {
        return ['kuota.min' => 'Kuota minimal :min (tidak boleh kurang dari peserta yang sudah dikonfirmasi).'];
    }
}
