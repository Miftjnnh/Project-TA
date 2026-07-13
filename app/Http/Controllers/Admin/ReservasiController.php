<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservasi;

class ReservasiController extends Controller
{
    public function index()
    {
        $reservasi = Reservasi::with(['user','hewan','layanan'])
            ->latest()
            ->get();

        return view('admin.reservasi.index', compact('reservasi'));
    }

    public function updateStatus(Request $request, Reservasi $reservasi)
    {
        $request->validate([
            'status' => 'required'
        ]);

        $reservasi->update([
            'status' => $request->status
        ]);

        return back()->with('success','Status berhasil diperbarui');
    }
}