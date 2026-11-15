<?php

namespace App\Http\Controllers;

use App\Models\Spmb;

class SpmbPublikController extends Controller
{
    public function __invoke()
    {
        return view('publik.spmb', ['spmb' => Spmb::with('jadwal')->latest('id')->first()]);
    }
}
