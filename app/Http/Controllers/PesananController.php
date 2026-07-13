<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function create(Produk $produk)
    {
        return view(
            'pelanggan.pesanan.create',
            compact('produk')
        );
    }

    public function store(Request $request, Produk $produk)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
            'alamat_pengiriman' => 'required'
        ]);

        if ($request->jumlah > $produk->stok) {
            return back()->with(
                'error',
                'Stok produk tidak mencukupi'
            );
        }

        $subtotal =
            $produk->harga *
            $request->jumlah;

        $pesanan = Pesanan::create([
            'kode_pesanan' => 'PSN-' . time(),
            'user_id' => auth()->id(),
            'total_harga' => $subtotal,
            'alamat_pengiriman' => $request->alamat_pengiriman,
            'status' => 'menunggu'
        ]);

        DetailPesanan::create([
            'pesanan_id' => $pesanan->id,
            'produk_id' => $produk->id,
            'jumlah' => $request->jumlah,
            'harga' => $produk->harga,
            'subtotal' => $subtotal
        ]);

        return redirect()->route(
            'pembayaran.pesanan.create',
            $pesanan->id
        );
    }

    public function riwayat()
    {
        $pesanan = Pesanan::where(
            'user_id',
            auth()->id()
        )
            ->latest()
            ->get();

        return view(
            'pelanggan.pesanan.riwayat',
            compact('pesanan')
        );
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(
            'detailPesanan.produk',
            'pembayaran'
        );

        return view(
            'pelanggan.pesanan.show',
            compact('pesanan')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    public function adminIndex()
    {
        $pesanan = Pesanan::with(
            'user'
        )
            ->latest()
            ->get();

        return view(
            'admin.pesanan.index',
            compact('pesanan')
        );
    }

    public function updateStatus(
        Request $request,
        Pesanan $pesanan
    ) {
        $pesanan->update([
            'status' =>
            $request->status
        ]);

        return back()
            ->with(
                'success',
                'Status berhasil diperbarui'
            );
    }
}
