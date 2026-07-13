<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Hewan;
use App\Models\Reservasi;
use App\Models\Pesanan;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        return view(
            'pelanggan.dashboard',
            [
                'jumlahHewan' =>
                    Hewan::where('user_id',$userId)->count(),

                'jumlahReservasi' =>
                    Reservasi::where('user_id',$userId)->count(),

                'jumlahPesanan' =>
                    Pesanan::where('user_id',$userId)->count(),
            ]
        );
    }
}