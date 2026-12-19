<?php

namespace App\Http\Controllers;

use App\Models\Kamar;

class BerandaController extends Controller
{
    public function __invoke()
    {
        $kamars = Kamar::orderBy('nomor_kamar')->get();

        return view('beranda', compact('kamars'));
    }
}
