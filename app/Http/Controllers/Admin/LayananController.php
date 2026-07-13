<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanan = Layanan::latest()->paginate(10);

        return view(
            'admin.layanan.index',
            compact('layanan')
        );
    }

    public function create()
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|max:100',
            'kategori_layanan' => 'required|max:100',
            'harga' => 'required|numeric',
            'durasi_menit' => 'required|integer',
            'deskripsi' => 'nullable',
            'status' => 'required'
        ]);

        Layanan::create($request->all());

        return redirect()
            ->route('layanan.index')
            ->with(
                'success',
                'Layanan berhasil ditambahkan'
            );
    }

    public function show(Layanan $layanan)
    {
        return view(
            'admin.layanan.show',
            compact('layanan')
        );
    }

    public function edit(Layanan $layanan)
    {
        return view(
            'admin.layanan.edit',
            compact('layanan')
        );
    }

    public function update(
        Request $request,
        Layanan $layanan
    )
    {
        $request->validate([
            'nama_layanan' => 'required|max:100',
            'kategori_layanan' => 'required|max:100',
            'harga' => 'required|numeric',
            'durasi_menit' => 'required|integer',
            'deskripsi' => 'nullable',
            'status' => 'required'
        ]);

        $layanan->update($request->all());

        return redirect()
            ->route('layanan.index')
            ->with(
                'success',
                'Layanan berhasil diperbarui'
            );
    }

    public function destroy(Layanan $layanan)
    {
        $layanan->delete();

        return redirect()
            ->route('layanan.index')
            ->with(
                'success',
                'Layanan berhasil dihapus'
            );
    }
}