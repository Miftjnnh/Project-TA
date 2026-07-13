@extends('layouts.pelanggan')

@section('title','Buat Pesanan')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">

                    <h4 class="fw-bold mb-0">

                        Checkout Produk

                    </h4>

                </div>

                <div class="card-body p-4">

                    @if(session('error'))

                        <div class="alert alert-danger">

                            {{ session('error') }}

                        </div>

                    @endif

                    <div class="row">

                        <div class="col-md-4">

                            <img
                                src="{{ asset('storage/'.$produk->gambar) }}"
                                class="img-fluid rounded">

                        </div>

                        <div class="col-md-8">

                            <h4 class="fw-bold">

                                {{ $produk->nama_produk }}

                            </h4>

                            <p class="text-muted">

                                {{ $produk->deskripsi }}

                            </p>

                            <h5 class="text-success fw-bold">

                                Rp {{ number_format($produk->harga,0,',','.') }}

                            </h5>

                            <span class="badge bg-success">

                                Stok :
                                {{ $produk->stok }}

                            </span>

                        </div>

                    </div>

                    <hr>

                    <form
                        action="{{ route('pesanan.store',$produk->id) }}"
                        method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">

                                Jumlah Produk

                            </label>

                            <input
                                type="number"
                                name="jumlah"
                                min="1"
                                max="{{ $produk->stok }}"
                                value="1"
                                class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Alamat Pengiriman

                            </label>

                            <textarea
                                name="alamat_pengiriman"
                                rows="4"
                                class="form-control"
                                required></textarea>

                        </div>

                        <div class="d-flex gap-2">

                            <a
                                href="{{ route('pelanggan.produk.show',$produk->id) }}"
                                class="btn btn-outline-secondary">

                                Kembali

                            </a>

                            <button
                                type="submit"
                                class="btn btn-success">

                                Lanjut Pembayaran

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection