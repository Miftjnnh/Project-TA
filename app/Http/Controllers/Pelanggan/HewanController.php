<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hewan;

class HewanController extends Controller
{
    public function index()
    {
        $hewan = Hewan::where(
            'user_id',
            auth()->id()
        )->latest()->get();

        return view(
            'pelanggan.hewan.index',
            compact('hewan')
        );
    }

    public function create()
    {
        return view(
            'pelanggan.hewan.create'
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_hewan'     => 'required|max:100',
            'jenis_hewan'    => 'required|max:50',
            'ras_hewan'      => 'required|max:100',
            'jenis_kelamin'  => 'required',
            'umur'           => 'required|integer|min:0',
            'catatan'        => 'nullable'
        ]);

        Hewan::create([
            'user_id'        => auth()->id(),
            'nama_hewan'     => $request->nama_hewan,
            'jenis_hewan'    => $request->jenis_hewan,
            'ras_hewan'      => $request->ras_hewan,
            'jenis_kelamin'  => $request->jenis_kelamin,
            'umur'           => $request->umur,
            'catatan'        => $request->catatan,
        ]);

        return redirect()
            ->route('hewan.index')
            ->with(
                'success',
                'Data hewan berhasil ditambahkan'
            );
    }

    public function show(Hewan $hewan)
    {
        return view(
            'pelanggan.hewan.edit',
            compact('hewan')
        );
    }

    public function edit(Hewan $hewan)
    {
        return view(
            'pelanggan.hewan.edit',
            compact('hewan')
        );
    }

    public function update(
        Request $request,
        Hewan $hewan
    ) {

        $request->validate([
            'nama_hewan'     => 'required|max:100',
            'jenis_hewan'    => 'required|max:50',
            'ras_hewan'      => 'required|max:100',
            'jenis_kelamin'  => 'required',
            'umur'           => 'required|integer|min:0',
            'catatan'        => 'nullable'
        ]);

        $hewan->update([
            'nama_hewan'     => $request->nama_hewan,
            'jenis_hewan'    => $request->jenis_hewan,
            'ras_hewan'      => $request->ras_hewan,
            'jenis_kelamin'  => $request->jenis_kelamin,
            'umur'           => $request->umur,
            'catatan'        => $request->catatan,
        ]);

        return redirect()
            ->route('hewan.index')
            ->with(
                'success',
                'Data hewan berhasil diperbarui'
            );
    }

    public function destroy(Hewan $hewan)
    {
        $hewan->delete();

        return redirect()
            ->route('hewan.index')
            ->with(
                'success',
                'Data hewan berhasil dihapus'
            );
    }
}