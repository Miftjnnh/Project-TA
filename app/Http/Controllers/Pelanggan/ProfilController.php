<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class ProfilController extends Controller
{
    public function index()
    {
        return view('pelanggan.profil');
    }

    public function edit()
    {
        return view('pelanggan.profil-edit');
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama'      => 'required|max:100',
            'email'     => 'required|email',
            'nomor_hp'  => 'required|max:20',
            'alamat'    => 'required'
        ]);

        $user = User::find(auth()->id());

        $user->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat,
        ]);

        return redirect()
            ->route('profil.index')
            ->with(
                'success',
                'Profil berhasil diperbarui'
            );
    }
}
