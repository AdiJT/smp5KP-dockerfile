<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PengaturanLogRequest;
use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Log history, khusus operator. */
class LogController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $log = LogAktivitas::latest('id')
            ->when($request->peran, fn ($q, $p) => $q->where('peran', 'like', '%'.$p.'%'))
            ->when($request->aksi, fn ($q, $a) => $q->where('aksi', $a))
            ->when($request->modul, fn ($q, $m) => $q->where('modul', $m))
            ->when($request->akun, fn ($q, $a) => $q->where('nama_akun', 'like', '%'.$a.'%'))
            ->when($request->dari, fn ($q, $d) => $q->where('created_at', '>=', $d.' 00:00:00'))
            ->when($request->sampai, fn ($q, $d) => $q->where('created_at', '<=', $d.' 23:59:59'))
            ->paginate(50)->withQueryString();

        return view('admin.log.index', [
            'log' => $log,
            'total' => LogAktivitas::count(),
            'masaSimpan' => LogAktivitas::masaSimpan(),
            'daftarPeran' => User::PERAN + ['pengunjung' => 'Pengunjung'],
            'daftarModul' => LogAktivitas::daftarModul(),
        ]);
    }

    /** Langkah 2: hanya berjalan bila langkah rahasia di bawah baru saja dilakukan (izin sesi 2 menit, sekali pakai). Tombol Batal mencabut izin. */
    public function bersihkan(Request $request)
    {
        $izin = (int) session()->pull('log_hapus_siap', 0) >= now()->timestamp;

        if ($request->boolean('batal')) {
            return redirect()->route('admin.log.index')->with('sukses', 'Dibatalkan. Log tidak dihapus.');
        }
        abort_unless($izin, 403);

        $jumlah = LogAktivitas::count();
        LogAktivitas::query()->delete();
        LogAktivitas::catat('hapus', 'Log History', "semua log ($jumlah catatan)", null, 'operator');

        return redirect()->route('admin.log.index')->with('sukses', "$jumlah catatan log dihapus.");
    }

    /**
     * Mengatur masa simpan log. Fitur tersembunyi: mengetik "hapus" (huruf besar/kecil bebas) di isian ini memunculkan
     * kotak konfirmasi; bila dikonfirmasi, SEMUA log dihapus dan satu catatan jejak ditinggalkan. Tanpa tombol atau petunjuk di halaman.
     */
    public function pengaturan(Request $request)
    {
        if (Str::lower(trim((string) $request->input('log_simpan_hari'))) === 'hapus') {
            // Langkah 1: belum menghapus. Buka izin 2 menit; halaman lalu menampilkan kotak konfirmasi (hanya dalam keadaan ini).
            session(['log_hapus_siap' => now()->addMinutes(2)->timestamp]);

            return redirect()->route('admin.log.index');
        }

        $aturan = new PengaturanLogRequest;
        $request->validate($aturan->rules(), $aturan->messages());

        Pengaturan::simpan('log_simpan_hari', $request->integer('log_simpan_hari'));
        LogAktivitas::catat('ubah', 'Pengaturan Log', 'log_simpan_hari', 'log_simpan_hari');
        $dihapus = LogAktivitas::bersihkan(); // terapkan masa simpan baru langsung

        return redirect()->route('admin.log.index')->with('sukses', "Masa simpan log diubah menjadi {$request->integer('log_simpan_hari')} hari. {$dihapus} log lama dihapus.");
    }
}
