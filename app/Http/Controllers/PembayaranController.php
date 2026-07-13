<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use App\Models\Pesanan;

class PembayaranController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function create(Reservasi $reservasi)
    {
        $reservasi->load('layanan');

        return view(
            'pelanggan.pembayaran.create',
            compact('reservasi')
        );
    }

    public function store(Request $request, Reservasi $reservasi)
    {
        $request->validate([
            'metode_pembayaran' => 'required',
            'bukti_pembayaran'  => 'required|image|max:2048'
        ]);

        $bukti = $request
            ->file('bukti_pembayaran')
            ->store('pembayaran', 'public');

        Pembayaran::create([
            'reservasi_id'      => $reservasi->id,
            'metode_pembayaran' => $request->metode_pembayaran,
            'jumlah_bayar'      => $reservasi->total_biaya,
            'bukti_pembayaran'  => $bukti,
            'tanggal_bayar'     => now(),
            'status'            => 'menunggu'
        ]);

        return redirect()
            ->route('reservasi.riwayat')
            ->with(
                'success',
                'Pembayaran berhasil dikirim'
            );
    }
    public function createPesanan(Pesanan $pesanan)
    {
        $pesanan->load(
            'detailPesanan.produk'
        );

        return view(
            'pelanggan.pembayaran.pesanan',
            compact('pesanan')
        );
    }

    // pembayaran pesanan
    public function storePesanan(
        Request $request,
        Pesanan $pesanan
    ) {
        $request->validate([
            'metode_pembayaran' =>
            'required',

            'bukti_pembayaran' =>
            'required|image|max:2048'
        ]);

        $bukti = $request
            ->file('bukti_pembayaran')
            ->store(
                'pembayaran',
                'public'
            );

        Pembayaran::create([
            'pesanan_id'         => $pesanan->id,
            'metode_pembayaran'  => $request->metode_pembayaran,
            'jumlah_bayar'       => $pesanan->total_harga,
            'bukti_pembayaran'   => $bukti,
            'tanggal_bayar'      => now(),
            'status'             => 'menunggu'
        ]);

        return redirect()
            ->route('pesanan.riwayat')
            ->with(
                'success',
                'Pembayaran berhasil dikirim'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $pembayaran = Pembayaran::with([
            'reservasi.user',
            'reservasi.hewan',
            'reservasi.layanan'
        ])
            ->latest()
            ->get();

        return view(
            'admin.pembayaran.index',
            compact('pembayaran')
        );
    }

    public function verifikasi(
        Request $request,
        Pembayaran $pembayaran
    ) {
        $request->validate([
            'status' => 'required'
        ]);

        $pembayaran->update([
            'status' => $request->status
        ]);

        if ($request->status == 'diterima') {

            if ($pembayaran->reservasi) {

                $pembayaran->reservasi->update([
                    'status' => 'diproses'
                ]);
            }

            if ($pembayaran->pesanan) {

                $pembayaran->pesanan->update([
                    'status' => 'diproses'
                ]);
            }
        }

        if ($request->status == 'ditolak') {

            if ($pembayaran->reservasi) {

                $pembayaran->reservasi->update([
                    'status' => 'dibatalkan'
                ]);
            }

            if ($pembayaran->pesanan) {

                $pembayaran->pesanan->update([
                    'status' => 'dibatalkan'
                ]);
            }
        }

        return back()
            ->with(
                'success',
                'Status pembayaran berhasil diperbarui'
            );
    }

    public function riwayat()
    {
        $pembayaran = Pembayaran::with([
            'reservasi.layanan'
        ])
            ->whereHas('reservasi', function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->latest()
            ->get();

        return view(
            'pelanggan.pembayaran.riwayat',
            compact('pembayaran')
        );
    }
}
