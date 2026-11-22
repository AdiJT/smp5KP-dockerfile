<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use App\Models\SlideBeranda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SlideBerandaController extends Controller
{
    public function index()
    {
        return view('admin.slide', [
            'slide' => SlideBeranda::berurutan()->get(),
            'maks' => SlideBeranda::MAKS,
            'judul' => Pengaturan::ambil('judul_slide', SlideBeranda::JUDUL_BAWAAN),
        ]);
    }

    // Boleh memilih beberapa foto sekaligus; total semua slide dibatasi MAKS.
    public function store(Request $request)
    {
        $sisa = max(0, SlideBeranda::MAKS - SlideBeranda::count());

        $request->validate([
            'foto' => ['required', 'array', 'min:1', function ($atribut, $nilai, $gagal) use ($sisa) {
                if (count($nilai) > $sisa) {
                    $gagal($sisa === 0
                        ? 'Slide sudah penuh (maksimal '.SlideBeranda::MAKS.' foto). Hapus sebagian dulu.'
                        : "Tinggal $sisa tempat lagi (maksimal ".SlideBeranda::MAKS.' foto). Pilih lebih sedikit foto.');
                }
            }],
            'foto.*' => ['file', 'mimetypes:image/jpeg,image/png', 'max:5120'],
        ], [
            'foto.*.mimetypes' => 'Foto harus berformat JPG atau PNG.',
            'foto.*.max' => 'Setiap foto maksimal 5 MB.',
            'foto.*.uploaded' => 'Foto gagal diunggah. Kemungkinan melebihi batas unggah server; unggah lebih sedikit foto sekali jalan.',
        ], ['foto' => 'foto']);

        $urutan = (int) SlideBeranda::max('urutan');
        foreach ($request->file('foto') as $berkas) {
            SlideBeranda::create(['foto' => $berkas->store('slide', 'public'), 'urutan' => ++$urutan]);
        }

        return redirect()->route('admin.slide')->with('sukses', count($request->file('foto')).' foto ditambahkan.');
    }

    // Tulisan di atas slide. Dikosongkan = disembunyikan.
    public function judul(Request $request)
    {
        $data = $request->validate(['judul_slide' => ['nullable', 'string', 'max:100']], [], ['judul_slide' => 'tulisan di atas slide']);

        Pengaturan::simpan('judul_slide', trim((string) ($data['judul_slide'] ?? '')));
        LogAktivitas::catat('ubah', 'Slide Beranda', 'judul_slide', 'nilai', 'operator');

        return redirect()->route('admin.slide')->with('sukses', filled($data['judul_slide'] ?? null) ? 'Tulisan di atas slide disimpan.' : 'Tulisan di atas slide dikosongkan dan disembunyikan.');
    }

    // Simpan keterangan dan urutan semua slide sekaligus.
    public function update(Request $request)
    {
        $data = $request->validate([
            'keterangan' => ['nullable', 'array'],
            'keterangan.*' => ['nullable', 'string', 'max:150'],
            'urutan' => ['nullable', 'array'],
            'urutan.*' => ['integer', 'between:1,999'],
            'fokus_x' => ['nullable', 'array'],
            'fokus_x.*' => ['integer', 'between:0,100'],
            'fokus_y' => ['nullable', 'array'],
            'fokus_y.*' => ['integer', 'between:0,100'],
        ], [], ['keterangan.*' => 'keterangan', 'urutan.*' => 'urutan', 'fokus_x.*' => 'posisi foto', 'fokus_y.*' => 'posisi foto']);

        foreach (SlideBeranda::all() as $s) {
            $s->fill(array_filter([
                'keterangan' => array_key_exists($s->id, $data['keterangan'] ?? []) ? $data['keterangan'][$s->id] : false,
                'urutan' => $data['urutan'][$s->id] ?? false,
                'fokus_x' => $data['fokus_x'][$s->id] ?? false,
                'fokus_y' => $data['fokus_y'][$s->id] ?? false,
            ], fn ($v) => $v !== false))->save();
        }

        return redirect()->route('admin.slide')->with('sukses', 'Keterangan dan urutan disimpan.');
    }

    public function destroy(SlideBeranda $slide)
    {
        Storage::disk('public')->delete($slide->foto);
        $slide->delete();

        return redirect()->route('admin.slide')->with('sukses', 'Foto dihapus dari slide.');
    }
}
