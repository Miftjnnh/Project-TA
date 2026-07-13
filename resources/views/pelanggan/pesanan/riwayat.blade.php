@extends('layouts.pelanggan')

@section('title','Riwayat Pesanan')

@section('content')

<div class="container py-4">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Riwayat Pesanan</h3>
        <p class="text-muted mb-0">Daftar seluruh pesanan produk Anda</p>
    </div>

    <div class="row g-3">

        @forelse($pesanan as $item)

        <div class="col-lg-6 col-md-12">

            <div class="card border-0 shadow-sm rounded-3">

                <div class="card-body py-3 px-3">

                    <!-- TOP -->
                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <div class="fw-semibold">
                                {{ $item->kode_pesanan }}
                            </div>

                            <small class="text-muted">
                                {{ $item->created_at->format('d M Y') }}
                            </small>
                        </div>

                        <span class="badge
                            @if($item->status == 'selesai')
                                bg-success
                            @elseif($item->status == 'pending')
                                bg-warning text-dark
                            @else
                                bg-secondary
                            @endif
                        ">
                            {{ ucfirst($item->status) }}
                        </span>

                    </div>

                    <!-- TOTAL -->
                    <div class="mt-2">

                        <small class="text-muted">Total</small>

                        <div class="fw-bold text-success">
                            Rp {{ number_format($item->total_harga,0,',','.') }}
                        </div>

                    </div>

                    <!-- BUTTON -->
                    <div class="mt-3">
                        <a href="{{ route('pesanan.show',$item->id) }}"
                           class="btn btn-sm btn-success w-100">

                            Detail

                        </a>
                    </div>

                </div>

            </div>

        </div>

        @empty

        <div class="col-12">

            <div class="text-center py-5 text-muted">
                <i class="bi bi-cart-x fs-1"></i>
                <p class="mt-2">Belum ada pesanan</p>
            </div>

        </div>

        @endforelse

    </div>

</div>

@endsection