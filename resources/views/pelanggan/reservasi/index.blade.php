@extends('layouts.pelanggan')

@section('title','Reservasi')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">
                Reservasi Layanan
            </h3>

            <p class="text-muted mb-0">
                Pilih layanan yang ingin dipesan
            </p>

        </div>

        <a
            href="{{ route('reservasi.riwayat') }}"
            class="btn btn-outline-success">

            <i class="bi bi-clock-history me-1"></i>
            Riwayat Reservasi

        </a>

    </div>

    <div class="row g-4">

        @forelse($layanan as $item)

        <div class="col-lg-4 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <span class="badge bg-success-subtle text-success mb-2">

                        {{ $item->kategori_layanan }}

                    </span>

                    <h5 class="fw-bold">

                        {{ $item->nama_layanan }}

                    </h5>

                    <p class="text-muted small">

                        {{ Str::limit($item->deskripsi,100) }}

                    </p>

                    <div class="mb-3">

                        <div class="fw-semibold text-success">

                            Rp {{ number_format($item->harga,0,',','.') }}

                        </div>

                        <small class="text-muted">

                            {{ $item->durasi_menit }} Menit

                        </small>

                    </div>

                    <a
                        href="{{ route('reservasi.create',$item->id) }}"
                        class="btn btn-success w-100">

                        Reservasi Sekarang

                    </a>

                </div>

            </div>

        </div>

        @empty

        <div class="col-12">

            <div class="alert alert-light border">

                Belum ada layanan tersedia

            </div>

        </div>

        @endforelse

    </div>

</div>

@endsection