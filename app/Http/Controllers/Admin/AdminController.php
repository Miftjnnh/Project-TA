<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Layanan;
use App\Models\Reservasi;
use App\Models\Pesanan;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view(
            'admin.dashboard',
            [
                'jumlahProduk'      => Produk::count(),
                'jumlahLayanan'     => Layanan::count(),
                'jumlahReservasi'   => Reservasi::count(),
                'jumlahPelanggan'   => User::where('role', 'pelanggan')->count(),

                'reservasiTerbaru' =>
                Reservasi::latest()
                    ->take(5)
                    ->get(),

                'pesananTerbaru' =>
                Pesanan::latest()
                    ->take(5)
                    ->get(),
            ]
        );

        
    }
}
