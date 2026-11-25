<?php

namespace App\Http\Requests;

use App\Models\Sarana;
use App\Support\Ketersediaan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

/**
 * Form publik peminjaman sarana/barang (pemohon tidak login), maks 5 baris barang.
 * Jumlah BARANG yang diminta tidak boleh melebihi stok yang MASIH TERSEDIA pada tanggal itu: stok dikurangi
 * pengajuan yang sudah disetujui admin dan belum dikembalikan (lihat App\Support\Ketersediaan).
 * RUANG tidak dicek bentrok oleh sistem (operator memeriksanya); jam hanya wajib bila sarananya bertanda "wajib jam".
 * Lama pinjam dibatasi (config smpn5.maks_hari_pinjam). Persetujuan tetap di tangan admin.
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
            'email' => strtolower(trim((string) $this->input('email'))),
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
            'email' => ['required', 'email:rfc', 'max:150'],
            'tanggal' => ['required', 'date', 'after:today', 'before:+1 year'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal'],
            'jam_mulai' => ['nullable', 'required_with:jam_selesai', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'required_with:jam_mulai', 'date_format:H:i', 'after:jam_mulai'],
            'keperluan' => ['required', 'string', 'max:300'],
            'setuju' => ['accepted'],
            'setuju_data' => ['accepted'],
            'website' => ['prohibited'], // honeypot
        ];
    }

    /** Lama pinjam, jam wajib untuk sarana bertanda "wajib jam", dan jumlah barang tidak melebihi stok yang tersisa. */
    public function after(): array
    {
        return [function ($validator) {
            if ($validator->errors()->has('item') || $validator->errors()->hasAny(['item.*.sarana_id', 'item.*.jumlah', 'tanggal', 'tanggal_kembali', 'jam_mulai', 'jam_selesai'])) {
                return;
            }
            $sarana = Sarana::whereIn('id', collect($this->input('item'))->pluck('sarana_id'))->get()->keyBy('id');

            // Lama pinjam: batas terkecil dari kategori yang dipilih.
            $batas = $sarana->pluck('kategori')->unique()->map(fn ($k) => (int) config("smpn5.maks_hari_pinjam.$k", 14))->min();
            $lama = Carbon::parse($this->input('tanggal'))->diffInDays(Carbon::parse($this->input('tanggal_kembali')));
            if ($batas && $lama > $batas) {
                $validator->errors()->add('tanggal_kembali', "Lama peminjaman maksimal {$batas} hari untuk pilihan ini. Ajukan lagi bila perlu memperpanjang.");
            }

            // Jam wajib bila ada sarana yang bertanda wajib jam.
            if ($sarana->contains('wajib_jam', true)) {
                $nama = $sarana->where('wajib_jam', true)->pluck('nama_sarana')->implode(', ');
                foreach (['jam_mulai', 'jam_selesai'] as $f) {
                    if (! filled($this->input($f))) {
                        $validator->errors()->add($f, "Jam pemakaian wajib diisi untuk {$nama}.");
                    }
                }
            }

            // Stok barang (ruang tidak dicek otomatis).
            $tersedia = Ketersediaan::hitung($sarana, $this->input('tanggal'), $this->input('tanggal_kembali'));
            foreach ((array) $this->input('item') as $i => $baris) {
                $s = $sarana[$baris['sarana_id']] ?? null;
                if (! $s || $s->kategori !== 'alat') {
                    continue;
                }
                $info = $tersedia[$s->id];
                if ((int) $baris['jumlah'] <= $info['tersisa']) {
                    continue;
                }
                if ($info['terpakai'] === 0) {
                    $pesan = "Jumlah {$s->nama_sarana} maksimal {$s->jumlah}.";
                } elseif ($info['tersisa'] === 0) {
                    $pesan = "{$s->nama_sarana} tidak tersedia pada tanggal tersebut (stok {$s->jumlah}, semuanya sedang dipinjam).";
                } else {
                    $pesan = "{$s->nama_sarana} yang tersedia pada tanggal tersebut hanya {$info['tersisa']} (stok {$s->jumlah}, {$info['terpakai']} sedang dipinjam).";
                }
                $validator->errors()->add("item.$i.jumlah", $pesan);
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
            'email.required' => 'Email wajib diisi untuk menerima pengingat pengembalian.',
            'email.email' => 'Format email tidak valid.',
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
