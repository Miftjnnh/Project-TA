<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::where(
                'status',
                1
            )
            ->latest()
            ->paginate(8);

        return view(
            'pelanggan.produk.index',
            compact('produk')
        );
    }

    public function show(Produk $produk)
    {
        return view(
            'pelanggan.produk.show',
            compact('produk')
        );
    }
}