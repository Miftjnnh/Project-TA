<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;

class PelangganController extends Controller
{
    public function dashboard()
    {
        return view('pelanggan.dashboard');
    }
}