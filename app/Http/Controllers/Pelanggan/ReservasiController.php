<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservasi;
use App\Models\Layanan;
use App\Models\Hewan;

class ReservasiController extends Controller
{
    public function index()
    {
        $layanan = Layanan::where('status', 1)
            ->latest()
            ->get();

        return view(
            'pelanggan.reservasi.index',
            compact('layanan')
        );
    }

    public function create($layanan)
    {
        $layanan = Layanan::findOrFail($layanan);

        $hewan = Hewan::where(
            'user_id',
            auth()->id()
        )->get();

        return view(
            'pelanggan.reservasi.create',
            compact(
                'layanan',
                'hewan'
            )
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'hewan_id' => 'required',
            'layanan_id' => 'required',
            'tanggal_reservasi' => 'required|date',
            'jam_reservasi' => 'required'
        ]);

        $layanan = Layanan::findOrFail(
            $request->layanan_id
        );

        $reservasi = Reservasi::create([
            'kode_reservasi' =>
            'RSV-' . now()->format('YmdHis'),

            'user_id' => auth()->id(),

            'hewan_id' => $request->hewan_id,

            'layanan_id' => $request->layanan_id,

            'tanggal_reservasi' =>
            $request->tanggal_reservasi,

            'jam_reservasi' =>
            $request->jam_reservasi,

            'total_biaya' =>
            $layanan->harga,

            'status' => 'menunggu',

            'catatan' =>
            $request->catatan
        ]);

        return redirect()
            ->route(
                'pembayaran.create',
                $reservasi->id
            );
    }

    public function riwayat()
    {
        $reservasi = Reservasi::where(
            'user_id',
            auth()->id()
        )
            ->with([
                'layanan',
                'hewan'
            ])
            ->latest()
            ->get();

        return view(
            'pelanggan.reservasi.riwayat',
            compact('reservasi')
        );
    }
}
