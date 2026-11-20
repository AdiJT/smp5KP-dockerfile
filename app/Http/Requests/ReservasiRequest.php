<?php

namespace App\Http\Requests;

use App\Models\Sarana;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Form publik peminjaman sarana/barang (pemohon tidak login), maks 5 baris barang.
 * Sengaja TANPA cek bentrok jadwal otomatis: admin memeriksa manual (batasan sistem).
 * Yang dicek hanya jumlah yang diminta tidak melebihi stok barang.
 */
class ReservasiRequest extends FormRequest
{
    public const MAKS_ITEM = 5;

    protected function prepareForValidation(): void
    {
        // Baris kosong dibuang; jumlah kosong dianggap 1.
        $item = collect((array) $this->input('item'))
            ->filter(fn ($r) => is_array($r) && filled($r['sarana_id'] ?? null))
            ->map(fn ($r) => ['sarana_id' => $r['sarana_id'], 'jumlah' => filled($r['jumlah'] ?? null) ? $r['jumlah'] : 1])
            ->values()->all();

        $this->merge([
            'no_hp' => preg_replace('/[\s\-]/', '', (string) $this->input('no_hp')),
            'item' => $item,
        ]);
    }

    public function rules(): array
    {
        return [
            'item' => ['required', 'array', 'min:1', 'max:'.self::MAKS_ITEM],
            'item.*.sarana_id' => ['required', 'distinct', Rule::exists('sarana', 'id')->where('status', 'tersedia')],
            'item.*.jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
            'nama' => ['required', 'string', 'max:150'],
            'jabatan' => ['required', 'string', 'max:100'],
            'unit' => ['nullable', 'string', 'max:150'],
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,13}$/'],
            'tanggal' => ['required', 'date', 'after:today', 'before:+1 year'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal', 'before:+13 months'],
            'jam_mulai' => ['nullable', 'required_with:jam_selesai', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'required_with:jam_mulai', 'date_format:H:i', 'after:jam_mulai'],
            'keperluan' => ['required', 'string', 'max:300'],
            'setuju' => ['accepted'],
            'setuju_data' => ['accepted'],
            'website' => ['prohibited'], // honeypot
        ];
    }

    /** Jumlah yang diminta tidak boleh melebihi stok sarana/barang. */
    public function after(): array
    {
        return [function ($validator) {
            if ($validator->errors()->has('item') || $validator->errors()->hasAny(['item.*.sarana_id', 'item.*.jumlah'])) {
                return;
            }
            $sarana = Sarana::whereIn('id', collect($this->input('item'))->pluck('sarana_id'))->get()->keyBy('id');
            foreach ((array) $this->input('item') as $i => $baris) {
                $s = $sarana[$baris['sarana_id']] ?? null;
                if ($s && (int) $baris['jumlah'] > $s->jumlah) {
                    $validator->errors()->add("item.$i.jumlah", "Jumlah {$s->nama_sarana} maksimal {$s->jumlah}.");
                }
            }
        }];
    }

    public function messages(): array
    {
        return [
            'item.required' => 'Pilih minimal satu sarana atau barang yang ingin dipinjam.',
            'item.max' => 'Maksimal '.self::MAKS_ITEM.' sarana/barang dalam satu pengajuan.',
            'item.*.sarana_id.exists' => 'Sarana/barang tidak tersedia untuk dipinjam.',
            'item.*.sarana_id.distinct' => 'Sarana/barang yang sama dipilih dua kali.',
            'no_hp.regex' => 'Nomor WhatsApp tidak valid. Gunakan format 08xx xxxx xxxx.',
            'tanggal.after' => 'Tanggal pinjam paling cepat besok.',
            'tanggal_kembali.after_or_equal' => 'Tanggal pengembalian tidak boleh sebelum tanggal pinjam.',
            'jam_mulai.required_with' => 'Isi jam mulai, atau kosongkan kedua jam.',
            'jam_selesai.required_with' => 'Isi jam selesai, atau kosongkan kedua jam.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
            'setuju.accepted' => 'Centang pernyataan bahwa jadwal diverifikasi manual.',
            'setuju_data.accepted' => 'Persetujuan penggunaan data pribadi wajib dicentang.',
            'website.prohibited' => 'Pengajuan tidak dapat diproses.',
        ];
    }

    public function attributes(): array
    {
        return ['unit' => 'instansi / unit', 'tanggal' => 'tanggal pinjam', 'tanggal_kembali' => 'tanggal pengembalian'];
    }
}
