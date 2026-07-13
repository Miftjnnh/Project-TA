@extends('layouts.pelanggan')

@section('title','Detail Produk')

@section('content')

<div class="container py-4">

    <div class="card border-0 shadow-sm">

        <div class="row g-0">

            <div class="col-md-5">

                <div
                    class="bg-light d-flex align-items-center justify-content-center"
                    style="height:350px;">

                    @if($produk->gambar)
                    <img src="{{ Storage::url($produk->gambar) }}"
                        class="img-fluid"
                        style="max-height:300px;">
                    @else
                    <i class="bi bi-capsule-pill fs-1 text-secondary"></i>
                    @endif

                </div>

            </div>

            <div class="col-md-7">

                <div class="card-body">

                    <span
                        class="badge bg-success-subtle text-success">

                        {{ $produk->kategori_produk }}

                    </span>

                    <h3 class="fw-bold mt-3">

                        {{ $produk->nama_produk }}

                    </h3>

                    <h4 class="text-success">

                        Rp {{ number_format($produk->harga,0,',','.') }}

                    </h4>

                    <p class="text-muted">

                        Stok tersedia :
                        {{ $produk->stok }}

                    </p>

                    <hr>

                    <p>

                        {{ $produk->deskripsi }}

                    </p>

                    <form action="{{ route('cart.add', $produk->id) }}" method="POST">
                        @csrf

                        <button type="submit" class="btn btn-success">
                            Tambah ke Keranjang
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection