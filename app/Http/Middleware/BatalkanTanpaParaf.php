<?php

namespace App\Http\Middleware;

use App\Models\ReservasiSarana;
use Closure;
use Illuminate\Http\Request;

/** Pengganti cron: peminjaman tanpa konfirmasi paraf dibatalkan sebelum halaman apa pun diproses. */
class BatalkanTanpaParaf
{
    public function handle(Request $request, Closure $next)
    {
        ReservasiSarana::batalkanTanpaParaf();

        return $next($request);
    }
}
