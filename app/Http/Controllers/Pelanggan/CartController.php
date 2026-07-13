<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('pelanggan.cart.index', compact('cart'));
    }

    public function add(Request $request, Produk $produk)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$produk->id])) {
            $cart[$produk->id]['qty']++;
            $cart[$produk->id]['subtotal'] =
                $cart[$produk->id]['qty'] * $cart[$produk->id]['harga'];
        } else {
            $cart[$produk->id] = [
                "id" => $produk->id,
                "nama" => $produk->nama_produk,
                "harga" => $produk->harga,
                "qty" => 1,
                "subtotal" => $produk->harga,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function update(Request $request, Produk $produk)
    {
        $cart = session()->get('cart');

        if (isset($cart[$produk->id])) {
            $cart[$produk->id]['qty'] = $request->qty;
            $cart[$produk->id]['subtotal'] =
                $cart[$produk->id]['qty'] * $cart[$produk->id]['harga'];
        }

        session()->put('cart', $cart);

        return redirect()->back();
    }

    public function remove(Produk $produk)
    {
        $cart = session()->get('cart');

        if (isset($cart[$produk->id])) {
            unset($cart[$produk->id]);
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang');
    }
}