<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pembatasan akses di server: route dengan middleware peran:galeri hanya boleh dibuka
 * akun yang punya role galeri (operator selalu boleh). Menyembunyikan menu saja tidak cukup,
 * karena URL tetap bisa diketik langsung.
 */
class CekPeran
{
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        abort_unless($request->user()?->punyaPeran(...$peran), 403, 'Akun Anda tidak memiliki akses ke menu ini.');

        return $next($request);
    }
}
