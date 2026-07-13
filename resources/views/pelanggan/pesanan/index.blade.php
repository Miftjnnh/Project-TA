@extends('layouts.pelanggan')

@section('title','Riwayat Pesanan')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">
                Riwayat Pesanan
            </h3>

            <p class="text-muted mb-0">
                Daftar pesanan produk Anda
            </p>

        </div>

        <a
            href="{{ route('pelanggan.produk.index') }}"
            class="btn btn-outline-success">

            <i class="bi bi-arrow-left"></i>
            Kembali Belanja

        </a>

    </div>

    <div class="row g-4">

        @forelse($pesanan as $item)

        <div class="col-lg-6">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <h6 class="fw-bold mb-1">
                                {{ $item->kode_pesanan }}
                            </h6>

                            <small class="text-muted">
                                {{ $item->created_at->format('d M Y H:i') }}
                            </small>

                        </div>

                        @if($item->status == 'menunggu')

                            <span class="badge bg-warning">
                                Menunggu
                            </span>

                        @elseif($item->status == 'diproses')

                            <span class="badge bg-info">
                                Diproses
                            </span>

                        @elseif($item->status == 'dikirim')

                            <span class="badge bg-primary">
                                Dikirim
                            </span>

                        @elseif($item->status == 'selesai')

                            <span class="badge bg-success">
                                Selesai
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Dibatalkan
                            </span>

                        @endif

                    </div>

                    <hr>

                    <h5 class="text-success">

                        Rp {{ number_format($item->total_harga,0,',','.') }}

                    </h5>

                    <a
                        href="{{ route('pesanan.show',$item->id) }}"
                        class="btn btn-success btn-sm mt-2">

                        Detail Pesanan

                    </a>

                </div>

            </div>

        </div>

        @empty

        <div class="col-12">

            <div class="alert alert-info">

                Belum ada pesanan.

            </div>

        </div>

        @endforelse

    </div>

</div>

@endsection