@extends('layouts.admin')

@section('title','Detail Produk')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-9">

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-header bg-white border-0 py-4">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h4 class="fw-bold mb-1">

                            {{ $produk->nama_produk }}

                        </h4>

                        <span class="text-muted">

                            Detail Informasi Produk

                        </span>

                    </div>

                    <div>

                        @if($produk->status)

                        <span class="badge bg-success-subtle text-success px-3 py-2">

                            Aktif

                        </span>

                        @else

                        <span class="badge bg-danger-subtle text-danger px-3 py-2">

                            Tidak Aktif

                        </span>

                        @endif

                    </div>

                </div>

            </div>

            <div class="card-body">

                <div class="row g-4">

                    <div class="col-md-6">

                        <div class="border rounded-3 p-3">

                            <small class="text-muted d-block mb-1">

                                Nama Produk

                            </small>

                            <div class="fw-semibold">

                                {{ $produk->nama_produk }}

                            </div>

                        </div>

                    </div>
                    @if($produk->gambar)
                    <div class="col-12">

                        <div class="border rounded-3 p-3 text-center">

                            <small class="text-muted d-block mb-2">
                                Gambar Produk
                            </small>

                            <img src="{{ Storage::url($produk->gambar) }}" class="img-fluid">

                        </div>

                    </div>
                    @endif

                    <div class="col-md-6">

                        <div class="border rounded-3 p-3">

                            <small class="text-muted d-block mb-1">

                                Kategori Produk

                            </small>

                            <div class="fw-semibold">

                                {{ $produk->kategori_produk }}

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="border rounded-3 p-3">

                            <small class="text-muted d-block mb-1">

                                Harga

                            </small>

                            <div class="fw-semibold text-success">

                                Rp {{ number_format($produk->harga,0,',','.') }}

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="border rounded-3 p-3">

                            <small class="text-muted d-block mb-1">

                                Stok Produk

                            </small>

                            <div class="fw-semibold">

                                {{ $produk->stok }}

                            </div>

                        </div>

                    </div>

                    <div class="col-12">

                        <div class="border rounded-3 p-3">

                            <small class="text-muted d-block mb-2">

                                Deskripsi Produk

                            </small>

                            <div>

                                {{ $produk->deskripsi ?: '-' }}

                            </div>

                        </div>

                    </div>

                </div>

                <div class="d-flex justify-content-between mt-4">

                    <a
                        href="{{ route('produk.index') }}"
                        class="btn btn-light border">

                        <i class="bi bi-arrow-left me-2"></i>

                        Kembali

                    </a>

                    <a
                        href="{{ route('produk.edit',$produk->id) }}"
                        class="btn btn-success">

                        <i class="bi bi-pencil-square me-2"></i>

                        Edit Produk

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection