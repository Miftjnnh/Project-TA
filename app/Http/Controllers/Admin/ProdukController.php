<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::latest()->paginate(10);

        return view(
            'admin.produk.index',
            compact('produk')
        );
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_produk' => 'required',
            'nama_produk' => 'required|max:150',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'deskripsi' => 'nullable',
            'status' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')
                ->store('produk', 'public'); // storage/app/public/produk

            $data['gambar'] = $path; // simpan path ke DB
        }

        Produk::create($data);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function show(Produk $produk)
    {
        return view(
            'admin.produk.show',
            compact('produk')
        );
    }

    public function edit(Produk $produk)
    {
        return view(
            'admin.produk.edit',
            compact('produk')
        );
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'kategori_produk' => 'required',
            'nama_produk' => 'required|max:150',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'deskripsi' => 'nullable',
            'status' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {

            // hapus gambar lama (opsional)
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }

            $path = $request->file('gambar')
                ->store('produk', 'public');

            $data['gambar'] = $path;
        }

        $produk->update($data);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();

        return redirect()
            ->route('produk.index')
            ->with(
                'success',
                'Produk berhasil dihapus'
            );
    }
}
