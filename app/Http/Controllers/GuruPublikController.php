<?php

namespace App\Http\Controllers;

use App\Models\GuruStaf;

class GuruPublikController extends Controller
{
    public function __invoke()
    {
        return view('publik.guru-staf', ['guru' => GuruStaf::where('aktif', true)->urut()->get()]);
    }
}
