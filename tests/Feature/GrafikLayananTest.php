<?php

namespace Tests\Feature;

use App\Models\Kegiatan;
use App\Models\Kunjungan;
use App\Models\Lomba;
use App\Models\PendaftaranKegiatan;
use App\Models\PendaftaranLomba;
use App\Models\ReservasiSarana;
use App\Models\User;
use App\Support\GrafikLayanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GrafikLayananTest extends TestCase
{
    use RefreshDatabase;

    private function buat(string $model, array $isi, string $status, $waktu): void
    {
        $m = $model::unguarded(fn () => $model::create($isi));
        $m->forceFill(['status' => $status, 'created_at' => $waktu, 'updated_at' => $waktu])->saveQuietly();
    }

    private function kunjungan(string $status, $waktu): void
    {
        $this->buat(Kunjungan::class, ['nama' => 'A', 'instansi' => 'I', 'no_hp' => '081200000000', 'jenis_kunjungan' => 'dinas', 'tanggal' => today(), 'keperluan' => 'k', 'setuju_data' => true], $status, $waktu);
    }

    private function lomba(string $status, $waktu): void
    {
        $lomba = Lomba::first() ?? Lomba::create(['nama_lomba' => 'L', 'kategori' => 'akademik', 'tanggal_buka' => today()->subYear(), 'deadline' => today()->addYear()]);
        $this->buat(PendaftaranLomba::class, ['lomba_id' => $lomba->id, 'nama' => 'A', 'asal_instansi' => 'I', 'no_hp' => '081200000000', 'setuju_data' => true], $status, $waktu);
    }

    private function kegiatan(string $status, $waktu): void
    {
        $k = Kegiatan::first() ?? Kegiatan::create(['nama_kegiatan' => 'K', 'tanggal' => today()->addDay(), 'jam_mulai' => '08:00', 'jam_selesai' => '10:00', 'lokasi' => 'A', 'kuota' => 99]);
        $this->buat(PendaftaranKegiatan::class, ['kegiatan_id' => $k->id, 'nama' => 'A', 'no_hp' => '081200000000', 'setuju_data' => true], $status, $waktu);
    }

    private function peminjaman(string $status, $waktu): void
    {
        $this->buat(ReservasiSarana::class, ['nama' => 'A', 'jabatan' => 'J', 'unit' => 'U', 'no_hp' => '081200000000', 'tanggal' => today(), 'tanggal_kembali' => today(), 'keperluan' => 'k', 'setuju_data' => true], $status, $waktu);
    }

    public function test_data_grafik_dihitung_per_bulan_dan_status_dengan_pelipatan_status(): void
    {
        $bulanIni = now()->startOfMonth()->addDays(2);
        $bulanLalu = now()->startOfMonth()->subMonth()->addDays(3);
        $lama = now()->startOfMonth()->subMonths(8); // di luar 6 bulan, di dalam 12 bulan

        $this->kunjungan('menunggu', $bulanIni);
        $this->kunjungan('disetujui', $bulanIni);
        $this->kunjungan('ditolak', $bulanLalu);
        $this->lomba('revisi', $bulanIni);   // revisi = menunggu
        $this->lomba('diterima', $bulanLalu); // diterima = disetujui
        $this->kegiatan('dikonfirmasi', $bulanIni); // dikonfirmasi = disetujui
        $this->peminjaman('disetujui', $bulanLalu);
        $this->kunjungan('disetujui', $lama);

        $g = GrafikLayanan::susun(6);
        $ini = $bulanIni->format('Y-m');
        $lalu = $bulanLalu->format('Y-m');

        $this->assertCount(6, $g['daftarBulan']);
        $this->assertSame(['kunjungan' => 2, 'lomba' => 1, 'kegiatan' => 1, 'reservasi' => 0], $g['perBulan'][$ini]);
        $this->assertSame(['kunjungan' => 1, 'lomba' => 1, 'kegiatan' => 0, 'reservasi' => 1], $g['perBulan'][$lalu]);
        $this->assertSame(['kunjungan' => 3, 'lomba' => 2, 'kegiatan' => 1, 'reservasi' => 1], $g['totalLayanan']);
        $this->assertSame(7, $g['jumlah']); // yang berumur 8 bulan tidak ikut
        $this->assertSame(['menunggu' => 1, 'disetujui' => 1, 'ditolak' => 1], $g['status']['kunjungan']);
        $this->assertSame(['menunggu' => 1, 'disetujui' => 1, 'ditolak' => 0], $g['status']['lomba']);
        $this->assertSame(['menunggu' => 0, 'disetujui' => 1, 'ditolak' => 0], $g['status']['kegiatan']);
        // jumlah status per layanan selalu sama dengan total layanan itu
        foreach ($g['totalStatus'] as $kunci => $n) {
            $this->assertSame($g['totalLayanan'][$kunci], $n);
        }

        $dua = GrafikLayanan::susun(12);
        $this->assertCount(12, $dua['daftarBulan']);
        $this->assertSame(8, $dua['jumlah']);
        $this->assertSame(GrafikLayanan::susun(6)['bulan'], GrafikLayanan::susun(7)['bulan'], 'periode tidak dikenal kembali ke 6 bulan');
    }

    public function test_skala_sumbu_bulat_dan_puncak_menutupi_nilai_tertinggi(): void
    {
        foreach ([1, 3, 5, 6, 12, 23, 47, 130] as $n) {
            Kunjungan::query()->delete();
            foreach (range(1, $n) as $i) {
                $this->kunjungan('menunggu', now()->startOfMonth()->addDay());
            }
            $g = GrafikLayanan::susun(6);
            $this->assertGreaterThanOrEqual($n, $g['puncak'], "puncak untuk $n");
            $this->assertSame(0, $g['puncak'] % $g['langkah']);
            $this->assertLessThanOrEqual(6, count($g['tanda']), "garis bantu untuk $n");
        }
    }

    public function test_dashboard_operator_menampilkan_grafik_dan_role_lain_tidak(): void
    {
        $this->kunjungan('disetujui', now()->startOfMonth()->addDay());
        $this->kunjungan('menunggu', now()->startOfMonth()->addDay());
        $this->lomba('diterima', now()->startOfMonth()->addDay());

        $operator = User::factory()->create();
        $halaman = $this->actingAs($operator)->get('/admin')->assertOk()
            ->assertSee('Grafik Layanan')->assertSee('Pengajuan per bulan')->assertSee('Status pengajuan per layanan')
            ->assertSee('3 pengajuan dalam 6 bulan terakhir')->assertSee('Lihat sebagai tabel')
            ->assertSee('data-grafik', false)->assertSee('6 bulan')->assertSee('12 bulan');
        $halaman->assertSeeInOrder(['Selamat datang', 'Grafik Layanan']);

        $this->actingAs($operator)->get('/admin?periode=12')->assertOk()->assertSee('dalam 12 bulan terakhir');
        $this->actingAs($operator)->get('/admin?periode=999')->assertOk()->assertSee('dalam 6 bulan terakhir');

        // Pengelola biasa tidak melihat grafik.
        $this->actingAs(User::factory()->peran('kunjungan')->create())->get('/admin')->assertOk()->assertDontSee('Grafik Layanan');
    }

    public function test_dashboard_tanpa_pengajuan_menampilkan_pesan_kosong_bukan_grafik_rusak(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertOk()
            ->assertSee('Grafik Layanan')->assertSee('Belum ada pengajuan pada 6 bulan terakhir')
            ->assertDontSee('kolom-grafik', false);
    }

    public function test_tabel_pengganti_memuat_semua_angka_agar_tidak_bergantung_pada_warna_atau_tooltip(): void
    {
        $bulan = now()->startOfMonth()->addDay();
        foreach (range(1, 4) as $i) {
            $this->kunjungan($i === 1 ? 'ditolak' : 'disetujui', $bulan);
        }
        $this->peminjaman('menunggu', $bulan);

        $html = $this->actingAs(User::factory()->create())->get('/admin')->assertOk()->getContent();
        // legenda memuat total tiap layanan, dan tabel bulanan memuat angka per layanan
        $this->assertMatchesRegularExpression('/Kunjungan\s*<strong>4<\/strong>/', $html);
        $this->assertMatchesRegularExpression('/Peminjaman\s*<strong>1<\/strong>/', $html);
        $this->assertStringContainsString('<td data-label="Kunjungan">4</td>', $html);
        $this->assertStringContainsString('<td data-label="Disetujui">3</td>', $html);
        $this->assertStringContainsString('<td data-label="Ditolak">1</td>', $html);
        $this->assertStringContainsString('<td data-label="Menunggu">1</td>', $html);
        $this->assertStringContainsString('aria-label="'.$bulan->translatedFormat('F Y').': 5 pengajuan"', $html);
    }
}
