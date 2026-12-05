<?php

namespace App\Http\Requests;

use App\Support\Teks;
use App\Models\Pengaturan;
use App\Models\ReservasiSarana;
use App\Models\Sarana;
use App\Support\JadwalRuang;
use App\Support\Ketersediaan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

/**
 * Form publik peminjaman (pemohon tidak login): satu pengajuan = barang (katalog, maks 5 jenis) ATAU satu ruang/sarana.
 * Jumlah BARANG yang diminta tidak boleh melebihi stok yang MASIH TERSEDIA pada tanggal itu: stok dikurangi
 * pengajuan yang sudah disetujui admin dan belum dikembalikan (lihat App\Support\Ketersediaan).
 * RUANG (sarana): tanggal dan jam tidak boleh bentrok dengan pengajuan yang sudah disetujui (lihat App\Support\JadwalRuang); jam pemakaian wajib untuk ruang dan diabaikan untuk barang.
 * Lama pinjam dibatasi (diatur Operator, bawaan config smpn5.maks_hari_pinjam). Persetujuan tetap di tangan admin.
 */
class ReservasiRequest extends FormRequest
{
    public const MAKS_ITEM = 5;

    protected function prepareForValidation(): void
    {
        $jenis = $this->input('jenis');
        if ($jenis === 'barang') {
            // Katalog barang: jumlah[id_sarana] = angka; yang 0 atau kosong dibuang.
            $item = collect((array) $this->input('jumlah'))
                ->filter(fn ($j) => is_numeric($j) && (int) $j > 0)
                ->map(fn ($j, $id) => ['sarana_id' => $id, 'jumlah' => (int) $j])->values()->all();
        } elseif ($jenis === 'sarana') {
            // Satu ruang per pengajuan.
            $item = filled($this->input('ruang_id')) ? [['sarana_id' => $this->input('ruang_id'), 'jumlah' => 1]] : [];
        } else {
            // Bentuk lama: item[][sarana_id, jumlah]; baris kosong dibuang, jumlah kosong dianggap 1.
            $item = collect((array) $this->input('item'))
                ->filter(fn ($r) => is_array($r) && filled($r['sarana_id'] ?? null))
                ->map(fn ($r) => ['sarana_id' => $r['sarana_id'], 'jumlah' => filled($r['jumlah'] ?? null) ? $r['jumlah'] : 1])
                ->values()->all();
        }

        $this->merge([
            'no_hp' => preg_replace('/[\s\-]/', '', (string) $this->input('no_hp')),
            'item' => $item,
        ]);
    }

    public function rules(): array
    {
        return [
            'jenis' => ['nullable', Rule::in(['barang', 'sarana'])],
            'jumlah.*' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'item' => ['required', 'array', 'min:1', 'max:'.self::MAKS_ITEM],
            'item.*.sarana_id' => ['required', 'distinct', Rule::exists('sarana', 'id')->where('status', 'tersedia')],
            'item.*.jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
            'nama' => ['required', 'string', 'max:150'],
            'asal_peminjam' => ['required', Rule::in(array_keys(ReservasiSarana::ASAL))],
            'jabatan' => ['required', 'string', 'max:100'],
            'unit' => ['nullable', 'string', 'max:150'],
            'no_hp' => ['required', 'regex:'.Teks::NOMOR_WA],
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

    /** Lama pinjam, satu jenis per pengajuan, jam wajib untuk sarana (ruang), dan jumlah barang tidak melebihi stok yang tersisa. */
    public function after(): array
    {
        return [function ($validator) {
            if ($validator->errors()->has('item') || $validator->errors()->hasAny(['item.*.sarana_id', 'item.*.jumlah', 'tanggal', 'tanggal_kembali', 'jam_mulai', 'jam_selesai'])) {
                return;
            }
            $sarana = Sarana::whereIn('id', collect($this->input('item'))->pluck('sarana_id'))->get()->keyBy('id');

            // Lama pinjam: batas terkecil dari kategori yang dipilih.
            $batasan = Pengaturan::maksHariPinjam();
            $batas = $sarana->pluck('kategori')->unique()->map(fn ($k) => (int) ($batasan[$k] ?? 14))->min();
            $lama = Carbon::parse($this->input('tanggal'))->diffInDays(Carbon::parse($this->input('tanggal_kembali')));
            if ($batas && $lama > $batas) {
                $validator->errors()->add('tanggal_kembali', "Lama peminjaman maksimal {$batas} hari untuk pilihan ini. Ajukan lagi bila perlu memperpanjang.");
            }

            // Satu pengajuan = satu jenis. Pilihan tab (jenis) harus sama dengan isinya.
            $kategori = $sarana->pluck('kategori')->unique();
            if ($kategori->count() > 1) {
                $validator->errors()->add('item', 'Barang dan sarana diajukan terpisah. Pilih salah satu jenis per pengajuan.');

                return;
            }
            $jenis = $this->input('jenis');
            if (($jenis === 'barang' && $kategori->first() !== 'alat') || ($jenis === 'sarana' && $kategori->first() !== 'ruang')) {
                $validator->errors()->add('item', 'Pilihan tidak sesuai dengan jenis peminjaman.');

                return;
            }

            // Sarana (ruang): jam pemakaian wajib diisi.
            if ($kategori->first() === 'ruang') {
                foreach (['jam_mulai', 'jam_selesai'] as $f) {
                    if (! filled($this->input($f))) {
                        $validator->errors()->add($f, 'Jam pemakaian wajib diisi untuk peminjaman sarana (ruang).');
                    }
                }
            }

            // Ruang: tanggal dan jam tidak boleh bentrok dengan pengajuan yang sudah disetujui.
            foreach ((array) $this->input('item') as $baris) {
                $s = $sarana[$baris['sarana_id']] ?? null;
                if ($s && $s->kategori === 'ruang' && filled($this->input('jam_mulai')) && filled($this->input('jam_selesai'))) {
                    $bentrok = JadwalRuang::bentrok($s->id, $this->input('tanggal'), $this->input('tanggal_kembali'), $this->input('jam_mulai'), $this->input('jam_selesai'));
                    if ($bentrok->isNotEmpty()) {
                        $validator->errors()->add('jam_mulai', "{$s->nama_sarana} tidak tersedia pada waktu tersebut (sudah dipinjam: ".$bentrok->map(fn ($r) => JadwalRuang::label($r))->implode('; ').'). Pilih tanggal atau jam lain.');
                    }
                }
            }

            // Stok barang.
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
            'item.required' => 'Pilih minimal satu barang (isi jumlahnya) atau satu ruang yang ingin dipinjam.',
            'asal_peminjam.required' => 'Pilih asal peminjam: internal sekolah atau umum / eksternal.',
            'item.max' => 'Maksimal '.self::MAKS_ITEM.' sarana/barang dalam satu pengajuan.',
            'item.*.sarana_id.exists' => 'Sarana/barang tidak tersedia untuk dipinjam.',
            'item.*.sarana_id.distinct' => 'Sarana/barang yang sama dipilih dua kali.',
            'no_hp.regex' => Teks::PESAN_NOMOR_WA,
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
