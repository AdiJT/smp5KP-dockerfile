<?php

namespace App\Http\Requests;

use App\Models\Lomba;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Form admin untuk membuat/mengubah lomba. */
class LombaRequest extends FormRequest
{
    public function rules(): array
    {
        $terdaftar = $this->route('lomba')?->jumlahPendaftar() ?? 0;

        return [
            'nama_lomba' => ['required', 'string', 'max:200'],
            'kategori' => ['required', Rule::in(array_keys(Lomba::KATEGORI))],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'tanggal_buka' => ['nullable', 'date'],
            'deadline' => array_filter(['required', 'date', $this->filled('tanggal_buka') ? 'after_or_equal:tanggal_buka' : null]),
            // Kosong = tanpa batas. Saat edit tidak boleh di bawah jumlah pendaftar aktif.
            'kuota' => ['nullable', 'integer', 'min:'.max(1, $terdaftar), 'max:100000'],
        ];
    }

    public function messages(): array
    {
        return [
            'deadline.after_or_equal' => 'Tanggal tutup tidak boleh sebelum tanggal buka.',
            'kuota.min' => 'Kuota minimal :min (tidak boleh kurang dari pendaftar yang belum ditolak).',
        ];
    }

    public function attributes(): array
    {
        return ['tanggal_buka' => 'tanggal buka', 'deadline' => 'tanggal tutup'];
    }
}
