@extends('layouts.pelanggan')

@section('title','Produk')

@section('content')

<div class="container py-4">

    <div class="mb-4">

        <h3 class="fw-bold">Produk Okey Pet Clinic</h3>

        <p class="text-muted small">
            Makanan, vitamin dan kebutuhan hewan peliharaan.
        </p>

    </div>

    <div class="row g-3">

        @forelse($produk as $item)

        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">

            <div class="card border-0 shadow-sm h-100 product-card">

                <!-- IMAGE -->
                <div class="p-2 text-center">

                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                        style="height:120px;">

                        @if($item->gambar)
                        <img src="{{ Storage::url($item->gambar) }}"
                            style="max-height:100px; max-width:100%; object-fit:contain;">
                        @else
                        <i class="bi bi-box fs-2 text-secondary"></i>
                        @endif

                    </div>

                </div>

                <!-- BODY -->
                <div class="card-body pt-2 pb-2 px-2">

                    <span class="badge bg-light text-dark border mb-1 small">
                        {{ $item->kategori_produk }}
                    </span>

                    <div class="fw-semibold small text-truncate">
                        {{ $item->nama_produk }}
                    </div>

                    <div class="text-success fw-bold small mt-1">
                        Rp {{ number_format($item->harga,0,',','.') }}
                    </div>

                    <div class="text-muted small">
                        Stok: {{ $item->stok }}
                    </div>

                </div>

                <!-- FOOTER -->
                <div class="card-footer bg-white border-0 p-2">

                    <div class="d-grid gap-1">

                        <a href="{{ route('pesanan.create',$item->id) }}"
                           class="btn btn-success btn-sm">

                            Pesan

                        </a>

                        <a href="{{ route('pelanggan.produk.show',$item->id) }}"
                           class="btn btn-outline-success btn-sm">

                            Detail

                        </a>

                    </div>

                </div>

            </div>

        </div>

        @empty

        <div class="col-12">

            <div class="alert alert-info text-center">

                Belum ada produk tersedia.

            </div>

        </div>

        @endforelse

    </div>

    <!-- PAGINATION -->
    <div class="mt-4 d-flex justify-content-center">

        {{ $produk->links() }}

    </div>

</div>

@endsection