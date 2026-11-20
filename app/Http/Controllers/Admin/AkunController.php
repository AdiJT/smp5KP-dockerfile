<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AkunRequest;
use App\Models\User;

/**
 * Kelola Akun, khusus operator. Akun lain tidak bisa mengubah akun atau password sendiri;
 * operator memberi password sementara dan me-reset bila pemilik lupa.
 * Akun tidak dihapus, cukup dinonaktifkan, agar riwayat (penulis berita, verifikator) tetap utuh.
 */
class AkunController extends Controller
{
    public function index()
    {
        return view('admin.akun.index', ['akun' => User::orderByDesc('aktif')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.akun.form', ['akun' => new User(['peran' => [], 'aktif' => true])]);
    }

    public function store(AkunRequest $request)
    {
        $akun = new User($request->safe()->only(['name', 'username', 'email', 'password']));
        $akun->forceFill(['peran' => array_values($request->peran), 'aktif' => $request->boolean('aktif')])->save();

        return redirect()->route('admin.akun.index')->with('sukses', "Akun {$akun->username} dibuat. Berikan password sementaranya langsung kepada pemilik akun.");
    }

    public function edit(User $akun)
    {
        return view('admin.akun.form', compact('akun'));
    }

    public function update(AkunRequest $request, User $akun)
    {
        $akun->fill($request->safe()->only(['name', 'username', 'email']));
        if ($request->filled('password')) {
            $akun->password = $request->password;
        }
        // Akun operator tetap operator dan aktif; hanya akun pengelola yang role dan statusnya bisa diubah.
        if (! $akun->adalahOperator()) {
            $akun->forceFill(['peran' => array_values($request->peran), 'aktif' => $request->boolean('aktif')]);
        }
        $akun->save();

        return redirect()->route('admin.akun.index')->with('sukses', "Akun {$akun->username} diperbarui.");
    }

    /** Hapus akun pengelola. Akun operator (termasuk akun sendiri) tidak bisa dihapus. Riwayat berita, verifikasi, dan log tetap ada (penulisnya jadi kosong). */
    public function destroy(User $akun)
    {
        if ($akun->adalahOperator() || $akun->is(auth()->user())) {
            return redirect()->route('admin.akun.index')->withErrors(['akun' => 'Akun Operator dan akun Anda sendiri tidak bisa dihapus.']);
        }

        $akun->delete();

        return redirect()->route('admin.akun.index')->with('sukses', "Akun {$akun->username} dihapus.");
    }
}
